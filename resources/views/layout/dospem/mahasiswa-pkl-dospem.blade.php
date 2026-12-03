<!DOCTYPE html>
<html lang="id">
@include('partial.dospem.head.head-mahasiswa-pkl-dospem')

<body>
    <!-- Navbar Atas -->
    @include('partial.dospem.navbar-dospem')

    <!-- Tombol Toggle Mobile -->
    <button class="mobile-toggle" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    @include('partial.dospem.sidebar-dospem')

    @yield('content')
</body>

</html>
