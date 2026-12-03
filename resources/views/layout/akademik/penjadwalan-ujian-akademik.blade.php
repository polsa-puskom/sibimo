<!DOCTYPE html>
<html lang="id">
@include('partial.akademik.head.head-penjadwalan-ujian-akademik')

<body>
    <!-- Navbar Atas -->
    @include('partial.akademik.navbar-akademik')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.akademik.sidebar-akademik')

    @yield('content')
</body>

</html>
