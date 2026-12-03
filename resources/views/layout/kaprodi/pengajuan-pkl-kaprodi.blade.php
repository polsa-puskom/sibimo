<!DOCTYPE html>
<html lang="id">
@include('partial.kaprodi.head.head-pengajuan-pkl-kaprodi')

<body>
    <!-- Navbar Atas -->
    @include('partial.kaprodi.navbar-kaprodi')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.kaprodi.sidebar-kaprodi')

    @yield('content')
</body>

</html>
