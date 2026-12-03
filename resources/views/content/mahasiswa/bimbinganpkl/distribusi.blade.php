@extends('layout.mahasiswa.distribusi-pkl-mahasiswa')
@section('content')
    <!-- Konten Utama -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Distribusi Laporan PKL</h2>
            <p class="text-muted">Unggah distribusi laporan PKL kamu.</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="dashboard-card-status fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-upload"></i> Form Distribusi Laporan PKL
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success mb-3">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="error-message">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($distribusi)
                            <div class="alert alert-success mb-3">
                                Laporan PKL sudah dikirim ke Perpustakaan pada
                                {{ \Carbon\Carbon::parse($distribusi->tanggal_distribusi)->translatedFormat('d F Y') }}.
                            </div>
                        @else
                            <form action="{{ route('mahasiswa.distribusi.kirim') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="file_fullbab" class="form-label">Upload Laporan PKL (PDF)</label>
                                    <input type="file" id="file_fullbab" name="file_fullbab" accept="application/pdf"
                                        class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary-custom">Kirim Distribusi</button>
                            </form>
                        @endif

                        @if ($distribusi)
                            <a href="{{ route('mahasiswa.distribusi.download') }}"
                                class="btn btn-bimbingan mt-3">
                                <i class="bi bi-download"></i> Download Lembar Distribusi
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
