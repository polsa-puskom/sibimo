<!DOCTYPE html>
<html lang="id">
@include('partial.perpus.head.head-distribusi-pkl-perpus')

<body>
    <!-- Navbar Atas -->
    @include('partial.perpus.navbar-perpus')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.perpus.sidebar-perpus')

    @yield('content')
</body>

</html>
