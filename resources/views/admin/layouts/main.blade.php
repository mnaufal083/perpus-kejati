<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - Perpustakaan Kejati Jawa Tengah</title>

    <!-- Custom fonts for this template-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/dataTables.bootstrap5.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"
        integrity="sha512-bLT0Qm9VnAYZDflyKcBaQ2gg0hSYNQrJ8RilYldYQ1FxQYoCLtUjuuRuZo+fjqhx/qtq/1itJ0C2ejDxltZVFg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/css/toastr.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.0.1/js/toastr.js"></script>
    <script>
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    </script>

    <style>
        :root {
            --ink: #14213D;
            --ink-soft: #1E2E52;
            --gold: #B8873B;
            --paper: #FAF7F2;
            --surface: #FFFFFF;
            --line: #E7E2D8;
            --text: #232323;
            --text-muted: #6B7280;
            --radius: 14px;
            --radius-sm: 9px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--paper);
            color: var(--text);
            margin: 0;
        }

        h1, h2, h3, h4, h5, .title { font-family: 'Poppins', sans-serif; }

        a { text-decoration: none; }

        /* ===== Topbar ===== */
        .admin-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            height: 68px;
            background-color: var(--ink);
        }

        .admin-topbar img { height: 54px; width: auto; }

        .admin-topbar .logout-btn {
            background: none;
            border: 1.5px solid rgba(255,255,255,0.5);
            color: #EDEFF4;
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color .15s ease;
        }

        .admin-topbar .logout-btn:hover { background-color: rgba(255,255,255,0.1); }

        /* ===== Sidebar ===== */
        #content-wrapper { display: flex; min-height: calc(100vh - 68px); }

        .admin-sidebar {
            width: 220px;
            flex-shrink: 0;
            background-color: var(--surface);
            border-right: 1px solid var(--line);
            padding: 22px 14px;
            list-style: none;
            margin: 0;
        }

        .admin-sidebar .nav-item { margin-bottom: 6px; }

        .admin-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 16px;
            border-radius: 999px;
            color: var(--text) !important;
            font-size: 14.5px;
            font-weight: 500;
            transition: background-color .15s ease;
        }

        .admin-sidebar .nav-link:hover { background-color: var(--paper); }

        .admin-sidebar .nav-item.active .nav-link {
            background-color: var(--ink);
            color: #fff !important;
            font-weight: 600;
        }

        #content { width: 100%; padding: 30px; }

        /* ===== Global content styling (applies to all admin pages) ===== */
        h3.title {
            font-weight: 700;
            font-size: 22px;
            text-align: left;
            padding-top: 0;
            margin: 0 0 22px 0;
            color: var(--ink);
        }

        .teks-ungu { color: var(--gold) !important; }

        .card {
            border: none !important;
            border-radius: var(--radius) !important;
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.18);
        }

        .card-body { background-color: var(--surface) !important; padding: 26px !important; }

        .table { font-size: 14px; }

        .table thead th {
            background-color: #FBFAF7;
            color: var(--text-muted);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            font-weight: 700;
            border-bottom: 1.5px solid var(--line) !important;
        }

        .table td { vertical-align: middle; border-color: var(--line) !important; }

        .table-striped > tbody > tr:nth-of-type(odd) > * { background-color: #FBF7EE; }

        .btn { border-radius: 999px; font-size: 13.5px; font-weight: 600; }

        .btn-primary { background-color: var(--gold); border-color: var(--gold); }
        .btn-primary:hover { background-color: #96692A; border-color: #96692A; }

        .btn-warning { background-color: #EFE3CB; border-color: #EFE3CB; color: var(--ink); }
        .btn-warning:hover { background-color: #E5D3AC; border-color: #E5D3AC; color: var(--ink); }

        .btn-danger { background-color: #F4E4E1; border-color: #F4E4E1; color: #A3372B; }
        .btn-danger:hover { background-color: #EAD0CB; border-color: #EAD0CB; color: #A3372B; }

        .btn-secondary { background-color: var(--paper); border-color: var(--line); color: var(--text); }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-badge-dipinjam { background: #FBEEDB; color: #96692A; }
        .status-badge-kembali { background: #E4F3E8; color: #1F6D2C; }
        .status-badge-diperpanjang { background: #E4ECFB; color: #2C4E9E; }

        /* ===== Admin search & pagination (server-side, buku listing) ===== */
        .admin-search-row {
            display: flex;
            gap: 10px;
            margin: 18px 0 14px 0;
        }

        .admin-search-input {
            flex: 1;
            max-width: 420px;
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 8px 14px;
            font-size: 13.5px;
            width: 100%;
        }

        .admin-search-input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .admin-search-input-wrap {
            position: relative;
            flex: 1;
            max-width: 420px;
        }

        .admin-search-spinner {
            position: absolute;
            right: 12px;
            top: 50%;
            width: 15px;
            height: 15px;
            margin-top: -7.5px;
            border: 2px solid var(--line);
            border-top-color: var(--gold);
            border-radius: 50%;
            animation: admin-search-spin .7s linear infinite;
        }

        @keyframes admin-search-spin {
            to { transform: rotate(360deg); }
        }

        mark.search-highlight {
            background: rgba(184, 135, 59, .28);
            color: inherit;
            padding: 0 2px;
            border-radius: 3px;
            font-weight: 700;
        }

        .admin-table-toolbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 12px;
        }

        .admin-page-size-select {
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 4px 10px;
            font-size: 13.5px;
        }

        .admin-pagination-wrap {
            display: flex;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .admin-pagination-wrap .pagination {
            margin: 0;
        }

        .admin-pagination-wrap .page-link {
            border: 1.5px solid var(--line) !important;
            border-radius: 999px !important;
            margin-left: 6px;
            padding: 6px 14px !important;
            font-size: 13px !important;
            color: var(--text) !important;
            background: #fff !important;
            box-shadow: none !important;
        }

        .admin-pagination-wrap .page-item.disabled .page-link {
            color: #C7C2B6 !important;
            border-color: var(--line) !important;
            background: var(--paper) !important;
        }

        .admin-pagination-wrap .page-item:not(.disabled):not(.active) .page-link:hover {
            background: var(--paper) !important;
            border-color: var(--gold) !important;
            color: var(--ink) !important;
        }

        .admin-pagination-wrap .page-item.active .page-link {
            background: var(--gold) !important;
            border-color: var(--gold) !important;
            color: #fff !important;
        }

        .admin-row-actions {
            display: flex;
            gap: 6px;
            justify-content: center;
            align-items: center;
            flex-wrap: nowrap;
        }

        .admin-row-actions .btn { padding: 7px 12px; white-space: nowrap; }

        .table td.text-center, .table th.text-center { text-align: center; }

        /* Entry form (create_buku) */
        .create-main {
            background-color: transparent;
            text-align: left;
            padding-bottom: 30px;
            font-size: 14.5px;
        }

        .create-main h3.title { text-align: left; }

        form.entri {
            background-color: var(--surface);
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 1px 0 var(--line), 0 8px 24px -16px rgba(20,33,61,.18);
            margin: 0 auto 30px auto;
            padding: 30px 36px 34px 36px;
            max-width: 760px;
        }

        form.entri h5.title {
            text-align: left;
            margin: 0 0 4px 0;
            padding-left: 0;
            font-size: 17px;
            color: var(--ink);
        }

        .entri-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px 22px;
        }

        .entri-field { display: flex; flex-direction: column; }
        .entri-field-full { grid-column: 1 / -1; }

        .entri-field .form-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        input.entri, select.entri {
            width: 100%;
            font-size: 14px;
            border: 1.5px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            background: var(--paper);
        }

        input.entri:focus, select.entri:focus {
            outline: none;
            border-color: var(--gold);
            background: #fff;
        }

        .entri-submit-row {
            display: flex;
            justify-content: flex-end;
            margin-top: 26px;
        }

        button.submit-entri, button.submit-entri:hover {
            width: auto;
            background-color: var(--gold);
            color: white;
            font-size: 14px;
            padding: 11px 30px;
            border-radius: 999px;
            border: none;
        }

        /* DataTables length/filter controls */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 16px;
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1.5px solid var(--line) !important;
            border-radius: var(--radius-sm) !important;
            padding: 5px 28px 5px 10px !important;
            margin: 0 6px;
            background-color: #fff !important;
            font-size: 13.5px;
            -webkit-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='%236B7280' d='M4 6l4 4 4-4'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 14px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1.5px solid var(--line) !important;
            border-radius: var(--radius-sm) !important;
            padding: 6px 12px !important;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_info {
            font-size: 13px;
            color: var(--text-muted);
            padding-top: 16px !important;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: 10px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: none !important;
            padding: 0 !important;
            margin-left: 6px !important;
        }

        .dataTables_wrapper .dataTables_paginate .page-link {
            border: 1.5px solid var(--line) !important;
            border-radius: 999px !important;
            padding: 6px 14px !important;
            font-size: 13px !important;
            color: var(--text) !important;
            background: #fff !important;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_paginate .page-item.disabled .page-link {
            color: #C7C2B6 !important;
            border-color: var(--line) !important;
            background: var(--paper) !important;
        }

        .dataTables_wrapper .dataTables_paginate .page-item:not(.disabled):not(.active) .page-link:hover {
            background: var(--paper) !important;
            border-color: var(--gold) !important;
            color: var(--ink) !important;
        }

        .dataTables_wrapper .dataTables_paginate .page-item.active .page-link {
            background: var(--gold) !important;
            border-color: var(--gold) !important;
            color: #fff !important;
        }
    </style>
</head>

<body id="page-top">
    <div>
        @include('admin.layouts.navbar')

        <div id="content-wrapper" class="d-flex flex-row">
            @include('admin.layouts.sidebar')
            @yield('container')
        </div>
    </div>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Mau Keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Keluar" jika ingin keluar.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Ntar dulu</button>
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{--
        Modal konfirmasi generik, dipakai untuk MENGGANTI popup bawaan browser (window.confirm)
        yang tampilannya polos & terkesan "template", supaya konsisten dengan tampilan modal
        konfirmasi hapus yang sudah ada di halaman Koleksi Buku.

        Cara pakai di form manapun di halaman admin: cukup tambahkan atribut
        `data-confirm="Pertanyaan konfirmasinya?"` pada <form>, TANPA `onsubmit="return confirm(...)"`
        lagi. Script di bawah otomatis menangkap submit form itu, menampilkan modal ini,
        dan baru submit form yang sebenarnya kalau tombol "Ya" diklik.
    --}}
    <div class="modal fade" id="genericConfirmModal" tabindex="-1" aria-labelledby="genericConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="genericConfirmModalLabel">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="genericConfirmModalBody">Apakah Anda yakin?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="genericConfirmModalOk">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <!-- Page level plugins -->
    <script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.1/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#table').DataTable({
                deferRender: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    paginate: { previous: "Sebelumnya", next: "Selanjutnya" },
                    zeroRecords: "Tidak ada data ditemukan"
                }
            });
        });
    </script>

    {{--
        Handler global untuk modal konfirmasi generik di atas (menggantikan window.confirm bawaan browser).
        Dipasang di layout bersama supaya berlaku untuk SEMUA form ber-atribut data-confirm
        di halaman admin manapun, bukan cuma satu halaman.
    --}}
    <script>
    (function () {
        const modalEl = document.getElementById('genericConfirmModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        const modal = new bootstrap.Modal(modalEl);
        const bodyEl = document.getElementById('genericConfirmModalBody');
        const okBtn = document.getElementById('genericConfirmModalOk');
        let pendingForm = null;

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const message = form.dataset.confirm;
            if (!message) return;

            if (form.dataset.confirmed === '1') {
                // Sudah dikonfirmasi lewat modal (submit ke-2, dipicu tombol "Ya"), biarkan jalan normal.
                delete form.dataset.confirmed;
                return;
            }

            e.preventDefault();
            pendingForm = form;
            bodyEl.textContent = message;
            modal.show();
        });

        okBtn.addEventListener('click', function () {
            modal.hide();
            if (pendingForm) {
                pendingForm.dataset.confirmed = '1';
                if (pendingForm.requestSubmit) {
                    pendingForm.requestSubmit();
                } else {
                    pendingForm.submit();
                }
                pendingForm = null;
            }
        });
    })();
    </script>

    {{--
        Live search (AJAX + debounce) untuk dashboard admin - Koleksi Buku.
        Sama seperti sisi user (lihat resources/views/user/navtop.blade.php):
        mengetik kata kunci, klik header kolom (urutkan), klik nomor halaman/tombol
        pagination Bootstrap, dan ganti jumlah data per halaman semuanya lewat fetch(),
        tanpa reload seluruh halaman. Script ini otomatis nonaktif sendiri kalau elemen
        #admin-buku-table-region tidak ada di halaman (aman dipasang di layout bersama).
    --}}
    <script>
    (function () {
        const region = document.getElementById('admin-buku-table-region');
        if (!region) return;

        const searchUrl = region.dataset.searchUrl;
        const pageUrl = region.dataset.pageUrl;
        const keywordInput = document.getElementById('admin-keyword-buku');
        const spinner = document.getElementById('admin-search-spinner');
        const searchForm = document.querySelector('[data-live-search-form]');

        let debounceTimer = null;
        let activeFetchController = null;

        function showSpinner(show) {
            if (spinner) spinner.hidden = !show;
        }

        function currentParams() {
            return new URLSearchParams(location.search);
        }

        function paramsFromKeyword() {
            const params = currentParams();
            const cari = keywordInput ? keywordInput.value.trim() : '';
            if (cari) {
                params.set('cari', cari);
            } else {
                params.delete('cari');
            }
            return params;
        }

        function bindTableLinks() {
            // Intercept link urutkan (header tabel) & link pagination Bootstrap saja,
            // bukan tombol "Edit"/"Hapus" di kolom Aksi.
            const interceptable = region.querySelectorAll('.admin-table-wrap a[href], .admin-pagination-wrap a[href]');
            interceptable.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = new URL(link.getAttribute('href'), location.origin);
                    // resetPage=false: href pagination/sort ini sudah membawa nomor halaman yang benar
                    runSearch(url.searchParams, false);
                });
            });

            const pageSizeForm = region.querySelector('[data-live-pagesize-form]');
            if (pageSizeForm) {
                pageSizeForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const params = new URLSearchParams(new FormData(pageSizeForm));
                    runSearch(params);
                });
            }
        }

        function runSearch(params, resetPage) {
            params = new URLSearchParams(params);
            if (resetPage !== false) {
                params.delete('page');
            }

            if (activeFetchController) {
                activeFetchController.abort();
            }
            activeFetchController = new AbortController();

            showSpinner(true);

            fetch(searchUrl + '?' + params.toString(), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                signal: activeFetchController.signal,
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    region.innerHTML = data.table;
                    const qs = params.toString();
                    history.pushState(null, '', pageUrl + (qs ? '?' + qs : ''));
                    bindTableLinks();
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') return;
                    const qs = params.toString();
                    location.href = pageUrl + (qs ? '?' + qs : '');
                })
                .finally(function () {
                    showSpinner(false);
                });
        }

        if (keywordInput) {
            keywordInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    runSearch(paramsFromKeyword());
                }, 400);
            });
        }

        if (searchForm) {
            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                runSearch(paramsFromKeyword());
            });
        }

        bindTableLinks();
    })();
    </script>
</body>

</html>
