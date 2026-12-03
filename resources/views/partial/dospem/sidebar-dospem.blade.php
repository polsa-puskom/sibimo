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
            <a href="{{ route('dospem.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.mahasiswa-bimbingan.index') }}" class="nav-link MahasiswaPKL">
                <i class="bi bi-mortarboard"></i>Data Mahasiswa PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.surat-tugas.index') }}" class="nav-link SuratTugas">
                <i class="bi bi-file-earmark-text"></i>Surat Tugas
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.bimbingan-pkl.index') }}" class="nav-link BimbinganPKL">
                <i class="bi bi-chat-left-text"></i>Bimbingan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.mahasiswa-bimbingan-ta.index') }}" class="nav-link MahasiswaTA">
                <i class="bi bi-mortarboard"></i>Data Mahasiswa TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.bimbingan-ta.index') }}" class="nav-link BimbinganTA">
                <i class="bi bi-chat-left-text"></i>Bimbingan TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dospem.ujian-ta.jadwal') }}" class="nav-link JadwalUjian">
                <i class="bi bi-calendar-check"></i>Jadwal Ujian TA
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dosen.revisi-ta.index') }}" class="nav-link RevisiTA">
                <i class="bi bi-pencil"></i>Revisi TA Mahasiswa
            </a>
        </li>
    </ul>
</div>
