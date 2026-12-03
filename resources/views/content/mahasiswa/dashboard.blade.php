@extends('layout.mahasiswa.dashboard-mahasiswa')
@section('content')

    <!-- Konten Utama -->
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            @php
                $sidang = $mahasiswa->sidang;
                $penilaianKetua = $sidang
                    ? $sidang->PenilaianSidang()->whereHas('dosen', fn($q) => $q->where('peran', 'ketua'))->first()
                    : null;
            @endphp
            <div class="dashboard-header">
                <h2>Dashboard Mahasiswa</h2>
                <p class="text-muted">Selamat datang, {{ $name }}! Kelola aktivitas PKL dan TA Anda dari sini.</p>
            </div>

            <div class="dashboard-card mb-4">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle"></i>Informasi Akademik
                </div>
                <div class="card-body text-center">
                    @if ($informasi)
                        <a href="{{ asset('storage/' . $informasi->file_path) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $informasi->file_path) }}" alt="Informasi Akademik"
                                class="img-fluid rounded" style="max-height: 480px; object-fit: contain;">
                        </a>
                    @else
                        <p class="text-muted mb-0">Belum ada informasi akademik yang diunggah.</p>
                    @endif
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <a href="{{ route('mahasiswa.panduan-pkl.index') }}" class="text-decoration-none">
                        <div class="dashboard-card h-100">
                            <div class="card-header-custom">
                                <i class="bi bi-journal-text"></i>Panduan PKL
                            </div>
                            <div class="card-body text-muted">
                                Buka panduan penyusunan laporan Praktik Kerja Lapangan.
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6">
                    <a href="{{ route('mahasiswa.panduan-ta.index') }}" class="text-decoration-none">
                        <div class="dashboard-card h-100">
                            <div class="card-header-custom">
                                <i class="bi bi-journal-text"></i>Panduan TA
                            </div>
                            <div class="card-body text-muted">
                                Buka panduan penyusunan laporan Tugas Akhir.
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Struktur baru dengan dua kolom utama -->
            <div class="row">
                <!-- Kolom kiri (lebar 8) -->
                <div class="col-lg-12">
                    <!-- Row untuk status PKL dan TA -->
                    <div class="row status-row">
                        <!-- Status PKL -->
                        <div class="col-xl-6 col-md-6 mb-3">
                            @php
                                $status = $bimbinganPKL->status ?? null;
                                $tanggal = $bimbinganPKL->tanggal_bimbingan ?? null;

                                $badgeClass = match ($status) {
                                    'acc' => 'bg-success bg-opacity-10 text-success',
                                    'revisi' => 'bg-danger bg-opacity-10 text-danger',
                                    'pending' => 'bg-warning bg-opacity-10 text-warning',
                                    default => 'bg-secondary bg-opacity-10 text-secondary',
                                };

                                $statusText = match ($status) {
                                    'acc' => 'Disetujui',
                                    'revisi' => 'Ditolak',
                                    'pending' => 'Pending',
                                    default => 'Belum ada',
                                };
                            @endphp
                            <div class="dashboard-card fade-in status-pkl">
                                <div class="card-header-custom">
                                    <i class="bi bi-journal-check"></i>Status PKL
                                </div>
                                <div class="card-body">
                                    <span class="status-badge {{ $badgeClass }}">
                                        <i class="bi bi-check-circle me-1"></i>{{ $statusText }}
                                    </span>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Progress Bimbingan</small>
                                            <small>{{ $progressPKL }}%</small>
                                        </div>
                                        <div class="progress progress-custom">
                                            <div class="progress-bar" style="width: {{ $progressPKL }}%"></div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold small">Bimbingan Terakhir:</span>
                                            <span
                                                class="text-muted small">{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status TA -->
                        <div class="col-xl-6 col-md-6 mb-3">
                            @php
                                $status = $bimbinganTA->status ?? null;
                                $tanggal = $bimbinganTA->tanggal_bimbingan ?? null;

                                $badgeClass = match ($status) {
                                    'acc' => 'bg-success bg-opacity-10 text-success',
                                    'revisi' => 'bg-danger bg-opacity-10 text-danger',
                                    'pending' => 'bg-warning bg-opacity-10 text-warning',
                                    default => 'bg-secondary bg-opacity-10 text-secondary',
                                };

                                $statusText = match ($status) {
                                    'acc' => 'Disetujui',
                                    'revisi' => 'Ditolak',
                                    'pending' => 'Pending',
                                    default => 'Belum ada',
                                };
                            @endphp
                            <div class="dashboard-card fade-in status-ta">
                                <div class="card-header-custom">
                                    <i class="bi bi-file-text"></i>Status TA
                                </div>
                                <div class="card-body">
                                    <span class="status-badge {{ $badgeClass }}">
                                        <i class="bi bi-check-circle me-1"></i>{{ $statusText }}
                                    </span>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">Progress Bimbingan</small>
                                            <small>{{ $progressTA }}%</small>
                                        </div>
                                        <div class="progress progress-custom">
                                            <div class="progress-bar" style="width: {{ $progressTA }}%"></div>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold small">Bimbingan Terakhir:</span>
                                            <span
                                                class="text-muted small">{{ $tanggal ? \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Informasi Sidang -->
                    <div class="row sidang-row">
                        <div class="col-12 sidang-container"> <!-- Tambah class sidang-container -->
                            <div class="dashboard-card fade-in sidang-card">
                                <div class="card-header-custom">
                                    <i class="bi bi-calendar-check"></i>Informasi Sidang
                                </div>
                                <div class="card-body">
                                    @if ($sidang)
                                        @if ($sidang->status !== 'selesai')
                                            <div class="alert alert-custom mb-4">
                                                <h5 class="fw-bold text-primary mb-3">Jadwal Sidang Telah Ditetapkan
                                                </h5>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <div class="fw-semibold text-primary">Hari/Tanggal:</div>
                                                        <div>{{ $sidang->formatted_tanggal }}</div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="fw-semibold text-primary">Jam:</div>
                                                        <div>{{ $sidang->formatted_jam }} WIB</div>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="fw-semibold text-primary">Ruang:</div>
                                                        <div>{{ $sidang->ruang->nama_ruang }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            @if ($penilaianKetua && $penilaianKetua->keterangan === 'lulus')
                                                @if ($penilaianKetua->revisi)
                                                    <div class="alert alert-warning">
                                                        <h5 class="fw-bold"><i class="bi bi-pencil me-2"></i>Lulus
                                                            dengan Revisi</h5>
                                                        <p>Selamat! Anda lulus dengan revisi. Silakan lengkapi revisi TA
                                                            sesuai catatan penguji.</p>
                                                        <a href="{{ route('mahasiswa.revisi-ta.index') }}"
                                                            class="btn btn-warning mt-2">
                                                            <i class="bi bi-pencil-square me-1"></i>Menuju Halaman
                                                            Revisi
                                                        </a>
                                                    </div>
                                                @else
                                                    <div class="alert alert-custom">
                                                        <h5 class="fw-bold text-primary mb-3">Lulus Tanpa Revisi</h5>
                                                        <p class="mb-4">Selamat! Anda telah menyelesaikan sidang TA
                                                            tanpa revisi.</p>
                                                        <div class="mt-3">
                                                            <h6 class="fw-semibold text-primary">Dokumen Kelulusan:
                                                            </h6>
                                                            <div class="d-grid gap-2 mt-3">
                                                                <a href="{{ route('mahasiswa.download.biodata') }}"
                                                                    class="btn btn-outline-custom text-start">
                                                                    <i class="bi bi-download me-2"></i>Blanko Biodata
                                                                    Ijazah
                                                                </a>
                                                                <a href="{{ route('mahasiswa.download.wisuda') }}"
                                                                    class="btn btn-outline-custom text-start">
                                                                    <i class="bi bi-download me-2"></i>Daftar
                                                                    Kelengkapan Wisuda
                                                                </a>
                                                                <a href="{{ route('mahasiswa.download.bebasadmin') }}"
                                                                    class="btn btn-outline-custom text-start">
                                                                    <i class="bi bi-download me-2"></i>Form Bebas
                                                                    Administrasi
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif
                                        @endif
                                    @elseif ($bimbinganSelesai)
                                        <div class="alert alert-warning">
                                            <h5 class="fw-bold"><i
                                                    class="bi bi-exclamation-triangle me-2"></i>Menunggu Jadwal Sidang
                                            </h5>
                                            <p>Anda telah menyelesaikan bimbingan, namun jadwal sidang belum ditentukan
                                                oleh akademik.</p>
                                            <p class="mb-0">Silakan hubungi bagian akademik untuk informasi lebih
                                                lanjut.</p>
                                        </div>
                                    @else
                                        <div class="alert alert-info">
                                            <h5 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Persiapan Sidang
                                            </h5>
                                            <p>Anda masih dalam proses bimbingan. Silakan lanjutkan bimbingan dengan dosen
                                                pembimbing.</p>
                                            <p class="mb-0">Jadwal sidang akan tersedia setelah proses bimbingan selesai.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>

@endsection
