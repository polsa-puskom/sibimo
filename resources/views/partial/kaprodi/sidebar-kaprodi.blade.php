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
            <a href="{{ route('kaprodi.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.pengajuan-pkl.index') }}" class="nav-link PengajuanPKL">
                <i class="bi bi-file-earmark-plus"></i>Pengajuan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.pengajuan-ta.index') }}" class="nav-link PengajuanTA">
                <i class="bi bi-file-earmark-plus"></i>Pengajuan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.fullbab-pkl.index') }}" class="nav-link BimbinganFB">
                <i class="bi bi-chat-left-text"></i>Bimbingan Full Bab
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.laporan-pkl.index') }}" class="nav-link LaporanPKL">
                <i class="bi bi-file-text"></i> Laporan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.laporan-ta.index') }}" class="nav-link LaporanTA">
                <i class="bi bi-file-text"></i> Laporan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.monitoring.index', ['tipe' => 'pkl']) }}" class="nav-link MonitoringPKL">
                <i class="bi bi-graph-up"></i>Monitoring PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kaprodi.monitoring.index', ['tipe' => 'ta']) }}" class="nav-link MonitoringTA">
                <i class="bi bi-graph-up"></i>Monitoring TA
            </a>
        </li>

    </ul>
</div>
