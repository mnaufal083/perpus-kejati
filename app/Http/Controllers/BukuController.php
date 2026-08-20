<?php

namespace App\Http\Controllers;

use session;
use App\Models\Buku;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    // Daftar kolom yang boleh dipakai untuk mengurutkan tabel (whitelist supaya aman dari SQL injection
    // lewat parameter ?sort=... di URL)
    protected array $sortableColumns = [
        'judul_buku', 'no_klasifikasi', 'nama_pengarang', 'penerbit',
        'tahun_terbit', 'jumlah', 'jenis_buku', 'no_rak', 'id',
    ];

    // Terapkan pengurutan tabel berdasarkan parameter ?sort= & ?direction= pada URL.
    // Dipakai bersama oleh halaman Beranda, Peminjaman, dan Admin > Koleksi Buku.
    protected function applySort($query, Request $request, string $defaultSort = 'id', string $defaultDirection = 'desc')
    {
        $sort = $request->input('sort', $defaultSort);
        $direction = strtolower($request->input('direction', $defaultDirection));

        if (!in_array($sort, $this->sortableColumns, true)) {
            $sort = $defaultSort;
        }
        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = $defaultDirection;
        }

        return $query->orderBy($sort, $direction);
    }

    // Daftar kolom yang boleh dicari lewat 1 kotak pencarian gabungan (Beranda & Peminjaman).
    // Mencari 1 keyword sekaligus di judul, pengarang, penerbit, tahun, jenis buku, no rak & no klasifikasi.
    protected array $searchableColumns = [
        'judul_buku', 'nama_pengarang', 'penerbit', 'tahun_terbit',
        'jenis_buku', 'no_rak', 'no_klasifikasi',
    ];

    // Terapkan pencarian 1 kotak (keyword) ke banyak kolom sekaligus.
    protected function applySearch($query, Request $request, string $field = 'q')
    {
        $keyword = trim((string) $request->input($field));

        if ($keyword === '') {
            return $query;
        }

        return $query->where(function ($q) use ($keyword) {
            foreach ($this->searchableColumns as $column) {
                $q->orWhere($column, 'like', '%'.$keyword.'%');
            }
        });
    }

    // Terapkan filter kategori (bisa pilih lebih dari 1 kategori sekaligus, digabung dengan kata kunci di atas).
    protected function applyKategoriFilter($query, Request $request, string $field = 'kategori')
    {
        $selected = (array) $request->input($field, []);
        $selected = array_values(array_filter(array_map('trim', $selected), fn ($k) => $k !== ''));

        if (!empty($selected)) {
            $query->whereIn('jenis_buku', $selected);
        }

        return $query;
    }

    // Query buku tersedia (jumlah > 0) dengan pencarian + filter kategori + urutan diterapkan sekaligus.
    // Dipakai bersama oleh halaman Beranda & Peminjaman, baik saat render halaman penuh maupun saat AJAX live search.
    protected function filteredBukuQuery(Request $request)
    {
        $query = Buku::where('jumlah', '>', 0);
        $this->applySearch($query, $request);
        $this->applyKategoriFilter($query, $request);
        $this->applySort($query, $request);

        return $query;
    }

    // Daftar kategori (jenis_buku) yang tersedia untuk dijadikan chip filter, dipakai bersama oleh Beranda & Peminjaman.
    // Kategori kosong/blank (data buku yang belum diisi jenis bukunya) sengaja dibuang dari daftar,
    // supaya tidak muncul sebagai chip kosong tanpa label di UI.
    protected function kategoriList()
    {
        return Buku::where('jumlah', '>', 0)
            ->whereNotNull('jenis_buku')
            ->where('jenis_buku', '!=', '')
            ->select('jenis_buku')
            ->distinct()
            ->orderBy('jenis_buku')
            ->pluck('jenis_buku');
    }

    // Fungsi untuk sisi user
    public function indexMain(Request $request){
        $page = $request->pagination ?: 10;
        $datas = $this->filteredBukuQuery($request)->paginate($page)->withQueryString();
        // Pastikan link pagination selalu mengarah ke /mainpage yang "cantik",
        // meski partial tabel ini bisa juga dirender dari endpoint AJAX /mainpage/search.
        $datas->setPath(route('mainpage', [], false));

        $kategori_list = $this->kategoriList();

        $buku_terbaru = Buku::where('jumlah', '>', 0)
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();

        return view('user.mainpage', [
            'datas' => $datas,
            'kategori_list' => $kategori_list,
            'buku_terbaru' => $buku_terbaru,
            'jumlah_kategori' => $kategori_list->count(),
        ]);
    }

    public function indexPeminjaman(Request $request){
        $page = $request->pagination ?: 10;
        $datas = $this->filteredBukuQuery($request)->paginate($page)->withQueryString();
        $datas->setPath(route('peminjamanpage', [], false));

        return view('user.peminjamanpage', [
            'datas' => $datas,
            'kategori_list' => $this->kategoriList(),
        ]);
    }

    // Endpoint AJAX (live search) untuk Beranda. Dipanggil lewat fetch() dari JS
    // setiap kali user mengetik kata kunci / klik chip kategori / ganti halaman & urutan,
    // supaya tabel diperbarui tanpa reload seluruh halaman.
    public function searchMain(Request $request){
        $page = $request->pagination ?: 10;
        $datas = $this->filteredBukuQuery($request)->paginate($page)->withQueryString();
        $datas->setPath(route('mainpage', [], false));

        $keyword = trim((string) $request->input('q'));

        return response()->json([
            'table' => view('user.partials.buku-table', [
                'datas' => $datas,
                'keyword' => $keyword,
                'mode' => 'mainpage',
            ])->render(),
            'kategoriChips' => view('user.partials.kategori-chips', [
                'kategori_list' => $this->kategoriList(),
                'selected' => array_values(array_filter((array) $request->input('kategori', []))),
                'keyword' => $keyword,
                'routeName' => 'mainpage',
            ])->render(),
            'total' => $datas->total(),
        ]);
    }

    // Endpoint AJAX (live search) untuk halaman Peminjaman. Sama seperti searchMain() di atas.
    public function searchPeminjaman(Request $request){
        $page = $request->pagination ?: 10;
        $datas = $this->filteredBukuQuery($request)->paginate($page)->withQueryString();
        $datas->setPath(route('peminjamanpage', [], false));

        $keyword = trim((string) $request->input('q'));

        return response()->json([
            'table' => view('user.partials.buku-table', [
                'datas' => $datas,
                'keyword' => $keyword,
                'mode' => 'peminjaman',
            ])->render(),
            'kategoriChips' => view('user.partials.kategori-chips', [
                'kategori_list' => $this->kategoriList(),
                'selected' => array_values(array_filter((array) $request->input('kategori', []))),
                'keyword' => $keyword,
                'routeName' => 'peminjamanpage',
            ])->render(),
            'total' => $datas->total(),
        ]);
    }

    // Query buku sisi admin (Koleksi Buku): cari + urutan, TANPA filter jumlah>0
    // (admin perlu tetap melihat buku yang stoknya habis juga).
    protected function adminBukuQuery(Request $request)
    {
        $query = Buku::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('judul_buku', 'like', "%{$cari}%")
                  ->orWhere('nama_pengarang', 'like', "%{$cari}%")
                  ->orWhere('no_rak', 'like', "%{$cari}%")
                  ->orWhere('penerbit', 'like', "%{$cari}%");
            });
        }

        $this->applySort($query, $request);

        return $query;
    }

    public function indexBuku(Request $request){
        $page = $request->pagination ?: 25;
        $books = $this->adminBukuQuery($request)->paginate($page)->withQueryString();
        // Supaya link pagination/urutkan selalu mengarah ke /data_buku, baik saat halaman
        // penuh maupun saat partial ini dirender dari endpoint AJAX /data_buku/search.
        $books->setPath(route('data_buku', [], false));

        return view('admin.buku.index', ['books' => $books]);
    }

    // Endpoint AJAX (live search) untuk dashboard admin - Koleksi Buku.
    // Sama seperti searchMain()/searchPeminjaman() di sisi user: dipanggil fetch() dari JS
    // supaya cari, urutkan, ganti halaman, dan ganti jumlah data per halaman tidak reload halaman.
    public function searchAdminBuku(Request $request){
        $page = $request->pagination ?: 25;
        $books = $this->adminBukuQuery($request)->paginate($page)->withQueryString();
        $books->setPath(route('data_buku', [], false));

        return response()->json([
            'table' => view('admin.buku.partials.buku-table', [
                'books' => $books,
                'keyword' => trim((string) $request->input('cari')),
            ])->render(),
            'total' => $books->total(),
        ]);
    }

    // Data table dengan server-side
    public function  dataBuku(){
        $buku = Buku::all();

        return DataTables::of($buku)
            // ->addColumn('action', function ($buku) {
            //     return '<a href="'.route("adminbook").'" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> Edit</a>
            //             <a href="'.route("adminbook").'" class="btn btn-xs btn-danger"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
            // })
            ->make(true);

            // return '<a href="'.route("adminbook.edit", $buku->id).'" class="btn btn-xs btn-primary"><i class="glyphicon glyphicon-edit"></i> Edit</a>
            //             <a href="'.route("adminbook.delete", $buku->id).'" class="btn btn-xs btn-danger"><i class="glyphicon glyphicon-trash"></i> Delete</a>';
    }

    // pergi ke halaman entri buku
    public function create_buku(){
        return view ('admin.buku.create');
    }

    // insert buku dengan query builder dan type bindings
    public function store_buku(Request $request){
        $request->validate([
            'judul_buku' => 'required',
            'no_rak' => 'required',
            'nama_pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'jumlah' => 'required',
            'jenis_buku' => 'required',
            'no_klasifikasi' => 'required',

        ]);

        DB::insert('INSERT INTO buku(judul_buku, no_rak, nama_pengarang, penerbit, tahun_terbit, jumlah, jenis_buku, no_klasifikasi, created_at, updated_at) VALUES (:judul_buku, :no_rak, :nama_pengarang, :penerbit, :tahun_terbit, :jumlah, :jenis_buku, :no_klasifikasi, :created_at, :updated_at)',
        [
            'judul_buku' => $request->judul_buku,
            'no_rak' => $request->no_rak,
            'nama_pengarang' => $request->nama_pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jumlah' => $request->jumlah,
            'jenis_buku' => $request->jenis_buku,
            'no_klasifikasi' => $request->no_klasifikasi,
            'created_at' => now(),
            'updated_at' => now(),
            ]
        );
        return redirect()->route('create_buku')->with('success', 'Data buku berhasil disimpan');
    }

    // pergi ke tampilan edit buku
    public function edit_buku($id) {
        $buku = Buku::find($id);
        return view('admin.buku.edit')->with('buku', $buku);
    }

    // update buku dengan query builder dan typed Bindings
    public function update_buku($id, Request $request) {
        $request->validate([
            'judul_buku' => 'required',
            'no_rak' => 'required',
            'nama_pengarang' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required',
            'jumlah' => 'required',
            'jenis_buku' => 'required',
            'no_klasifikasi' => 'required',
        ]);

        DB::update('UPDATE buku SET judul_buku = :judul_buku, no_rak = :no_rak, nama_pengarang = :nama_pengarang, penerbit = :penerbit, tahun_terbit = :tahun_terbit, jumlah = :jumlah, jenis_buku = :jenis_buku, no_klasifikasi = :no_klasifikasi WHERE id = :id',
        [
            'id' => $id,
            'judul_buku' => $request->judul_buku,
            'no_rak' => $request->no_rak,
            'nama_pengarang' => $request->nama_pengarang,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'jumlah' => $request->jumlah,
            'jenis_buku' => $request->jenis_buku,
            'no_klasifikasi' => $request->no_klasifikasi,
        ]
        );
        return redirect()->route('data_buku')->with('success', 'Data buku berhasil diubah');
    }

    public function delete_buku($id){
        $buku = Buku::find($id);
        $buku->delete();
        return redirect()->route('data_buku')->with('success', 'Data buku berhasil dihapus');
    }
}
