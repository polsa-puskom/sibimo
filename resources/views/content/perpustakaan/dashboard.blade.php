@extends('layout.perpus.dashboard-perpus')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Dashboard Perpustakaan</h2>
            <p class="text-muted">Monitoring laporan PKL mahasiswa</p>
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
                    <h3>{{ $jumlahDistribusi }}</h3>
                    <p>Total Distribusi Laporan PKL</p>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
