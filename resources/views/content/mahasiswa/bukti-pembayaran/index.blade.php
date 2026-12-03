@extends('layout.mahasiswa.dashboard-mahasiswa')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-4">
            <h2>Bukti Pembayaran</h2>
            <p class="text-muted">Unggah bukti pembayaran sebagai syarat pengajuan PKL dan TA.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @foreach (['pkl' => 'PKL', 'ta' => 'TA'] as $jenis => $label)
            @php($bukti = $buktiPembayaran->get($jenis))
            <div class="card dashboard-card-status mb-4">
                <div class="card-header-custom">
                    <i class="bi bi-receipt me-2"></i>Bukti Pembayaran {{ $label }}
                </div>
                <div class="card-body">
                    @if ($bukti)
                        <div class="alert alert-success">
                            Bukti pembayaran {{ $label }} sudah diunggah.
                            <a href="{{ route('mahasiswa.bukti-pembayaran.lihat', $jenis) }}" target="_blank"
                                rel="noopener">Lihat bukti</a>
                        </div>
                    @else
                        <p class="text-muted">Belum ada bukti pembayaran {{ $label }} yang diunggah.</p>
                    @endif

                    @if ($errors->has('bukti_pembayaran'))
                        <div class="alert alert-danger">{{ $errors->first('bukti_pembayaran') }}</div>
                    @endif

                    <form action="{{ route('mahasiswa.bukti-pembayaran.upload', $jenis) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="bukti-{{ $jenis }}" class="form-label">
                                {{ $bukti ? 'Ganti bukti pembayaran' : 'Pilih bukti pembayaran' }} {{ $label }}
                            </label>
                            <input type="file" class="form-control" id="bukti-{{ $jenis }}"
                                name="bukti_pembayaran" accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-muted">Format PDF, JPG, JPEG, atau PNG; ukuran maksimal 8 MB.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-upload me-1"></i>Unggah Bukti {{ $label }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection
