@extends('layout.mahasiswa.dashboard-mahasiswa')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            <div class="dashboard-header">
                <h2>Panduan {{ strtoupper($jenis) }}</h2>
                <p class="text-muted">Panduan resmi untuk penyusunan laporan {{ strtoupper($jenis) }}.</p>
            </div>

            @if ($panduan)
                @if ($isPanduanGabungan)
                    <div class="alert alert-info">
                        Panduan khusus {{ strtoupper($jenis) }} belum diunggah. Dokumen gabungan sebelumnya ditampilkan.
                    </div>
                @endif
                <div class="dashboard-card">
                    <div class="card-header-custom">
                        <i class="bi bi-journal-text"></i> Dokumen Panduan {{ strtoupper($jenis) }}
                    </div>
                    <div class="card-body">
                        <p>
                            <a href="{{ $fileRoute }}" target="_blank" rel="noopener" class="btn btn-primary">
                                <i class="bi bi-download me-1"></i> Buka atau Unduh Panduan
                            </a>
                        </p>
                        <div class="ratio ratio-4x3">
                            <iframe src="{{ $fileRoute }}" title="Panduan {{ strtoupper($jenis) }}"></iframe>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning">
                    Panduan {{ strtoupper($jenis) }} belum diunggah oleh Akademik.
                </div>
            @endif
        </div>
    </div>

    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
