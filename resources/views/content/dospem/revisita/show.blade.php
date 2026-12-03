@extends('layout.dospem.revisi-ta-dospem')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="container-fluid">
            @php
                $penilaianKetua = $revisi->sidang->penilaianSidang->firstWhere('peran', 'ketua');
                $nim = $revisi->mahasiswa->nim ?: \Illuminate\Support\Str::slug($revisi->mahasiswa->nama_mahasiswa);
            @endphp

            <div class="dashboard-header">
                <h2 class="ms-5 ms-lg-0">Revisi Tugas Akhir</h2>
                <p class="text-muted">
                    {{ $revisi->mahasiswa->nim }} — {{ $revisi->mahasiswa->nama_mahasiswa }}
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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

            @if ($penilaianKetua && $penilaianKetua->batas_revisi)
                <div class="alert alert-warning">
                    Batas waktu revisi:
                    <strong>{{ $penilaianKetua->batas_revisi->format('d/m/Y H:i') }}</strong>
                </div>
            @endif

            <div class="mb-3">
                <a href="{{ route('dosen.revisi-ta.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar mahasiswa
                </a>
            </div>

            @foreach ($reviewItems as $peran => $item)
                @php
                    $statusClass = match ($item['status']) {
                        'acc' => 'success',
                        'revisi' => 'warning',
                        default => 'secondary',
                    };
                    $statusLabel = match ($item['status']) {
                        'acc' => 'ACC',
                        'revisi' => 'Menunggu unggahan ulang',
                        default => 'Menunggu pemeriksaan',
                    };
                    $fileUrl = \Illuminate\Support\Facades\Storage::disk('public')->url(
                        'RevisiTA/mahasiswa/' . $nim . '/' . $item['file']
                    );
                @endphp
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>{{ $item['label'] }}</strong>
                            <span class="badge bg-{{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($item['catatan'])
                            <div class="mb-3">
                                <strong>Uraian revisi:</strong>
                                <p class="mb-0">{{ $item['catatan'] }}</p>
                            </div>
                        @endif

                        <p class="mb-2"><strong>Berkas revisi mahasiswa:</strong></p>
                        <a href="{{ $fileUrl }}" class="btn btn-outline-primary btn-sm mb-4" target="_blank" rel="noopener">
                            <i class="bi bi-file-earmark-arrow-down me-1"></i> Buka file unggahan
                        </a>

                        @if ($item['status'] === 'pending')
                            <form action="{{ route('dosen.revisi-ta.review', $revisi->id_revisi_ta) }}" method="POST">
                                @csrf
                                <input type="hidden" name="peran" value="{{ $peran }}">
                                <div class="mb-3">
                                    <label for="catatan-{{ $peran }}" class="form-label">
                                        Catatan (wajib jika meminta revisi)
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="catatan-{{ $peran }}"
                                        name="catatan"
                                        rows="3"
                                        maxlength="2000"
                                    >{{ old('catatan') }}</textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-warning" type="submit" name="aksi" value="revisi">
                                        Minta Revisi
                                    </button>
                                    <button class="btn btn-success" type="submit" name="aksi" value="acc">
                                        ACC
                                    </button>
                                </div>
                            </form>
                        @elseif ($item['status'] === 'revisi')
                            <div class="alert alert-warning mb-0">
                                Menunggu mahasiswa mengunggah perbaikan revisi untuk peran ini.
                            </div>
                        @else
                            <div class="alert alert-success mb-0">
                                Revisi untuk peran ini telah disetujui.
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
