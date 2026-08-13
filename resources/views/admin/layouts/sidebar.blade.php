<!-- Sidebar -->
<ul class="admin-sidebar navbar-nav">

    <li class="nav-item {{ Request::is('data_buku*') || Request::is('edit_buku*') ? 'active' : '' }}">
        <a class="nav-link" href="/data_buku">
            <i class="fas fa-book"></i>
            <span>Daftar Buku</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('create_buku*') ? 'active' : '' }}">
        <a class="nav-link" href="/create_buku">
            <i class="fas fa-plus-circle"></i>
            <span>Entri Buku</span>
        </a>
    </li>

    <li class="nav-item {{ Request::is('data_peminjaman*') || Request::is('edit_peminjaman*') ? 'active' : '' }}">
        <a class="nav-link" href="/data_peminjaman">
            <i class="fas fa-poll-h"></i>
            <span>Peminjaman</span>
        </a>
    </li>
</ul>
<!-- End of Sidebar -->
