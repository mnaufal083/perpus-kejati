{{--
    Partial tabel daftar buku, dipakai bersama oleh:
    - user/mainpage.blade.php (Beranda)       -> mode = 'mainpage'
    - user/peminjamanpage.blade.php (Peminjaman) -> mode = 'peminjaman' (ada kolom checkbox "Pinjam")

    Variabel yang dibutuhkan:
    - $datas   : hasil paginate() dari Buku (sudah difilter & diurutkan)
    - $keyword : kata kunci pencarian aktif, dipakai untuk menyorot (highlight) hasil yang cocok
    - $mode    : 'mainpage' atau 'peminjaman'

    Partial ini dirender baik dari controller halaman penuh (indexMain/indexPeminjaman)
    maupun dari endpoint AJAX (searchMain/searchPeminjaman) untuk live search tanpa reload.
--}}
@php
    $routeName = $mode === 'peminjaman' ? 'peminjamanpage' : 'mainpage';

    $sortLink = function ($column) use ($routeName) {
        $params = request()->except('page');
        $currentSort = $params['sort'] ?? 'id';
        $currentDirection = $params['direction'] ?? 'desc';
        $nextDirection = ($currentSort === $column && $currentDirection === 'asc') ? 'desc' : 'asc';
        $params['sort'] = $column;
        $params['direction'] = $nextDirection;

        return [
            'url' => route($routeName, $params),
            'active' => $currentSort === $column,
            'direction' => $currentDirection,
        ];
    };
@endphp

<div class="listing-toolbar">
    <form action="{{ route($routeName) }}" method="get" class="display-flex-between" data-live-pagesize-form>
        @foreach (request()->except(['pagination', 'page']) as $key => $value)
            @if (is_array($value))
                @foreach ($value as $v)
                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                @endforeach
            @else
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <label for="pagination">Menampilkan</label>
        <select name="pagination" id="pagination"
            onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
            <option selected>{{ $datas->perPage() }}</option>
            <option value="10">10</option>
            <option value="20">20</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
        <span>data &middot; {{ $datas->total() }} hasil ditemukan</span>
    </form>
</div>

