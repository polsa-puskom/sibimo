@extends('layout.dospem.dashboard-dospem')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Dashboard Dosen Pembimbing</h2>
            <p class="text-muted">Informasi ringkasan bimbingan dan jadwal sidang</p>
        </div>

        <div class="dashboard-dospem-info">
            <div class="dashboard-card-info">
                <h5><i class="bi bi-person-lines-fill info-icon"></i> Mahasiswa PKL Terkini</h5>
                <div class="info-value">{{ $jumlahPKL }}</div>
            </div>
            <div class="dashboard-card-info">
                <h5><i class="bi bi-journal-text info-icon"></i> Mahasiswa TA Terkini</h5>
                <div class="info-value">{{ $jumlahTA }}</div>
            </div>
            <div class="dashboard-card-info">
                <h5><i class="bi bi-calendar-check info-icon"></i> Sidang Terdekat</h5>
                @if ($jadwalSidang)
                    <div class="text-muted">
                        {{ \Carbon\Carbon::parse($jadwalSidang->tanggal_sidang)->format('d M Y') }}<br>
                        <small>Jam: {{ $jadwalSidang->jam_sidang }}</small>
                    </div>
                @else
                    <div class="text-muted">Belum ada jadwal sidang terdekat.</div>
                @endif
            </div>
        </div>
        {{-- Card: Belum Bimbingan PKL --}}
        <div class="dashboard-card-informasi">
            <div class="card-header-custom">
                <i class="bi bi-clock-history info-icon"></i> Belum Bimbingan PKL
            </div>
            <div class="card-body scrollable-card">
                @forelse($belumBimbinganPKL as $item)
                    <div class="mb-2">
                        <strong>{{ $item->mahasiswa->nama_mahasiswa }}</strong><br>
                        <span class="text-muted">{{ $item->mahasiswa->nim }}</span>
                    </div>
                @empty
                    <p class="text-muted">Semua mahasiswa sudah bimbingan.</p>
                @endforelse
            </div>
        </div>

        {{-- Card: Belum Bimbingan TA --}}
        <div class="dashboard-card-informasi">
            <div class="card-header-custom">
                <i class="bi bi-clock-history info-icon"></i> Belum Bimbingan TA
            </div>
            <div class="card-body scrollable-card">
                @forelse($belumBimbinganTA as $item)
                    <div class="mb-2">
                        <strong>{{ $item->mahasiswa->nama_mahasiswa }}</strong><br>
                        <span class="text-muted">{{ $item->mahasiswa->nim }}</span>
                    </div>
                @empty
                    <p class="text-muted">Semua mahasiswa sudah bimbingan.</p>
                @endforelse
            </div>
        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
