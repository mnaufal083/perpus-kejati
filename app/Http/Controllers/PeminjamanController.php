<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{

    // Store data peminjaman dari user
    public function store_peminjaman(Request $request){

        // validasi data
        $data = $request->validate([
            'nama' => 'required',
            'nip' => 'required',
            'email' => 'required',
            'telepon' => 'required',
            'buku_id' => 'required'
        ]);

        // Konversi input string ke array
        $buku_ids = array_filter(explode(" ", trim($request->buku_id)));

        // store data, kurangi stok buku, kumpulkan id peminjaman yang baru dibuat
        $peminjaman_ids = [];
        foreach ($buku_ids as $buku_id) {
            $peminjaman = new Peminjaman();
            $peminjaman->nama = $data['nama'];
            $peminjaman->nip = $data['nip'];
            $peminjaman->email = $data['email'];
            $peminjaman->telepon = $data['telepon'];
            $peminjaman->tanggal_pinjam = now();
            $peminjaman->tanggal_pengembalian = now()->addDays(14);
            $peminjaman->buku_id = intval($buku_id);
            $peminjaman->save();

            $peminjaman_ids[] = $peminjaman->id;

            $buku = Buku::find($buku_id);
            if ($buku && $buku->jumlah > 0) {
                $buku->jumlah = $buku->jumlah - 1;
                $buku->save();
            }
        }

        // Arahkan ke halaman konfirmasi (bukan langsung download PDF diam-diam)
        $ids = implode(',', $peminjaman_ids);
        return redirect()->route('peminjaman_sukses', ['ids' => $ids]);
    }

    // Halaman konfirmasi setelah berhasil mengajukan peminjaman
    public function sukses_peminjaman($ids){
        $id_array = array_filter(explode(',', $ids));

        $peminjamans = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select('peminjaman.*', 'buku.judul_buku as judul', 'buku.no_rak as rak', 'buku.no_klasifikasi as klasifikasi')
            ->whereIn('peminjaman.id', $id_array)
            ->get();

        if ($peminjamans->isEmpty()) {
            return redirect()->route('peminjamanpage');
        }

        return view('user.peminjaman_sukses', ['peminjamans' => $peminjamans, 'ids' => $ids]);
    }

    // Cetak / download invoice PDF untuk satu atau beberapa data peminjaman
    public function invoice($ids){
        $id_array = array_filter(explode(',', $ids));

        $peminjamans = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select('peminjaman.*', 'buku.judul_buku as judul', 'buku.no_rak as rak', 'buku.no_klasifikasi as klasifikasi')
            ->whereIn('peminjaman.id', $id_array)
            ->get();

        if ($peminjamans->isEmpty()) {
            abort(404);
        }

        $peminjaman = $peminjamans->first();

        // Sisipkan logo sebagai base64 supaya pasti tampil di PDF (path file kadang tidak terbaca dompdf)
        $logoPath = public_path('images/logo-kejati-footer.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('user.invoicepage', compact('peminjaman', 'peminjamans', 'logoBase64'))
            ->setOptions(['defaultFont' => 'Poppins']);
        return $pdf->stream('invoice-peminjaman.pdf');
    }

    // Show data ke tabel peminjaman
    public function data_peminjaman(){
        $peminjaman = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select('peminjaman.*', 'buku.judul_buku as judul', 'buku.no_rak as rak')
            ->orderBy('id', 'DESC')
            ->get();
        // dd($peminjaman);
        return view('admin.peminjaman.index', ['peminjaman' => $peminjaman], );
    }

    public function update_pengembalian($id){
        // dd($id);
        $peminjaman = Peminjaman::find($id);
        // dd($peminjaman);

        // Mengecek kondisi status buku
        if($peminjaman->status == 'Kembali'){
            return redirect()->route('data_peminjaman')->with('error', 'Buku sudah dikembalikan sebelumnya');
        }

        // update jumlah buku
        $buku = Buku::find($peminjaman->buku_id);
        $buku->jumlah += 1;
        $buku->save();

        $peminjaman->status = "Kembali";
        $peminjaman->save();
        return redirect()->route('data_peminjaman')->with('success', 'Buku telah berhasil dikembalikan');
    }

    // pergi ke tampilan edit buku
    public function edit_peminjaman($id) {
        $peminjaman = DB::table('peminjaman')
            ->join('buku', 'peminjaman.buku_id', '=', 'buku.id')
            ->select('peminjaman.*', 'buku.judul_buku as judul')
            ->where('peminjaman.id', '=', $id)
            ->get();

        // Data yang sudah dikembalikan tidak boleh diedit/diperpanjang lagi
        if ($peminjaman->isEmpty() || $peminjaman->first()->status == 'Kembali') {
            return redirect()->route('data_peminjaman')->with('error', 'Peminjaman ini sudah dikembalikan, tidak bisa diperpanjang lagi');
        }

        return view('admin.peminjaman.edit', ['peminjaman'=> $peminjaman]);
    }

    // update buku dengan query builder dan typed Bindings
    public function update_peminjaman($id, Request $request) {

        $data = $request->validate([
            'tanggal_pengembalian' => 'required|date',
        ]);

        $peminjaman = Peminjaman::find($id);

        if (!$peminjaman) {
            return redirect()->route('data_peminjaman')->with('error', 'Data peminjaman tidak ditemukan');
        }
        if ($peminjaman->status == 'Kembali') {
            return redirect()->route('data_peminjaman')->with('error', 'Gagal perpanjang karena buku sudah dikembalikan');
        }
        if ($peminjaman->status == 'Diperpanjang') {
            return redirect()->route('data_peminjaman')->with('error', 'Gagal perpanjang karena sudah pernah diperpanjang');
        }

        $peminjaman->tanggal_pengembalian = $data['tanggal_pengembalian'];
        $peminjaman->status = "Diperpanjang";
        $peminjaman->save();

        return redirect()->route('data_peminjaman')->with('success', 'Peminjaman berhasil di perpanjang');
    }

    public function delete_peminjaman($id){
        $peminjaman = Peminjaman::find($id);
        if($peminjaman->status != 'Kembali'){
            return redirect()->route('data_peminjaman')->with('error', 'Hapus peminjaman gagal karena buku belum dikembalikan');
        }
        $peminjaman->delete();
        return redirect()->route('data_peminjaman')->with('success', 'Peminjaman berhasil dihapus');
    }
}
