@extends('layout.akademik.kontrol-panel-akademik')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Kontrol Panel Akademik</h2>
            <p class="text-muted">Kelola file informasi akademik dan panduan laporan</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success mx-3">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mx-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="dashboard-info-cards">

            {{-- Upload Informasi Akademik --}}
            <div class="dashboard-card-status w-100">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle-fill"></i> Upload Informasi Akademik
                </div>
                <div class="w-100 mt-3">
                    @if ($informasi)
                        <div class="mb-2">
                            <span class="text-muted">File saat ini:</span>
                            <a href="{{ asset('storage/' . $informasi->file_path) }}" target="_blank"
                                class="ms-1 text-decoration-underline">
                                Lihat Informasi
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('akademik.panelinfo.store', ['type' => 'informasi']) }}" method="POST"
                        enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <input type="hidden" name="type" value="informasi">
                        <div class="mb-3">
                            <label for="file-informasi" class="form-label fw-semibold text-primary">Pilih File JPEG/JPG</label>
                            <input type="file" name="file" id="file-informasi" class="form-control"
                                accept=".jpg,.jpeg,image/jpeg" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom"><i class="bi bi-upload me-1"></i> Upload
                            Informasi</button>
                    </form>
                </div>
            </div>

            {{-- Upload Panduan TA --}}
            <div class="dashboard-card-status w-100">
                <div class="card-header-custom">
                    <i class="bi bi-journal-code"></i> Upload Panduan TA
                </div>
                <div class="w-100 mt-3">
                    @if ($panduanTa)
                        <div class="mb-2">
                            <span class="text-muted">File saat ini:</span>
                            <a href="{{ asset('storage/' . $panduanTa->file_path) }}" target="_blank" rel="noopener"
                                class="ms-1 text-decoration-underline">
                                Lihat Panduan TA
                            </a>
                        </div>
                    @else
                        <p class="text-muted">Belum ada panduan TA yang diunggah.</p>
                    @endif

                    <form action="{{ route('akademik.panelinfo.store', ['type' => 'panduan_ta']) }}" method="POST"
                        enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="file-panduan-ta" class="form-label fw-semibold text-primary">Pilih File PDF (maks. 10 MB)</label>
                            <input type="file" name="file" id="file-panduan-ta" class="form-control"
                                accept="application/pdf" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-upload me-1"></i> Upload Panduan TA
                        </button>
                    </form>
                </div>
            </div>

            {{-- Upload Panduan PKL --}}
            <div class="dashboard-card-status w-100">
                <div class="card-header-custom">
                    <i class="bi bi-journal-code"></i> Upload Panduan PKL
                </div>
                <div class="w-100 mt-3">
                    @if ($panduanPkl)
                        <div class="mb-2">
                            <span class="text-muted">File saat ini:</span>
                            <a href="{{ asset('storage/' . $panduanPkl->file_path) }}" target="_blank" rel="noopener"
                                class="ms-1 text-decoration-underline">
                                Lihat Panduan PKL
                            </a>
                        </div>
                    @else
                        <p class="text-muted">Belum ada panduan PKL yang diunggah.</p>
                    @endif

                    <form action="{{ route('akademik.panelinfo.store', ['type' => 'panduan_pkl']) }}" method="POST"
                        enctype="multipart/form-data" class="mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="file-panduan-pkl" class="form-label fw-semibold text-primary">Pilih File PDF (maks. 10 MB)</label>
                            <input type="file" name="file" id="file-panduan-pkl" class="form-control"
                                accept="application/pdf" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="bi bi-upload me-1"></i> Upload Panduan PKL
                        </button>
                    </form>
                </div>
            </div>

            @if ($panduanGabungan && (!$panduanTa || !$panduanPkl))
                <div class="alert alert-info w-100">
                    Panduan gabungan lama masih tersedia untuk mahasiswa yang belum memiliki panduan TA atau PKL terpisah.
                    <a href="{{ asset('storage/' . $panduanGabungan->file_path) }}" target="_blank" rel="noopener">
                        Lihat panduan gabungan
                    </a>
                </div>
            @endif

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
