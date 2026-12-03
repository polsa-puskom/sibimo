<!DOCTYPE html>
<html lang="id">
@include('partial.mahasiswa.head.head-pengajuan-ta-mahasiswa')

<body>
    <!-- Navbar untuk toggle sidebar di perangkat kecil -->
    @include('partial.mahasiswa.navbar-mahasiswa')

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar (offcanvas di mobile, tetap terlihat di desktop) -->
    @include('partial.mahasiswa.sidebar-mahasiswa')

    @yield('content')
</body>

</html>
