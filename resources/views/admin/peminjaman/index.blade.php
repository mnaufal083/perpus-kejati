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
                            <th>Nama Buku / Rak Buku</th>
                            <th class="text-center">Tgl Pinjam</th>
                            <th class="text-center">Tgl Kembali</th>
                            <th class="text-center">No. Telp</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                            <th class="text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $nomor = 1;
                        @endphp
                        @foreach ($peminjaman as $p)
                        <tr>
                            <td class="text-center">{{ $nomor++ }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->judul }}{{ " / " }}{{ $p->rak }}</td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                                <span style="display:block; font-size:11px; color:var(--text-muted);">({{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('H:i') }} WIB)</span>
                            </td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($p->tanggal_pengembalian)->format('d M Y') }}</td>
                            <td class="text-center">{{ $p->telepon }}</td>
                            <td class="text-center">
                                @php
                                    $statusClass = match($p->status) {
                                        'Kembali' => 'status-badge-kembali',
                                        'Diperpanjang' => 'status-badge-diperpanjang',
                                        default => 'status-badge-dipinjam',
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $p->status }}</span>
                            </td>
                            <td class="text-center">
                                <div class="admin-row-actions">
                                    @if ($p->status != 'Kembali')
                                    <a href="/edit_peminjaman/{{ $p->id }}" class="btn btn-warning" title="Perpanjang"><i
                                            class="fas fa-edit"></i></a>
                                    @endif

                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                        data-bs-target="#hapusModal{{ $p->id }}" title="Hapus"> <i class="fa fa-trash"></i>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="hapusModal{{ $p->id }}" tabindex="-1"
                                        aria-labelledby="hapusModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="hapusModalLabel">Konfirmasi</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form method="POST" action="{{ route('delete_peminjaman', $p->id) }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        @if ($p->status != 'Kembali')
                                                        Buku ini belum dikembalikan, hapus tetap akan ditolak sistem.
                                                        Yakin lanjutkan?
                                                        @else
                                                        Apakah Anda yakin ingin menghapus data ini?
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Tidak</button>
                                                        <button type="submit" class="btn btn-primary">Ya</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="admin-row-actions">
                                    <a href="{{ route('peminjaman_invoice', ['ids' => $p->id]) }}" target="_blank"
                                        class="btn btn-secondary" title="Cetak invoice">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    @if ($p->status != 'Kembali')
                                    <form action="{{ route('update_pengembalian',  $p->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-primary">Kembali</button>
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
