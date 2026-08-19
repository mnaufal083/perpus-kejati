@extends('admin.layouts.main')
@section('container')
<!-- Koleksi Buku -->
<div id="content">
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="title">Koleksi <span class="teks-ungu">Buku</span></h3>

            <form action="{{ route('data_buku') }}" method="GET" class="admin-search-row">
                <input type="text" name="cari" value="{{ request('cari') }}" class="admin-search-input"
                    placeholder="Cari judul, pengarang, no rak, atau penerbit...">
                <button type="submit" class="btn btn-primary">Cari</button>
                @if (request('cari'))
                <a href="{{ route('data_buku') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>

            <div class="admin-table-toolbar">
                <form action="{{ route('data_buku') }}" method="GET" class="d-flex align-items-center" style="gap: 6px;">
                    @if (request('cari'))
                    <input type="hidden" name="cari" value="{{ request('cari') }}">
                    @endif
                    <label for="pagination" style="margin:0; font-size:13.5px; color:var(--text-muted);">Tampilkan</label>
                    <select name="pagination" id="pagination" class="admin-page-size-select" onchange="this.form.submit()">
                        <option value="25" {{ $books->perPage() == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ $books->perPage() == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ $books->perPage() == 100 ? 'selected' : '' }}>100</option>
                    </select>
                    <span style="font-size:13.5px; color:var(--text-muted);">data &middot; Total {{ $books->total() }} buku</span>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-striped" style="width:100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Judul</th>
                            <th class="text-center">No Rak</th>
                            <th class="text-center">No Klasifikasi</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th class="text-center">Tahun</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center">Jenis Buku</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $nomor = $books->currentPage() * $books->perPage() - $books->perPage() + 1;
                        @endphp
                        @forelse ($books as $book)
                        <tr>
                            <td class="text-center">{{ $nomor++ }}</td>
                            <td>{{ $book->judul_buku }}</td>
                            <td class="text-center">{{ $book->no_rak }}</td>
                            <td class="text-center">{{ $book->no_klasifikasi }}</td>
                            <td>{{ $book->nama_pengarang }}</td>
                            <td>{{ $book->penerbit }}</td>
                            <td class="text-center">{{ $book->tahun_terbit }}</td>
                            <td class="text-center">{{ $book->jumlah }}</td>
                            <td class="text-center">{{ $book->jenis_buku }}</td>
                            <td class="text-center">
                                <div class="admin-row-actions">
                                <a href="/edit_buku/{{ $book->id }}" class="btn btn-warning"><i
                                        class="fas fa-edit"></i></a>

                                <!-- Button trigger modal -->
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#hapusModal{{ $book->id }}"> <i class="fa fa-trash"></i>
                                </button>
                                </div>

                                <!-- Modal -->
                                <div class="modal fade" id="hapusModal{{ $book->id }}" tabindex="-1"
                                    aria-labelledby="hapusModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="hapusModalLabel">Konfirmasi</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="{{ route('delete_buku', $book->id) }}">
                                                @csrf
                                                <div class="modal-body">
                                                    Apakah Anda yakin ingin menghapus data ini?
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

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center" style="padding: 26px; color: var(--text-muted);">
                                Tidak ada buku yang cocok dengan pencarian.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-pagination-wrap">
                {{ $books->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<script>
    @if(Session::has('success'))
        toastr.success("{{ Session::get('success') }}")
    @endif
</script>
@endsection
