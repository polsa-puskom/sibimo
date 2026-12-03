@extends('layout.direktur.dashboard-direktur')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Dashboard Direktur</h2>
            <p class="text-muted">Informasi bimbingan mahasiswa aktif</p>
        </div>

        <div class="dashboard-info-cards">
            {{-- Mahasiswa Aktif --}}
            <div class="dashboard-card-status">
                <i class="bi bi-people-fill info-icon"></i>
                <h3>{{ $jumlahMahasiswaAktif }}</h3>
                <p>Mahasiswa Aktif</p>
            </div>

            {{-- Laporan PKL Selesai --}}
            <div class="dashboard-card-status">
                <i class="bi bi-journal-check info-icon"></i>
                <h3>{{ $jumlahLaporanPKL }}</h3>
                <p>Laporan PKL Selesai</p>
            </div>

            {{-- Laporan TA Selesai --}}
            <div class="dashboard-card-status">
                <i class="bi bi-file-earmark-check-fill info-icon"></i>
                <h3>{{ $jumlahLaporanTA }}</h3>
                <p>Laporan TA Selesai</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
