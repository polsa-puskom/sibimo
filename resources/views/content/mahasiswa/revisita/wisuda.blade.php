@extends('layout.mahasiswa.revisi-ta-mahasiswa')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Pendaftaran Wisuda</h2>
            <p class="text-muted">Seluruh revisi Tugas Akhir telah disetujui.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="dashboard-card-status fade-in">
            <div class="card-header-custom">
                <i class="bi bi-mortarboard"></i> Dokumen Pendaftaran Wisuda
            </div>
            <div class="card-body">
                <p>Silakan unduh dokumen berikut untuk melengkapi pendaftaran wisuda.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('mahasiswa.download.biodata') }}" class="btn btn-outline-primary">
                        Blanko Biodata Ijazah
                    </a>
                    <a href="{{ route('mahasiswa.download.bebasadmin') }}" class="btn btn-outline-success">
                        Form Bebas Administrasi
                    </a>
                    <a href="{{ route('mahasiswa.download.wisuda') }}" class="btn btn-outline-info">
                        Daftar Kelengkapan Wisuda
                    </a>
                </div>
            </div>
        </div>

        <div class="dashboard-card-status fade-in mt-4">
            <div class="card-header-custom">
                <i class="bi bi-cloud-arrow-up"></i> Unggah Berkas Persyaratan Wisuda
            </div>
            <div class="card-body">
                <p class="text-muted">Format berkas yang diterima: JPG, JPEG, atau PDF. Maksimal 10 MB per berkas.</p>
                <div class="row g-4">
                    @foreach ([
                        'lembar-pengesahan' => ['label' => 'Lembar Pengesahan', 'field' => 'file_lembar_pengesahan'],
                        'lembar-persetujuan' => ['label' => 'Lembar Persetujuan', 'field' => 'file_lembar_persetujuan'],
                    ] as $jenis => $dokumen)
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h5>{{ $dokumen['label'] }}</h5>
                                @if ($revisiTerakhir->{$dokumen['field']})
                                    <a class="btn btn-sm btn-outline-primary mb-3"
                                        href="{{ route('mahasiswa.download.berkas-wisuda', ['jenis' => $jenis]) }}"
                                        target="_blank" rel="noopener">
                                        <i class="bi bi-file-earmark-check me-1"></i> Lihat berkas saat ini
                                    </a>
                                @else
                                    <p class="text-warning mb-3">Berkas belum diunggah.</p>
                                @endif

                                <form action="{{ route('mahasiswa.pendaftaran-wisuda.upload-berkas', ['jenis' => $jenis]) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <label for="berkas_{{ $jenis }}" class="form-label">Pilih berkas</label>
                                    <input type="file" class="form-control" id="berkas_{{ $jenis }}" name="berkas"
                                        accept=".jpg,.jpeg,.pdf,image/jpeg,application/pdf" required>
                                    <button type="submit" class="btn btn-primary mt-3">
                                        <i class="bi bi-upload me-1"></i> Unggah {{ $dokumen['label'] }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
