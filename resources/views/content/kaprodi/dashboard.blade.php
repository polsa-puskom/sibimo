@extends('layout.kaprodi.dashboard-kaprodi')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Dashboard Kaprodi</h2>
            <p class="text-muted">Statistik pengajuan dan mahasiswa aktif berdasarkan periode & akses manual.</p>
        </div>

        <div class="dashboard-card-wrapper">
            <div class="dashboard-card-info">
                <i class="bi bi-people-fill"></i>
                <h3>{{ $jumlahMahasiswaAktif }}</h3>
                <p>Mahasiswa Aktif Bimbingan</p>
            </div>
            <div class="dashboard-card-info">
                <i class="bi bi-journal-check"></i>
                <h3>{{ $jumlahPengajuanPKL }}</h3>
                <p>Pengajuan PKL</p>
            </div>
            <div class="dashboard-card-info">
                <i class="bi bi-file-earmark-text"></i>
                <h3>{{ $jumlahPengajuanTA }}</h3>
                <p>Pengajuan Tugas Akhir</p>
            </div>
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
