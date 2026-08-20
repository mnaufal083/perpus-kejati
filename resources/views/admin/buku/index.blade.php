@extends('admin.layouts.main')
@section('container')
<style>
    .admin-sort-link {
        color: inherit;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        cursor: pointer;
    }
    .admin-sort-link:hover { color: #6f42c1; }
    .admin-sort-link.active { color: #6f42c1; font-weight: 700; }
    .admin-sort-link i { font-size: 12px; opacity: .65; }
    .admin-sort-link.active i { opacity: 1; }
</style>
<!-- Koleksi Buku -->
<div id="content">
    <div class="card mb-4">
        <div class="card-body">
            <h3 class="title">Koleksi <span class="teks-ungu">Buku</span></h3>

            <form action="{{ route('data_buku') }}" method="GET" class="admin-search-row" data-live-search-form>
                <div class="admin-search-input-wrap">
                    <input type="text" name="cari" id="admin-keyword-buku" value="{{ request('cari') }}"
                        class="admin-search-input" autocomplete="off"
                        placeholder="Cari judul, pengarang, no rak, atau penerbit...">
                    <span class="admin-search-spinner" id="admin-search-spinner" hidden></span>
                </div>
                <button type="submit" class="btn btn-primary">Cari</button>
                @if (request('cari'))
                <a href="{{ route('data_buku') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>

            <div id="admin-buku-table-region"
                data-search-url="{{ route('data_buku.search') }}"
                data-page-url="{{ route('data_buku') }}">
                @include('admin.buku.partials.buku-table', [
                    'books' => $books,
                    'keyword' => trim((string) request('cari')),
                ])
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
