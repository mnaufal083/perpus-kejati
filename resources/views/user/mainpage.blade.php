@extends('user.navtop')
@section('content')

<div class="search-card-wrap">
    <div class="search-card">
        <h3 class="text-pencarian">PENCARIAN</h3>
        <form id="selectform" action="{{ route('mainpage') }}" method="GET">
            <div class="search-fields" id="selectform">
                <div class="searches">
                    <h5 class="search-text">Judul Buku</h5>
                    <input class="search-field" id="judul-buku" name="judul_buku" type="text"
                        value="{{ request('judul_buku') }}" placeholder="Judul Buku">
                </div>
                <div class="searches">
                    <h5 class="search-text">Pengarang</h5>
                    <input class="search-field" id="pengarang-buku" name="nama_pengarang" type="text"
                        value="{{ request('nama_pengarang') }}" placeholder="Pengarang">
                </div>
                <div class="searches">
                    <h5 class="search-text">Penerbit</h5>
                    <input class="search-field" id="penerbit-buku" name="penerbit" type="text"
                        value="{{ request('penerbit') }}" placeholder="Penerbit">
                </div>
                <div class="searches">
                    <h5 class="search-text">Tahun Terbit</h5>
                    <input class="search-field" id="tahun-buku" name="tahun_terbit" type="text"
                        value="{{ request('tahun_terbit') }}" placeholder="Tahun Terbit">
                </div>
                <div class="searches">
                    <h5 class="search-text">Jenis Buku</h5>
                    <input class="search-field" id="jenis-buku" name="jenis_buku" type="text"
                        value="{{ request('jenis_buku') }}" placeholder="Jenis Buku">
                </div>
            </div>
            <div class="search-buttons">
                <button href="#" class="search-button" id="search-button-reset" onclick="document.getElementById('selectform').reset();
             document.getElementById('judul-buku').value = null;
             document.getElementById('pengarang-buku').value = null;
             document.getElementById('penerbit-buku').value = null;
             document.getElementById('tahun-buku').value = null;
             document.getElementById('jenis-buku').value = null;
             return false;">Reset</button>
                <button href="#" class="search-button" id="search-button-search" type="submit">Cari</button>
            </div>
        </form>

        @if ($kategori_list->count() > 0)
        <div class="kategori-chip-row">
            <span class="kategori-chip-label">Kategori:</span>
            @foreach ($kategori_list as $kategori)
            <a href="{{ route('mainpage', ['jenis_buku' => $kategori]) }}"
                class="kategori-chip {{ request('jenis_buku') == $kategori ? 'active' : '' }}">{{ $kategori }}</a>
            @endforeach
        </div>
        @endif
    </div>
</div>

