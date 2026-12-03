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
            <a href="{{ route('akademik.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.berkas-mahasiswa.index') }}" class="nav-link DataMHS">
                <i class="bi bi-folder2-open"></i>Data Mahasiswa
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.akses-bimbingan-pkl.index') }}" class="nav-link AksesPKL">
                <i class="bi bi-universal-access-circle"></i>Akses Bimbingan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.akses-bimbingan-ta.index') }}" class="nav-link AksesTA">
                <i class="bi bi-universal-access-circle"></i>Akses Bimbingan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.syarat-ta.index') }}" class="nav-link SyaratTA">
                <i class="bi bi-pencil-square"></i>Persyaratan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.penjadwalan-sidang.index') }}" class="nav-link JadwalUjian">
                <i class="bi bi-calendar-event"></i>Penjadwalan Ujian
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.hasil-ujian.index') }}" class="nav-link HasilUjian">
                <i class="bi bi-123"></i>Hasil Ujian
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.skala-nilai-sidang.index') }}" class="nav-link SkalaNilaiSidang">
                <i class="bi bi-sliders"></i>Pengaturan Rentang Nilai
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.rekap-ujian-sidang.index') }}" class="nav-link RekapUjianSidang">
                <i class="bi bi-clipboard-data"></i>Rekap Ujian Sidang TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.daftar-wisudawan.index') }}" class="nav-link DaftarWisudawan">
                <i class="bi bi-mortarboard"></i>Daftar Wisudawan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.kontrol-bimbingan.index') }}" class="nav-link KontrolBImbingan">
                <i class="bi bi-toggles"></i>Kontrol Bimbingan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.panelinfo.index') }}" class="nav-link KontrolPanel">
                <i class="bi bi-toggles2"></i>Kontrol Panel
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.laporan-pkl.index') }}" class="nav-link LaporanPKL">
                <i class="bi bi-file-text"></i> Laporan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.laporan-ta.index') }}" class="nav-link LaporanTA">
                <i class="bi bi-file-text"></i> Laporan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.monitoring.index', ['tipe' => 'pkl']) }}" class="nav-link MonitoringPKL">
                <i class="bi bi-graph-up"></i>Monitoring PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('akademik.monitoring.index', ['tipe' => 'ta']) }}" class="nav-link MonitoringTA">
                <i class="bi bi-graph-up"></i>Monitoring TA
            </a>
        </li>
    </ul>
</div>
