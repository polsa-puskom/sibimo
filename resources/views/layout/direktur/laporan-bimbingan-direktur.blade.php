<!DOCTYPE html>
<html lang="id">
@include('partial.direktur.head.head-laporan-bimbingan-direktur')

<body>
    <!-- Navbar Atas -->
    @include('partial.direktur.navbar-direktur')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.direktur.sidebar-direktur')

    @yield('content')
</body>

</html>
