@extends('user.navtop')
@section('content')

<div class="page-header-band">
    <h2 class="page-title">PEMINJAMAN <span class="accent">BERHASIL</span></h2>
    <p class="page-sub">Simpan/cetak invoice ini dan bawa saat mengambil & mengembalikan buku.</p>
</div>

<div class="sukses-card-wrap">
    <div class="sukses-card">
        <div class="sukses-status-row">
            <span class="material-symbols-outlined sukses-check">check_circle</span>
            <div>
                <h3>Terima kasih, {{ $peminjamans->first()->nama }}</h3>
                <p>Peminjaman kamu sudah tercatat. Status: <span class="status-pill status-dipinjam">Dipinjam</span></p>
            </div>
        </div>

        <div class="sukses-grid">
            <div>
                <span class="sukses-label">NIP</span>
                <p>{{ $peminjamans->first()->nip }}</p>
            </div>
            <div>
                <span class="sukses-label">Email</span>
                <p>{{ $peminjamans->first()->email }}</p>
            </div>
            <div>
                <span class="sukses-label">No HP</span>
                <p>{{ $peminjamans->first()->telepon }}</p>
            </div>
            <div>
                <span class="sukses-label">Tanggal &amp; Jam Peminjaman</span>
                <p>{{ \Carbon\Carbon::parse($peminjamans->first()->tanggal_pinjam)->translatedFormat('d M Y, H:i') }} WIB</p>
            </div>
            <div>
                <span class="sukses-label">Batas Kembali</span>
                <p>{{ \Carbon\Carbon::parse($peminjamans->first()->tanggal_pengembalian)->translatedFormat('d M Y') }}</p>
            </div>
        </div>

        <h4 class="sukses-subheading">Buku yang Dipinjam ({{ $peminjamans->count() }})</h4>
        <div class="sukses-book-list">
            @foreach ($peminjamans as $p)
            <div class="sukses-book-item">
                <div>
                    <p class="sukses-book-title">{{ $p->judul }}</p>
                    <p class="sukses-book-meta">No. Rak {{ $p->rak }} &middot; No. Klasifikasi {{ $p->klasifikasi }}</p>
                </div>
                <span class="status-pill status-dipinjam">Dipinjam</span>
            </div>
            @endforeach
        </div>

        <div class="sukses-actions">
            <a href="{{ route('mainpage') }}" class="sukses-btn sukses-btn-secondary">Kembali ke Beranda</a>
            <a href="{{ route('peminjaman_invoice', ['ids' => $ids]) }}" target="_blank" class="sukses-btn sukses-btn-primary">
                <span class="material-symbols-outlined" style="font-size: 18px; vertical-align: -4px;">print</span>
                Cetak Invoice
            </a>
        </div>
    </div>
</div>

<style>
    .sukses-card-wrap {
        max-width: 720px;
        margin: -56px auto 60px auto;
        padding: 0 5%;
        position: relative;
        z-index: 5;
    }

    .sukses-card {
        background: var(--surface);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 30px 32px 34px 32px;
    }

    .sukses-status-row {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        margin-bottom: 24px;
    }

    .sukses-check { color: #2E8B4F; font-size: 34px; }

    .sukses-status-row h3 { margin: 0 0 4px 0; font-size: 19px; color: var(--ink); }
    .sukses-status-row p { margin: 0; font-size: 14px; color: var(--text-muted); }

    .status-pill {
        display: inline-block;
        padding: 3px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-dipinjam { background: #FBEEDB; color: #96692A; }
    .status-kembali { background: #E4F3E8; color: #1F6D2C; }
    .status-diperpanjang { background: #E4ECFB; color: #2C4E9E; }

    .sukses-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 22px;
        padding: 18px 0;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
        margin-bottom: 24px;
    }

    .sukses-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--text-muted);
        margin-bottom: 2px;
    }

    .sukses-grid p { margin: 0; font-size: 14px; color: var(--text); }

    .sukses-subheading {
        font-size: 14px;
        color: var(--ink);
        margin: 0 0 12px 0;
    }

    .sukses-book-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 28px;
    }

    .sukses-book-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: var(--paper);
        border-radius: var(--radius-sm);
        padding: 12px 16px;
    }

    .sukses-book-title { margin: 0 0 2px 0; font-size: 14px; font-weight: 600; color: var(--text); }
    .sukses-book-meta { margin: 0; font-size: 12.5px; color: var(--text-muted); }

    .sukses-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .sukses-btn {
        flex: 1;
        text-align: center;
        padding: 12px 20px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
    }

    .sukses-btn-secondary {
        background: var(--paper);
        border: 1.5px solid var(--line);
        color: var(--text);
    }

    .sukses-btn-primary {
        background: var(--gold);
        color: #fff;
    }
</style>
@endsection