<div class="book-table-wrap">
    <table class="book-table">
        <thead>
            <tr>
                <th class="center">No</th>
                @foreach ([
                    'judul_buku' => 'Judul Buku',
                    'no_rak' => 'No Rak',
                    'no_klasifikasi' => 'No Klasifikasi',
                    'nama_pengarang' => 'Pengarang',
                    'penerbit' => 'Penerbit',
                    'tahun_terbit' => 'Tahun Terbit',
                    'jumlah' => 'Jumlah',
                    'jenis_buku' => 'Jenis Buku',
                ] as $column => $label)
                @php $s = $sortLink($column); @endphp
                <th class="{{ in_array($column, ['no_rak', 'penerbit', 'tahun_terbit', 'jumlah', 'jenis_buku']) ? 'center' : '' }}">
                    <a href="{{ $s['url'] }}" class="sort-link {{ $s['active'] ? 'active' : '' }}">
                        {{ $label }}
                        <span class="sort-icon">{{ $s['active'] ? ($s['direction'] === 'asc' ? '▲' : '▼') : '↕' }}</span>
                    </a>
                </th>
                @endforeach
                @if ($mode === 'peminjaman')
                <th class="center">Pinjam</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @php
                $nomor = $datas->currentPage() * $datas->perPage() - $datas->perPage() + 1;
            @endphp
            @forelse ($datas as $data)
            <tr>
                <td class="center" data-label="No">{{ $nomor++ }}</td>
                <td data-label="Judul Buku">{!! \App\Models\Buku::highlight($data->judul_buku, $keyword) !!}</td>
                <td class="center" data-label="No Rak">{!! \App\Models\Buku::highlight($data->no_rak, $keyword) !!}</td>
                <td data-label="No Klasifikasi">{!! \App\Models\Buku::highlight($data->no_klasifikasi, $keyword) !!}</td>
                <td data-label="Pengarang">{!! \App\Models\Buku::highlight($data->nama_pengarang, $keyword) !!}</td>
                <td class="center" data-label="Penerbit">{!! \App\Models\Buku::highlight($data->penerbit, $keyword) !!}</td>
                <td class="center" data-label="Tahun Terbit">{!! \App\Models\Buku::highlight($data->tahun_terbit, $keyword) !!}</td>
                <td class="center" data-label="Jumlah">{{ $data->jumlah }}</td>
                <td class="center" data-label="Jenis Buku">{!! \App\Models\Buku::highlight($data->jenis_buku, $keyword) !!}</td>
                @if ($mode === 'peminjaman')
                <td class="center" data-label="Pinjam">
                    <input class="book-checkbox" type="checkbox" id="{{ $data->id }}" name="buku_id[]"
                        value="{{ $data->id }}" onclick="saveToLocalStorage({{ $data->id }})">
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="{{ $mode === 'peminjaman' ? 9 : 8 }}" class="center empty-result">
                    Tidak ada buku yang cocok dengan pencarian kamu. Coba kata kunci lain atau hapus filter kategori.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="bottom-buttons">
    @if ($mode === 'mainpage')
    <a href="/peminjamanpage">
        <button id="peminjaman-buku" onclick="bebasku()" type="button">Peminjaman Buku</button>
    </a>
    @else
    <button class="tabel-kembali" id="reset-buku-btn" type="button" onclick="bebasku()"
        style="background-color: var(--paper); border: 1.5px solid var(--line); border-radius: 999px; padding: 11px 26px; font-weight: 600; font-size: 14px; color: var(--text);">
        Reset Buku
    </button>
    @endif

    <div id="bottom-right">
        <p>Halaman {{ $datas->currentPage() }}/{{ $datas->lastPage() }}</p>

        @if ($datas->currentPage() != 1)
        <a href="{{ $datas->previousPageUrl() }}">
            <button id="tabel-sebelumnya" type="button">
                🡰 Sebelumnya </button>
        </a>
        @endif

        @if ($datas->currentPage() >= 4)
        <a href="{{ $datas->url(1) }}">
            <button class="tabel-nomor" type="button">
                &lt;&lt;
            </button>
        </a>
        @endif

        @if ($datas->currentPage() == $datas->lastPage() && $datas->lastPage() >= 5)
        <a href="{{ $datas->url($datas->currentPage() - 4) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 4 }}</button>
        </a>
        <a href="{{ $datas->url($datas->currentPage() - 3) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 3 }}</button>
        </a>
        @elseif ($datas->currentPage() == $datas->lastPage() - 1 && $datas->lastPage() >= 4)
        <a href="{{ $datas->url($datas->currentPage() - 3) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 3 }}</button>
        </a>
        @endif

        @if ($datas->currentPage() >= 3 || ($datas->currentPage() == $datas->lastPage() && $datas->lastPage() >= 3))
        <a href="{{ $datas->url($datas->currentPage() - 2) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 2 }}</button>
        </a>
        <a href="{{ $datas->url($datas->currentPage() - 1) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 1 }}</button>
        </a>
        @elseif ($datas->currentPage() == 2 && $datas->lastPage() >= 2)
        <a href="{{ $datas->url($datas->currentPage() - 1) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() - 1 }}</button>
        </a>
        @endif

        @if ($datas->lastPage() != 1)
        <a href="{{ $datas->url($datas->currentPage()) }}">
            <button class="tabel-nomor" id="nomor-terpilih" type="button">{{ $datas->currentPage() }}</button>
        </a>
        @endif

        @if ($datas->currentPage() == $datas->lastPage() - 1 && $datas->lastPage() >= 2)
        <a href="{{ $datas->url($datas->currentPage() + 1) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 1 }}</button>
        </a>
        @elseif ($datas->currentPage() != $datas->lastPage() && $datas->lastPage() >= 3)
        <a href="{{ $datas->url($datas->currentPage() + 1) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 1 }}</button>
        </a>
        <a href="{{ $datas->url($datas->currentPage() + 2) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 2 }}</button>
        </a>
        @endif

        @if ($datas->currentPage() == 1 && $datas->lastPage() >= 4)
        <a href="{{ $datas->url($datas->currentPage() + 3) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 3 }}</button>
        </a>
        <a href="{{ $datas->url($datas->currentPage() + 4) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 4 }}</button>
        </a>
        @elseif ($datas->currentPage() == 2 && $datas->lastPage() >= 3)
        <a href="{{ $datas->url($datas->currentPage() + 3) }}">
            <button class="tabel-nomor" type="button">{{ $datas->currentPage() + 3 }}</button>
        </a>
        @endif

        @if ($datas->currentPage() <= $datas->lastPage() - 3)
        <a href="{{ $datas->url($datas->lastPage()) }}">
            <button class="tabel-nomor" type="button">&gt;&gt;</button>
        </a>
        @endif

        @if ($datas->currentPage() != $datas->lastPage())
        <a href="{{ $datas->nextPageUrl() }}">
            <button id="tabel-selanjutnya" type="button">
                Selanjutnya 🡲
            </button>
        </a>
        @endif
    </div>
</div>
