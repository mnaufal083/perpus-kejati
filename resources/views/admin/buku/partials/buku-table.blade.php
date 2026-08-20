{{--
    Partial tabel Koleksi Buku (admin). Dipakai baik saat render halaman penuh
    (BukuController::indexBuku) maupun saat dirender dari endpoint AJAX live search
    (BukuController::searchAdminBuku), supaya kode tabel tidak dobel.

    Variabel yang dibutuhkan:
    - $books   : hasil paginate() dari Buku (sudah dicari & diurutkan)
    - $keyword : kata kunci pencarian aktif ('cari'), dipakai untuk menyorot hasil yang cocok
--}}
@php
    $sortLink = function ($column) {
        $params = request()->except('page');
        $currentSort = $params['sort'] ?? 'id';
        $currentDirection = $params['direction'] ?? 'desc';
        $nextDirection = ($currentSort === $column && $currentDirection === 'asc') ? 'desc' : 'asc';
        $params['sort'] = $column;
        $params['direction'] = $nextDirection;

        return [
            'url' => route('data_buku', $params),
            'active' => $currentSort === $column,
            'direction' => $currentDirection,
        ];
    };
@endphp

<div class="admin-table-toolbar">
    <form action="{{ route('data_buku') }}" method="GET" class="d-flex align-items-center" style="gap: 6px;" data-live-pagesize-form>
        @foreach (request()->except(['pagination', 'page']) as $key => $value)
            @if (is_array($value))
                @foreach ($value as $v)
                    <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                @endforeach
            @else
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <label for="pagination" style="margin:0; font-size:13.5px; color:var(--text-muted);">Tampilkan</label>
        <select name="pagination" id="pagination" class="admin-page-size-select"
            onchange="this.form.requestSubmit ? this.form.requestSubmit() : this.form.submit()">
            <option value="25" {{ $books->perPage() == 25 ? 'selected' : '' }}>25</option>
            <option value="50" {{ $books->perPage() == 50 ? 'selected' : '' }}>50</option>
            <option value="100" {{ $books->perPage() == 100 ? 'selected' : '' }}>100</option>
        </select>
        <span style="font-size:13.5px; color:var(--text-muted);">data &middot; Total {{ $books->total() }} buku</span>
    </form>
</div>

<div class="table-responsive admin-table-wrap">
    <table class="table table-striped" style="width:100%" cellspacing="0">
        <thead>
            <tr>
                <th class="text-center">No</th>
                @foreach ([
                    'judul_buku' => 'Judul',
                    'no_rak' => 'No Rak',
                    'no_klasifikasi' => 'No Klasifikasi',
                    'nama_pengarang' => 'Pengarang',
                    'penerbit' => 'Penerbit',
                    'tahun_terbit' => 'Tahun',
                    'jumlah' => 'Jumlah',
                    'jenis_buku' => 'Jenis Buku',
                ] as $column => $label)
                @php $s = $sortLink($column); @endphp
                <th class="{{ in_array($column, ['no_rak', 'no_klasifikasi', 'tahun_terbit', 'jumlah', 'jenis_buku']) ? 'text-center' : '' }}">
                    <a href="{{ $s['url'] }}" class="admin-sort-link {{ $s['active'] ? 'active' : '' }}">
                        {{ $label }}
                        <i class="fas {{ $s['active'] ? ($s['direction'] === 'asc' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort' }}"></i>
                    </a>
                </th>
                @endforeach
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
                <td>{!! \App\Models\Buku::highlight($book->judul_buku, $keyword) !!}</td>
                <td class="text-center">{!! \App\Models\Buku::highlight($book->no_rak, $keyword) !!}</td>
                <td class="text-center">{{ $book->no_klasifikasi }}</td>
                <td>{!! \App\Models\Buku::highlight($book->nama_pengarang, $keyword) !!}</td>
                <td>{!! \App\Models\Buku::highlight($book->penerbit, $keyword) !!}</td>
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
