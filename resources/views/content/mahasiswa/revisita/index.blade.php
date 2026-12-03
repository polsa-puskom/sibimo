@extends('layout.mahasiswa.revisi-ta-mahasiswa')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Revisi Tugas Akhir</h2>
            <p class="text-muted">Unggah berkas dan pantau keputusan revisi dari setiap dosen.</p>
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

        @if ($batasRevisi)
            <div class="alert {{ $deadlinePassed ? 'alert-danger' : 'alert-warning' }}">
                Batas waktu revisi:
                <strong>{{ \Carbon\Carbon::parse($batasRevisi)->format('d/m/Y H:i') }}</strong>
                @if ($deadlinePassed)
                    — batas waktu telah lewat, unggahan revisi ditutup.
                @endif
            </div>
        @endif

        @if ($wisudaReady)
            <div class="alert alert-success">
                Semua dosen telah memberikan ACC. Anda dapat melanjutkan ke
                <a href="{{ route('mahasiswa.pendaftaran-wisuda.index') }}">Pendaftaran Wisuda</a>.
            </div>
        @endif

        <div class="row">
            @foreach ($reviewers as $peran => $reviewer)
                @php
                    $statusClass = match ($reviewer['status']) {
                        'acc' => 'success',
                        'revisi' => 'danger',
                        default => 'secondary',
                    };
                    $statusLabel = match ($reviewer['status']) {
                        'acc' => 'ACC',
                        'revisi' => 'Perlu revisi',
                        default => 'Menunggu pemeriksaan',
                    };
                @endphp
                <div class="col-12 mb-3">
                    <div class="dashboard-card-status fade-in">
                        <div class="card-header-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-person-check"></i> {{ $reviewer['label'] }}</span>
                            <span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        <div class="card-body">
                            @if ($reviewer['catatan'])
                                <div class="alert alert-warning">
                                    <strong>Uraian revisi:</strong>
                                    <p class="mb-0">{{ $reviewer['catatan'] }}</p>
                                </div>
                            @else
                                <p class="text-muted">Belum ada uraian revisi.</p>
                            @endif

                            @if ($reviewer['file'])
                                <a
                                    class="btn btn-outline-primary btn-sm"
                                    href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('RevisiTA/mahasiswa/' . ($mahasiswa->nim ?: \Illuminate\Support\Str::slug($mahasiswa->nama_mahasiswa)) . '/' . $reviewer['file']) }}"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    Lihat berkas yang diunggah
                                </a>
                            @else
                                <p class="text-muted mb-0">Belum ada berkas yang diunggah.</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if (!$wisudaReady && $rolesNeedUpload)
            <div class="dashboard-card-status fade-in">
                <div class="card-header-custom">
                    <i class="bi bi-upload"></i>
                    {{ $revisiTerakhir ? 'Unggah Perbaikan Revisi' : 'Unggah Berkas Revisi' }}
                </div>
                <div class="card-body">
                    @if ($deadlinePassed)
                        <div class="alert alert-danger mb-0">Batas waktu telah lewat. Hubungi pihak akademik bila diperlukan.</div>
                    @else
                        <p class="text-muted">Pilih berkas masing-masing dosen yang meminta revisi. Format PDF, DOC, atau DOCX; maksimum 15 MB per berkas.</p>
                        <form action="{{ route('mahasiswa.revisi-ta.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @foreach ($rolesNeedUpload as $peran)
                                @php
                                    $label = [
                                        'penguji' => 'Dosen Penguji',
                                        'ketua' => 'Ketua Sidang',
                                        'pembimbing' => 'Pembimbing',
                                    ][$peran];
                                @endphp
                                <div class="mb-3">
                                    <label for="file_revisi_{{ $peran }}" class="form-label">
                                        Berkas revisi untuk {{ $label }}
                                    </label>
                                    <input
                                        type="file"
                                        name="file_revisi_{{ $peran }}"
                                        id="file_revisi_{{ $peran }}"
                                        class="form-control"
                                        accept=".pdf,.doc,.docx"
                                        required
                                    >
                                </div>
                            @endforeach
                            <button type="submit" class="btn btn-primary-custom">
                                {{ $revisiTerakhir ? 'Kirim Ulang Revisi' : 'Kirim Revisi' }}
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @elseif (!$wisudaReady)
            <div class="alert alert-info">
                Berkas revisi telah dikirim dan sedang menunggu pemeriksaan dosen.
            </div>
        @endif
    </div>

    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
