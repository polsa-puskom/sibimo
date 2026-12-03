<!DOCTYPE html>
<html lang="id">
@include('partial.admin.head.head-data-mahasiswa-admin')

<body>
    <!-- Navbar Atas -->
    @include('partial.admin.navbar-admin')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.admin.sidebar-admin')

    @yield('content')
</body>

</html>
