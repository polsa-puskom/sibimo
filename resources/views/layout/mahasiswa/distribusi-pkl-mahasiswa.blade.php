<!DOCTYPE html>
<html lang="id">
@include('partial.mahasiswa.head.head-distribusi-pkl-mahasiswa')

<body>
    <!-- Navbar Atas -->
    @include('partial.mahasiswa.navbar-mahasiswa')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.mahasiswa.sidebar-mahasiswa')

    @yield('content')
</body>

</html>
