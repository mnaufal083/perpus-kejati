@extends('user.navtop')
@section('content')

<div class="page-header-band">
    <h2 class="page-title">PEMINJAMAN <span class="accent">BUKU</span></h2>
    <p class="page-sub">Pilih buku dari daftar, lalu lengkapi formulir peminjaman di bawah.</p>
</div>

<div class="search-card-wrap compact">
    <div class="search-card">
        <h3 class="text-pencarian">PENCARIAN</h3>
        <form id="selectform" action="{{ route('peminjamanpage') }}" method="GET" data-live-search-form>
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
            @foreach ((array) request('kategori', []) as $k)
                <input type="hidden" name="kategori[]" value="{{ $k }}">
            @endforeach
            <div class="search-buttons">
                <button type="button" class="search-button" id="search-button-reset" onclick="window.location.href = '{{ route('peminjamanpage') }}';">Reset</button>
                <button type="submit" class="search-button" id="search-button-search">Cari</button>
            </div>
        </form>

        <div id="kategori-chip-region">
            @include('user.partials.kategori-chips', [
                'kategori_list' => $kategori_list,
                'selected' => array_values(array_filter((array) request('kategori', []))),
                'keyword' => trim((string) request('q')),
                'routeName' => 'peminjamanpage',
            ])
        </div>
    </div>
</div>

<div class="tabel-buku">
    <h3 class="daftar-buku">Daftar Buku</h3>

    <div id="buku-table-region"
        data-mode="peminjaman"
        data-search-url="{{ route('peminjamanpage.search') }}"
        data-page-url="{{ route('peminjamanpage') }}">
        @include('user.partials.buku-table', [
            'datas' => $datas,
            'keyword' => trim((string) request('q')),
            'mode' => 'peminjaman',
        ])
    </div>
</div>

<div class="how-it-works">
    <div class="how-step">
        <span class="how-step-number">1</span>
        <div>
            <h4>Pilih Buku</h4>
            <p>Centang kolom "Pinjam" pada buku yang ingin dipinjam di tabel atas (maksimal 3 buku).</p>
        </div>
    </div>
    <div class="how-step">
        <span class="how-step-number">2</span>
        <div>
            <h4>Isi Data Diri</h4>
            <p>Lengkapi formulir di bawah dengan nama, NIP, email, dan nomor HP kamu.</p>
        </div>
    </div>
    <div class="how-step">
        <span class="how-step-number">3</span>
        <div>
            <h4>Cetak Invoice</h4>
            <p>Setelah kirim, invoice bukti peminjaman muncul — bawa saat mengambil buku.</p>
        </div>
    </div>
</div>

<div class="selected-summary-wrap">
    <div class="selected-summary" id="selected-summary">
        <span class="material-symbols-outlined" style="color: var(--gold); font-size: 22px;">library_books</span>
        <p id="selected-summary-text">Belum ada buku yang dipilih. Centang buku di tabel atas untuk mulai meminjam.</p>
    </div>
</div>

