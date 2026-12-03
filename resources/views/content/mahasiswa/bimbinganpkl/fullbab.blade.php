@extends('layout.mahasiswa.bimbingan-pkl-mahasiswa')
@section('content')
    @php
        $folderMahasiswa = $mahasiswa->nim ?: \Illuminate\Support\Str::slug($mahasiswa->nama_mahasiswa);
    @endphp
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Bimbingan Full BAB PKL</h2>
            <p class="text-muted">Ajukan laporan Full BAB kepada Kaprodi setelah bimbingan dosen selesai.</p>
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
                <i class="bi bi-journal-check me-2"></i> Pengajuan Full BAB
            </div>
            <div class="card-body">
                <p><strong>Judul PKL:</strong> {{ $pengajuan->judul_laporan }}</p>
                <p><strong>Dosen Pembimbing:</strong> {{ $pengajuan->dosen->nama ?? '-' }}</p>
                <p><strong>Status Bimbingan Dosen:</strong>
                    <span class="badge bg-success">Selesai</span>
                </p>

                @if ($bimbingan->status_fb === 'setujui')
                    <div class="alert alert-success">Full BAB PKL telah disetujui Kaprodi.</div>
                    <a href="{{ route('mahasiswa.distribusi.index') }}" class="btn btn-primary-custom">
                        Lanjutkan ke Distribusi Laporan
                    </a>
                @elseif ($bimbingan->file_fb && $bimbingan->status_fb === 'pending')
                    <div class="alert alert-info">Full BAB PKL sedang direview Kaprodi.</div>
                    <a href="{{ asset('storage/fullbabpkl/mahasiswa/' . $folderMahasiswa . '/' . $bimbingan->file_fb) }}"
                        target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                        Lihat Full BAB yang Diajukan
                    </a>
                @elseif ($bimbingan->status_fb === 'tolak')
                    <div class="alert alert-danger">Full BAB PKL perlu diperbaiki sesuai catatan Kaprodi.</div>
                    <p><strong>Catatan Kaprodi:</strong> {{ $bimbingan->note_fb_balasan ?? '-' }}</p>
                    @if ($bimbingan->balasan_fb && $bimbingan->kaprodi)
                        <a href="{{ asset('storage/fullbabpkl/kaprodi/' . $bimbingan->kaprodi->id_kaprodi . '/' . $bimbingan->balasan_fb) }}"
                            target="_blank" rel="noopener noreferrer" class="btn btn-outline-secondary btn-sm mb-3">
                            Unduh File Balasan Kaprodi
                        </a>
                    @endif
                @endif

                @if (!$bimbingan->file_fb || $bimbingan->status_fb === 'tolak')
                    <form action="{{ route('mahasiswa.fullbab-pkl.store') }}" method="POST"
                        enctype="multipart/form-data" class="card p-3 border mt-3">
                        @csrf
                        <div class="mb-3">
                            <label for="file_fb" class="form-label">File Full BAB (PDF, DOC, atau DOCX)</label>
                            <input type="file" id="file_fb" name="file_fb" class="form-control"
                                accept=".pdf,.doc,.docx" required>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Catatan untuk Kaprodi</label>
                            <textarea id="note" name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            Ajukan Bimbingan Full BAB ke Kaprodi
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
