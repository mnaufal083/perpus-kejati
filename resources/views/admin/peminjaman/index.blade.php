@extends('admin.layouts.main')
@section('container')

<!-- DataTales Example -->
<div id="content" style="width:100%;">
    <div class="card shadow mb-4">
        <div class="card-body">
            <h3 class="title">Peminjaman <span class="teks-ungu">Buku</span></h3>
            <div class="table-responsive">
                <table id="table" class="table table-striped" style="width:100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Nama Peminjam</th>
                            <th>Buku Dipinjam</th>
                            <th class="text-center">Tgl Pinjam</th>
                            <th class="text-center">Tgl Kembali</th>
                            <th class="text-center">No. Telp</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $nomor = 1; @endphp
                        @foreach ($grouped as $kode => $items)
                        @php
                            $first = $items->first();
                            $totalBuku = $items->count();
                            $sudahKembali = $items->where('status', 'Kembali')->count();
                            $semuaKembali = $sudahKembali == $totalBuku;
                            $adaDiperpanjang = $items->where('status', 'Diperpanjang')->count() > 0;
                            $allIds = $items->pluck('id')->implode(',');
                            $rowId = 'grp-' . \Illuminate\Support\Str::slug($kode);
                        @endphp
                        <tr>
                            <td class="text-center">{{ $nomor++ }}</td>
                            <td>{{ $first->nama }}</td>
                            <td>
                                <p class="detail-book-title" style="margin-bottom: 2px;">{{ $first->judul }}</p>
                                <span style="font-size: 11.5px; color: var(--text-muted);">Rak {{ $first->rak }}</span>
                                @if ($totalBuku > 1)
                                <a href="javascript:void(0)" onclick="document.getElementById('{{ $rowId }}').classList.toggle('open'); document.getElementById('{{ $rowId }}-chevron').classList.toggle('open')"
                                    class="detail-toggle-link">
                                    + {{ $totalBuku - 1 }} buku lainnya <span id="{{ $rowId }}-chevron" class="detail-chevron">▾</span>
                                </a>
                                <div id="{{ $rowId }}" class="peminjaman-detail-panel">
                                    @foreach ($items as $bk)
                                    @php
                                        $bkStatusClass = match($bk->status) {
                                            'Kembali' => 'status-badge-kembali',
                                            'Diperpanjang' => 'status-badge-diperpanjang',
                                            default => 'status-badge-dipinjam',
                                        };
                                        $bkStatusLabel = match($bk->status) {
                                            'Kembali' => 'Kembali',
                                            'Diperpanjang' => 'Diperpanjang',
                                            default => 'Dipinjam',
                                        };
                                    @endphp
                                    <div class="peminjaman-detail-row">
                                        <div class="detail-book-info">
                                            <p class="detail-book-title">{{ $bk->judul }}</p>
                                            <div class="detail-book-meta">
                                                <span>Rak {{ $bk->rak }}</span>
                                                <span class="status-badge {{ $bkStatusClass }}">{{ $bkStatusLabel }}</span>
                                            </div>
                                        </div>
                                        <div class="detail-book-actions">
                                            <a href="{{ route('peminjaman_invoice', ['ids' => $bk->id]) }}" target="_blank" class="btn btn-secondary btn-icon-sm" title="Cetak invoice buku ini">
                                                <i class="fas fa-print"></i>
                                            </a>
                                            @if ($bk->status != 'Kembali')
                                            <a href="/edit_peminjaman/{{ $bk->id }}" class="btn btn-warning btn-icon-sm" title="Perpanjang"><i class="fas fa-edit"></i></a>
                                            <form action="{{ route('update_pengembalian', $bk->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-primary btn-sm-compact" title="Kembalikan buku ini"><i class="fas fa-check"></i></button>
                                            </form>
                                            @endif
                                            <form action="{{ route('delete_peminjaman', $bk->id) }}" method="POST" style="display:inline;"
                                                data-confirm="Hapus data peminjaman buku ini?">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-icon-sm" title="Hapus"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($first->tanggal_pinjam)->format('d M Y') }}
                                <span style="display:block; font-size:11px; color:var(--text-muted);">({{ \Carbon\Carbon::parse($first->tanggal_pinjam)->format('H:i') }} WIB)</span>
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($first->tanggal_pengembalian)->format('d M Y') }}</td>
                            <td class="text-center">{{ $first->telepon }}</td>
                            <td class="text-center">
                                @if ($semuaKembali)
                                <span class="status-badge status-badge-kembali">Kembali</span>
                                @elseif ($sudahKembali > 0)
                                <span class="status-badge status-badge-diperpanjang">{{ $sudahKembali }}/{{ $totalBuku }} Kembali</span>
                                @elseif ($adaDiperpanjang)
                                <span class="status-badge status-badge-diperpanjang">Diperpanjang</span>
                                @else
                                <span class="status-badge status-badge-dipinjam">Dipinjam</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="admin-row-actions">
                                    <a href="{{ route('peminjaman_invoice', ['ids' => $allIds]) }}" target="_blank"
                                        class="btn btn-secondary" title="Cetak invoice ({{ $totalBuku }} buku)">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @if (!$semuaKembali)
                                        @if ($totalBuku > 1)
                                        {{-- 2+ buku dalam 1 transaksi: kembalikan semua sekaligus.
                                             Kalau cuma sebagian yang mau dikembalikan, buka "+X buku lainnya"
                                             di kolom Buku Dipinjam, lalu klik tombol centang per buku di sana. --}}
                                        <form action="{{ route('update_pengembalian_batch', $kode) }}" method="POST" style="display:inline;"
                                            data-confirm="Tandai semua ({{ $totalBuku }}) buku pada transaksi ini sebagai dikembalikan?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary" title="Tandai semua buku pada transaksi ini sebagai dikembalikan">
                                                <i class="fas fa-check"></i> Kembali Semua
                                            </button>
                                        </form>
                                        @else
                                        {{-- Cuma 1 buku dalam transaksi ini: label "Kembali" saja, bukan "Kembali Semua". --}}
                                        <form action="{{ route('update_pengembalian', $first->id) }}" method="POST" style="display:inline;"
                                            data-confirm="Tandai buku ini sebagai dikembalikan?">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary" title="Kembalikan buku ini">
                                                <i class="fas fa-check"></i> Kembali
                                            </button>
                                        </form>
                                        @endif
                                    @endif
                                    @if ($totalBuku == 1)
                                    @if ($first->status != 'Kembali')
                                    <a href="/edit_peminjaman/{{ $first->id }}" class="btn btn-warning" title="Perpanjang"><i class="fas fa-edit"></i></a>
                                    @endif
                                    <form action="{{ route('delete_peminjaman', $first->id) }}" method="POST" style="display:inline;"
                                        data-confirm="Hapus data peminjaman ini?">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" title="Hapus"><i class="fa fa-trash"></i></button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .detail-toggle-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 12px;
        color: var(--gold-dark);
        font-weight: 600;
        margin-top: 4px;
    }

    .detail-chevron {
        display: inline-block;
        transition: transform .15s ease;
        font-size: 10px;
    }

    .detail-chevron.open { transform: rotate(180deg); }

    .peminjaman-detail-panel {
        display: none;
        margin-top: 10px;
        padding: 4px 14px;
        background: var(--paper);
        border-radius: var(--radius-sm);
        border: 1px solid var(--line);
    }

    .peminjaman-detail-panel.open { display: block; }

    .peminjaman-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid var(--line);
    }

    .peminjaman-detail-row:last-child { border-bottom: none; }

    .detail-book-info {
        flex: 1;
        min-width: 0;
    }

    .detail-book-title {
        margin: 0 0 4px 0;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        line-height: 1.4;
    }

    .detail-book-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11.5px;
        color: var(--text-muted);
    }

    .detail-book-actions {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-icon-sm {
        padding: 5px 9px !important;
        font-size: 12px !important;
    }

    .btn-sm-compact {
        padding: 5px 10px !important;
        font-size: 12px !important;
    }
</style>

<script>
    @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
    @endif
</script>

<script>
    @if(Session::has('error'))
        toastr.error("{{ Session::get('error') }}")
    @endif
</script>
@endsection
