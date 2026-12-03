@extends('layout.mahasiswa.syarat-ta-mahasiswa')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Upload Persyaratan Tugas Akhir</h2>
            <p class="text-muted">Unggah semua dokumen persyaratan yang diperlukan sebelum pengajuan TA.</p>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="dashboard-card-syarat fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-clipboard-check"></i> Form Unggah Persyaratan
                    </div>

                    <div id="fileFormatAlert" class="alert alert-danger d-none animate__animated" role="alert">
                        File harus berformat <strong>PDF</strong>, <strong>JPG</strong>, atau <strong>JPEG</strong>.
                    </div>

                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success mb-3">{{ session('success') }}</div>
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

                        <form action="{{ route('mahasiswa.syarat-ta.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">KRS (PDF/JPG/JPEG)</label>
                                <input type="file" name="krs" accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                    class="form-control" required {{ $data ? 'disabled' : '' }}>
                                @if ($data)
                                    <button type="button" class="btn btn-outline-custom btn-sm mt-2" data-bs-toggle="modal"
                                        data-bs-target="#modalKRS">
                                        Lihat File KRS
                                    </button>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Form Distribusi (PDF/JPG/JPEG)</label>
                                <input type="file" name="form_distribusi" accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                    class="form-control" required
                                    {{ $data ? 'disabled' : '' }}>
                                @if ($data)
                                    <button type="button" class="btn btn-outline-custom btn-sm mt-2" data-bs-toggle="modal"
                                        data-bs-target="#modalDistribusi">
                                        Lihat Form Distribusi
                                    </button>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Lembar Bimbingan PKL (PDF/JPG/JPEG)</label>
                                <input type="file" name="lembar_bimbingan_pkl" accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg"
                                    class="form-control" required
                                    {{ $data ? 'disabled' : '' }}>
                                @if ($data)
                                    <button type="button" class="btn btn-outline-custom btn-sm mt-2" data-bs-toggle="modal"
                                        data-bs-target="#modalBimbingan">
                                        Lihat Lembar Bimbingan
                                    </button>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Lembar Persetujuan PKL (PDF/JPG/JPEG)</label>
                                <input type="file" name="lembar_persetujuan_pkl"
                                    accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg" class="form-control" required
                                    {{ $data ? 'disabled' : '' }}>
                                @if ($data && $data->lembar_persetujuan_pkl)
                                    <button type="button" class="btn btn-outline-custom btn-sm mt-2"
                                        data-bs-toggle="modal" data-bs-target="#modalPersetujuanPKL">
                                        Lihat Lembar Persetujuan PKL
                                    </button>
                                @endif
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Pengesahan PKL (PDF/JPG/JPEG)</label>
                                <input type="file" name="pengesahan_pkl"
                                    accept=".pdf,.jpg,.jpeg,application/pdf,image/jpeg" class="form-control" required
                                    {{ $data ? 'disabled' : '' }}>
                                @if ($data && $data->pengesahan_pkl)
                                    <button type="button" class="btn btn-outline-custom btn-sm mt-2"
                                        data-bs-toggle="modal" data-bs-target="#modalPengesahanPKL">
                                        Lihat Pengesahan PKL
                                    </button>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary-custom">Upload / Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($data)
        <!-- Modal KRS -->
        <div class="modal fade" id="modalKRS" tabindex="-1" aria-labelledby="modalKRSLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">File KRS</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if (strtolower(pathinfo($data->krs, PATHINFO_EXTENSION)) === 'pdf')
                            <iframe src="{{ asset('storage/syarat-ta/krs/' . $data->krs) }}" title="KRS"
                                style="width: 100%; height: 70vh; border: 0;"></iframe>
                        @else
                            <img src="{{ asset('storage/syarat-ta/krs/' . $data->krs) }}" class="img-fluid" alt="KRS">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Distribusi -->
        <div class="modal fade" id="modalDistribusi" tabindex="-1" aria-labelledby="modalDistribusiLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Form Distribusi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if (strtolower(pathinfo($data->form_distribusi, PATHINFO_EXTENSION)) === 'pdf')
                            <iframe src="{{ asset('storage/syarat-ta/lembar-distribusi/' . $data->form_distribusi) }}"
                                title="Form Distribusi" style="width: 100%; height: 70vh; border: 0;"></iframe>
                        @else
                            <img src="{{ asset('storage/syarat-ta/lembar-distribusi/' . $data->form_distribusi) }}"
                                class="img-fluid" alt="Form Distribusi">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Lembar Bimbingan -->
        <div class="modal fade" id="modalBimbingan" tabindex="-1" aria-labelledby="modalBimbinganLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Lembar Bimbingan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if (strtolower(pathinfo($data->lembar_bimbingan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                            <iframe src="{{ asset('storage/syarat-ta/lembar-bimbingan/' . $data->lembar_bimbingan_pkl) }}"
                                title="Lembar Bimbingan PKL" style="width: 100%; height: 70vh; border: 0;"></iframe>
                        @else
                            <img src="{{ asset('storage/syarat-ta/lembar-bimbingan/' . $data->lembar_bimbingan_pkl) }}"
                                class="img-fluid" alt="Lembar Bimbingan">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($data->lembar_persetujuan_pkl)
            <div class="modal fade" id="modalPersetujuanPKL" tabindex="-1" aria-labelledby="modalPersetujuanPKLLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Lembar Persetujuan PKL</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if (strtolower(pathinfo($data->lembar_persetujuan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                                <iframe
                                    src="{{ asset('storage/syarat-ta/lembar-persetujuan-pkl/' . $data->lembar_persetujuan_pkl) }}"
                                    title="Lembar Persetujuan PKL" style="width: 100%; height: 70vh; border: 0;"></iframe>
                            @else
                                <img src="{{ asset('storage/syarat-ta/lembar-persetujuan-pkl/' . $data->lembar_persetujuan_pkl) }}"
                                    class="img-fluid" alt="Lembar Persetujuan PKL">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($data->pengesahan_pkl)
            <div class="modal fade" id="modalPengesahanPKL" tabindex="-1" aria-labelledby="modalPengesahanPKLLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Pengesahan PKL</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body text-center">
                            @if (strtolower(pathinfo($data->pengesahan_pkl, PATHINFO_EXTENSION)) === 'pdf')
                                <iframe src="{{ asset('storage/syarat-ta/pengesahan-pkl/' . $data->pengesahan_pkl) }}"
                                    title="Pengesahan PKL" style="width: 100%; height: 70vh; border: 0;"></iframe>
                            @else
                                <img src="{{ asset('storage/syarat-ta/pengesahan-pkl/' . $data->pengesahan_pkl) }}"
                                    class="img-fluid" alt="Pengesahan PKL">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const alertBox = document.getElementById('fileFormatAlert');

            form.addEventListener('submit', function(e) {
                const fileInputs = [
                    document.querySelector('input[name="krs"]'),
                    document.querySelector('input[name="form_distribusi"]'),
                    document.querySelector('input[name="lembar_bimbingan_pkl"]'),
                    document.querySelector('input[name="lembar_persetujuan_pkl"]'),
                    document.querySelector('input[name="pengesahan_pkl"]')
                ];

                let invalid = false;
                fileInputs.forEach(input => {
                    if (input && !input.disabled && input.files.length > 0) {
                        const ext = input.files[0].name.split('.').pop().toLowerCase();
                        if (ext !== 'jpg' && ext !== 'jpeg' && ext !== 'pdf') {
                            invalid = true;
                        }
                    }
                });

                if (invalid) {
                    e.preventDefault();
                    alertBox.classList.remove('d-none');
                    alertBox.classList.add('shake');
                    setTimeout(() => alertBox.classList.remove('shake'), 500);
                } else {
                    alertBox.classList.add('d-none');
                }
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
