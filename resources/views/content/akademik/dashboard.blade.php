@extends('layout.akademik.dashboard-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Dashboard Akademik</h2>
            <p class="text-muted">Kelola proses bimbingan PKL dan bimbingan TA mahasiswa</p>
        </div>

        <div class="row g-4 px-2">
            <!-- Card Mahasiswa Aktif -->
            <div class="col-md-4">
                <div class="dashboard-card-info">
                    <i class="bi bi-people-fill"></i>
                    <h3>{{ $jumlahMahasiswa }}</h3>
                    <p>Total Mahasiswa</p>
                </div>
            </div>

            <!-- Card Jumlah Dosen -->
            <div class="col-md-4">
                <div class="dashboard-card-info">
                    <i class="bi bi-person-badge"></i>
                    <h3>{{ $jumlahDosen }}</h3>
                    <p>Total Dosen</p>
                </div>
            </div>

            <!-- Card Jadwal Sidang -->
            <div class="col-md-4">
                <div class="dashboard-card-info">
                    <i class="bi bi-calendar-event"></i>
                    <h3>{{ $jumlahSidangDijadwalkan }}</h3>
                    <p>Sidang Dijadwalkan</p>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
