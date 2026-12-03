<div class="sidebar" id="mainSidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4><i class="bi bi-menu-button-wide"></i> Menu</h4>
        <button class="btn btn-sm d-md-none" id="closeSidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <ul class="nav flex-column">

        <!-- Menu utama -->
        <li class="nav-item">
            <a href="{{ route('admin.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-mahasiswa.index') }}" class="nav-link mahasiswa">
                <i class="bi bi-folder2-open"></i>Data Mahasiswa
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-dosen.index') }}" class="nav-link dosen">
                <i class="bi bi-universal-access-circle"></i>Data Dosen
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-pegawai.index') }}" class="nav-link pegawai">
                <i class="bi bi-universal-access-circle"></i>Data Pegawai
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-prodi.index') }}" class="nav-link prodi">
                <i class="bi bi-pencil-square"></i>Data Prodi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.data-kaprodi.index') }}" class="nav-link kaprodi">
                <i class="bi bi-calendar-event"></i>Data Kaprodi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.neo-feeder.index') }}" class="nav-link neo-feeder">
                <i class="bi bi-cloud-download"></i>GET NEO Feeder
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.neo-feeder.configuration') }}" class="nav-link neo-feeder-configuration">
                <i class="bi bi-gear"></i>Konfigurasi API
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.perpus-webhook.index') }}" class="nav-link perpus-webhook">
                <i class="bi bi-send"></i>Parameter API Keluar
            </a>
        </li>
    </ul>
</div>
