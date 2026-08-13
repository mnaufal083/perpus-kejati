<!-- Topbar -->
<div class="admin-topbar">
    <a href="{{ url('/mainpage') }}">
        <img src="{{ URL::to('/images/logo-kejati.png') }}" alt="Logo Perpustakaan Kejati">
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="post" style="margin:0;">
        @csrf
        <button type="submit" class="logout-btn">
            <i class="fas fa-sign-out-alt fa-sm"></i>
            Logout
        </button>
    </form>
</div>
<!-- End of Topbar -->
