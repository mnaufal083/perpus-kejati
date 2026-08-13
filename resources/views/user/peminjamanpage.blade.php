@extends('user.navtop')
@section('content')

<div class="page-header-band">
    <h2 class="page-title">PEMINJAMAN <span class="accent">BUKU</span></h2>
    <p class="page-sub">Pilih buku dari daftar, lalu lengkapi formulir peminjaman di bawah.</p>
</div>

<div class="search-card-wrap compact">
    <div class="search-card">
        <h3 class="text-pencarian">PENCARIAN</h3>
        <form id="selectform" action="{{ route('peminjamanpage') }}" method="GET">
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
    </div>
</div>

<div class="tabel-buku">
    <h3 class="daftar-buku">Daftar Buku</h3>
    <div class="listing-toolbar">
        <form action="{{ url('/peminjamanpage') }}" method="get" class="display-flex-between">
            <label for="pagination">Menampilkan</label>
            <select name="pagination" id="pagination" onchange="this.form.submit()">
                <option selected>{{ $datas->perPage() }}</option>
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
                    <th class="center">Pinjam</th>
                </tr>
            </thead>
            <tbody>
                @php
                $nomor = $datas->currentPage() * $datas->perPage() - $datas->perPage() + 1;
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
                    <td class="center" data-label="Pinjam">
                        <input class="book-checkbox" type="checkbox" id="{{ $data->id }}" name="buku_id[]"
                            value="{{ $data->id }}" onclick="saveToLocalStorage({{ $data->id }})">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="bottom-buttons">
        <button class="tabel-kembali" id="reset-buku-btn" type="button" onclick="bebasku()"
            style="background-color: var(--paper); border: 1.5px solid var(--line); border-radius: 999px; padding: 11px 26px; font-weight: 600; font-size: 14px; color: var(--text);">
            Reset Buku
        </button>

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
                <button class="tabel-nomor" type="button" id="nomor-terpilih">{{ $datas->currentPage() }}</button>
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
    document.getElementById("selectform").addEventListener("reset", function(event) {
        event.preventDefault();
        window.location.href = '/peminjamanpage';
    });
</script>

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

    // Saat halaman dimuat: pulihkan checkbox yang sudah dipilih sebelumnya (misal habis pindah halaman/pagination)
    document.addEventListener('DOMContentLoaded', function () {
        getSelectedIds().forEach(id => {
            const el = document.querySelector(`input[value="${id}"]`);
            if (el) el.checked = true;
        });
        syncHiddenInput();
        updateSelectedSummary();
    });
</script>

<script>
    function bebasku() {
        localStorage.removeItem("selected_ids");
        location.reload();
    };
</script>
@endsection