<div class="beranda-extra">
    <div class="stat-row">
        <div class="stat-box">
            <span class="material-symbols-outlined">library_books</span>
            <div>
                <strong>{{ $datas->total() }}</strong>
                <span>Total Koleksi</span>
            </div>
        </div>
        <div class="stat-box">
            <span class="material-symbols-outlined">category</span>
            <div>
                <strong>{{ $jumlah_kategori }}</strong>
                <span>Kategori Tersedia</span>
            </div>
        </div>
        <div class="stat-box">
            <span class="material-symbols-outlined">event_available</span>
            <div>
                <strong>14 Hari</strong>
                <span>Masa Peminjaman</span>
            </div>
        </div>
    </div>

    @if ($buku_terbaru->count() > 0)
    <div class="newest-books">
        <h4 class="newest-books-heading">Baru Ditambahkan</h4>
        <div class="newest-books-grid">
            @foreach ($buku_terbaru as $bt)
            <div class="newest-book-card">
                <span class="newest-book-badge">{{ $bt->jenis_buku }}</span>
                <p class="newest-book-title">{{ $bt->judul_buku }}</p>
                <p class="newest-book-author">{{ $bt->nama_pengarang }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

<div class="tabel-buku">
    <div class="daftar-buku-row">
        <h3 class="daftar-buku">Daftar Buku</h3>
    </div>
    <div class="listing-toolbar">
        <form action="{{url('/mainpage')}}" method="get" class="display-flex-between">
            <label for="pagination">Menampilkan</label>
            <select name="pagination" id="pagination" onchange="this.form.submit()">
                <option selected>{{ $datas->count() }}</option>
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span>data</span>
        </form>
    </div>

    <div class="book-table-wrap">
        <table class="book-table">
            <thead>
                <tr>
                    <th class="center">No</th>
                    <th>Judul Buku</th>
                    <th>No Klasifikasi</th>
                    <th>Pengarang</th>
                    <th class="center">Penerbit</th>
                    <th class="center">Tahun Terbit</th>
                    <th class="center">Jumlah</th>
                    <th class="center">Jenis Buku</th>
                </tr>
            </thead>
            <tbody>
                @php
                $nomor = $datas->currentPage() * $datas->count() - $datas->count() + 1;
                @endphp
                @foreach ($datas as $data)
                <tr>
                    <td class="center" data-label="No">{{ $nomor++ }}</td>
                    <td data-label="Judul Buku">{{ $data->judul_buku }}</td>
                    <td data-label="No Klasifikasi">{{ $data->no_klasifikasi }}</td>
                    <td data-label="Pengarang">{{ $data->nama_pengarang }}</td>
                    <td class="center" data-label="Penerbit">{{ $data->penerbit }}</td>
                    <td class="center" data-label="Tahun Terbit">{{ $data->tahun_terbit }}</td>
                    <td class="center" data-label="Jumlah">{{ $data->jumlah }}</td>
                    <td class="center" data-label="Jenis Buku">{{ $data->jenis_buku }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bottom-buttons">
        <a href="/peminjamanpage">
            <button id="peminjaman-buku" onclick="bebasku()">Peminjaman Buku</button>
        </a>

        <div id="bottom-right">
            <p>Halaman {{ $datas->currentPage() }}/{{ $datas->lastPage() }}</p>

            @if ($datas->currentPage() != 1)
            <a href="{{ $datas->previousPageUrl() }}">
                <button id="tabel-sebelumnya">
                    🡰 Sebelumnya </button>
            </a>
            @endif

            @if ($datas->currentPage() >= 4)
            <a href="{{ $datas->url(1) }}">
                <button class="tabel-nomor">
                    &lt;&lt;
                </button>
            </a>
            @endif

            @if ($datas->currentPage() == $datas->lastPage() && $datas->lastPage() >= 5)
            <a href="{{ $datas->url($datas->currentPage() - 4) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 4 }}</button>
            </a>
            <a href="{{ $datas->url($datas->currentPage() - 3) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 3 }}</button>
            </a>
            @elseif ($datas->currentPage() == $datas->lastPage() - 1 && $datas->lastPage() >= 4)
            <a href="{{ $datas->url($datas->currentPage() - 3) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 3 }}</button>
            </a>
            @endif

            @if ($datas->currentPage() >= 3 || ($datas->currentPage() == $datas->lastPage() &&
            $datas->lastPage() >= 3))
            <a href="{{ $datas->url($datas->currentPage() - 2) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 2 }}</button>
            </a>
            <a href="{{ $datas->url($datas->currentPage() - 1) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 1 }}</button>
            </a>
            @elseif ($datas->currentPage() == 2 && $datas->lastPage() >= 2)
            <a href="{{ $datas->url($datas->currentPage() - 1) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() - 1 }}</button>
            </a>
            @endif

            @if ($datas->lastPage() != 1)
            <a href="{{ $datas->url($datas->currentPage()) }}">
                <button class="tabel-nomor" id="nomor-terpilih">{{ $datas->currentPage() }}</button>
            </a>
            @endif

            @if ($datas->currentPage() == $datas->lastPage() - 1 && $datas->lastPage() >= 2)
            <a href="{{ $datas->url($datas->currentPage() + 1) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 1 }}</button>
            </a>
            @elseif ($datas->currentPage() != $datas->lastPage() && $datas->lastPage() >= 3)
            <a href="{{ $datas->url($datas->currentPage() + 1) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 1 }}</button>
            </a>
            <a href="{{ $datas->url($datas->currentPage() + 2) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 2 }}</button>
            </a>
            @endif

            @if ($datas->currentPage() == 1 && $datas->lastPage() >= 4)
            <a href="{{ $datas->url($datas->currentPage() + 3) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 3 }}</button>
            </a>
            <a href="{{ $datas->url($datas->currentPage() + 4) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 4 }}</button>
            </a>
            @elseif ($datas->currentPage() == 2 && $datas->lastPage() >= 3)
            <a href="{{ $datas->url($datas->currentPage() + 3) }}">
                <button class="tabel-nomor">{{ $datas->currentPage() + 3 }}</button>
            </a>
            @endif

            @if ($datas->currentPage() <= $datas->lastPage() - 3)
                <a href="{{ $datas->url($datas->lastPage()) }}">
                    <button class="tabel-nomor">&gt;&gt;</button>
                </a>
                @endif

                @if ($datas->currentPage() != $datas->lastPage())
                <a href="{{ $datas->nextPageUrl() }}">
                    <button id="tabel-selanjutnya">
                        Selanjutnya 🡲
                    </button>
                </a>
                @endif
        </div>
    </div>
</div>

<script>
    document.getElementById("selectform").addEventListener("reset", function(event) {
        event.preventDefault();
        window.location.href = '/mainpage';
    });
</script>
<script>
    function bebasku() {
            localStorage.removeItem("selected_ids");
            location.reload();
        };
</script>
@endsection
