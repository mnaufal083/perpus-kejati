@extends('user.navtop')
@section('content')

<div class="search-card-wrap">
    <div class="search-card">
        <h3 class="text-pencarian">PENCARIAN</h3>
        <form id="selectform" action="{{ route('mainpage') }}" method="GET" data-live-search-form>
            <div class="search-fields search-fields-single">
                <div class="searches searches-full">
                    <h5 class="search-text">Cari Buku</h5>
                    <div class="search-field-icon-wrap">
                        <span class="material-symbols-outlined search-field-icon">search</span>
                        <input class="search-field search-field-lg" id="keyword-buku" name="q" type="text"
                            value="{{ request('q') }}" autocomplete="off"
                            placeholder="Ketik judul, pengarang, penerbit, jenis buku, atau nomor rak...">
                        <span class="search-field-spinner" id="search-spinner" hidden></span>
                    </div>
                </div>
            </div>
            {{-- Kategori yang sedang aktif dipilih tetap ikut terkirim saat form ini di-submit manual (tanpa JS) --}}
            @foreach ((array) request('kategori', []) as $k)
                <input type="hidden" name="kategori[]" value="{{ $k }}">
            @endforeach
            <div class="search-buttons">
                <button type="button" class="search-button" id="search-button-reset" onclick="window.location.href = '{{ route('mainpage') }}';">Reset</button>
                <button type="submit" class="search-button" id="search-button-search">Cari</button>
            </div>
        </form>

        <div id="kategori-chip-region">
            @include('user.partials.kategori-chips', [
                'kategori_list' => $kategori_list,
                'selected' => array_values(array_filter((array) request('kategori', []))),
                'keyword' => trim((string) request('q')),
                'routeName' => 'mainpage',
            ])
        </div>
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

    <div id="buku-table-region"
        data-mode="mainpage"
        data-search-url="{{ route('mainpage.search') }}"
        data-page-url="{{ route('mainpage') }}">
        @include('user.partials.buku-table', [
            'datas' => $datas,
            'keyword' => trim((string) request('q')),
            'mode' => 'mainpage',
        ])
    </div>
</div>

<script>
    function bebasku() {
            localStorage.removeItem("selected_ids");
        };
</script>
@endsection