<form action="{{ route('store_peminjaman') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-peminjaman-split" style="max-width: 1180px; margin: 0 auto 60px auto;">
        <div class="form-side-panel">
            <span class="material-symbols-outlined form-side-icon">local_library</span>
            <h3>Hampir Selesai</h3>
            <p>Lengkapi data diri di samping untuk menyelesaikan pengajuan peminjaman bukumu.</p>
            <ul class="form-side-list">
                <li>
                    <span class="material-symbols-outlined">verified_user</span>
                    Data kamu hanya dipakai untuk keperluan peminjaman
                </li>
                <li>
                    <span class="material-symbols-outlined">receipt_long</span>
                    Invoice otomatis dibuat setelah kirim
                </li>
                <li>
                    <span class="material-symbols-outlined">event_available</span>
                    Masa pinjam 14 hari sejak buku diambil
                </li>
            </ul>
        </div>

        <div class="peminjaman-contents">
            <h2>Form <span class="teks-ungu" style="color: var(--gold);">Peminjaman</span></h2>
            <div class="peminjaman-grid">
                <div class="field-group">
                    <h5 class="teks-peminjaman">Nama</h5>
                    <div class="input-with-icon">
                        <span class="material-symbols-outlined">person</span>
                        <input class="isian-peminjaman" type="text" placeholder="Nama Peminjam" name="nama">
                    </div>
                </div>
                <div class="field-group">
                    <h5 class="teks-peminjaman">NIP</h5>
                    <div class="input-with-icon">
                        <span class="material-symbols-outlined">badge</span>
                        <input class="isian-peminjaman" type="text" placeholder="Nomor Induk Pegawai" name="nip">
                    </div>
                </div>
                <div class="field-group">
                    <h5 class="teks-peminjaman">Email</h5>
                    <div class="input-with-icon">
                        <span class="material-symbols-outlined">mail</span>
                        <input class="isian-peminjaman" type="text" placeholder="kejatijateng123@gmail.com" name="email">
                    </div>
                </div>
                <div class="field-group">
                    <h5 class="teks-peminjaman">No HP</h5>
                    <div class="input-with-icon">
                        <span class="material-symbols-outlined">call</span>
                        <input class="isian-peminjaman" type="text" placeholder="08xxxxxxxxxxx" name="telepon">
                    </div>
                </div>
                <input id="idBuku" type="text" name="buku_id" hidden>
            </div>
            <div id="kirim-placement">
                <button type="submit" id="kirim-peminjaman">Kirim</button>
            </div>
        </div>
    </div>
</form>

<script>
    function getSelectedIds() {
        return JSON.parse(localStorage.getItem('selected_ids')) || [];
    }

    function syncHiddenInput() {
        const input = document.getElementById("idBuku");
        if (input) input.value = getSelectedIds().join(' ');
    }

    function updateSelectedSummary() {
        const summaryText = document.getElementById('selected-summary-text');
        const summaryBox = document.getElementById('selected-summary');
        if (!summaryText) return;
        const selectedIds = getSelectedIds();
        const count = selectedIds.length;
        if (count === 0) {
            summaryText.textContent = 'Belum ada buku yang dipilih. Centang buku di tabel atas untuk mulai meminjam.';
            summaryBox.classList.remove('has-selection');
        } else {
            const titles = [];
            selectedIds.forEach(id => {
                const el = document.querySelector(`input[value="${id}"]`);
                if (el) {
                    const row = el.closest('tr');
                    if (row) {
                        const judul = row.querySelector('td[data-label="Judul Buku"]');
                        if (judul) titles.push(judul.textContent.trim());
                    }
                }
            });
            let text = count + ' buku dipilih';
            if (titles.length) {
                text += ': ' + titles.join(', ');
                if (titles.length < count) text += `, +${count - titles.length} lainnya`;
            }
            summaryText.textContent = text;
            summaryBox.classList.add('has-selection');
        }
    }

    // Klik checkbox: simpan pilihan & update tampilan secara instan, TANPA reload halaman
    function saveToLocalStorage(id) {
        let selectedIds = getSelectedIds();
        if (event.target.checked) {
            selectedIds.push(id);
        } else {
            selectedIds = selectedIds.filter(selectedId => selectedId !== id);
        }
        localStorage.setItem('selected_ids', JSON.stringify(selectedIds));
        syncHiddenInput();
        updateSelectedSummary();
    }

    // Pulihkan checkbox yang sudah dipilih sebelumnya (dipanggil saat load awal DAN
    // setiap kali tabel diperbarui lewat live search AJAX, supaya centang tidak hilang
    // saat pindah halaman/filter tanpa reload).
    function restoreCheckboxSelection() {
        getSelectedIds().forEach(id => {
            const el = document.querySelector(`input[value="${id}"]`);
            if (el) el.checked = true;
        });
        syncHiddenInput();
        updateSelectedSummary();
    }

    document.addEventListener('DOMContentLoaded', restoreCheckboxSelection);
</script>

<script>
    function bebasku() {
        localStorage.removeItem("selected_ids");
        location.reload();
    };
</script>
@endsection
