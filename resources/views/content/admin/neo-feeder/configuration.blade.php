@extends('layout.admin.dashboard-admin')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Konfigurasi API NEO Feeder</h2>
            <p class="text-muted">Atur alamat dan parameter koneksi Feeder. Username dan password disimpan terenkripsi.</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mx-3">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-gear"></i> Parameter koneksi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.neo-feeder.configuration.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="url" class="form-label">URL API</label>
                        <input id="url" name="url" type="url" class="form-control" required
                            value="{{ old('url', $feederUrl) }}" placeholder="https://server-feeder/ws/live2.php">
                        <div class="form-text">Gunakan HTTPS jika tersedia. HTTP ke IP publik mengirim username, password, token, dan data tanpa enkripsi.</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username API</label>
                            <input id="username" name="username" type="text" class="form-control" autocomplete="off">
                            <div class="form-text">
                                @if ($usernameConfigured)
                                    Username sudah tersimpan. Kosongkan untuk mempertahankan nilai saat ini.
                                @else
                                    Belum ada username tersimpan; nilai dari konfigurasi server akan digunakan jika tersedia.
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password API</label>
                            <input id="password" name="password" type="password" class="form-control" autocomplete="new-password">
                            <div class="form-text">
                                @if ($passwordConfigured)
                                    Password sudah tersimpan dan tidak ditampilkan. Kosongkan untuk mempertahankan nilai saat ini.
                                @else
                                    Belum ada password tersimpan; nilai dari konfigurasi server akan digunakan jika tersedia.
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="timeout" class="form-label">Timeout (detik)</label>
                            <input id="timeout" name="timeout" type="number" min="1" max="300" class="form-control"
                                required value="{{ old('timeout', $timeout) }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="page_size" class="form-label">Jumlah data per permintaan</label>
                            <input id="page_size" name="page_size" type="number" min="1" max="1000" class="form-control"
                                required value="{{ old('page_size', $pageSize) }}">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input id="active" name="active" value="1" type="checkbox" class="form-check-input"
                            @checked(old('active', $active))>
                        <label for="active" class="form-check-label">Aktifkan integrasi NEO Feeder</label>
                    </div>
                    <div class="form-check mb-3">
                        <input id="allow_insecure_http" name="allow_insecure_http" value="1" type="checkbox" class="form-check-input"
                            @checked(old('allow_insecure_http', $allowInsecureHttp))>
                        <label for="allow_insecure_http" class="form-check-label">Izinkan koneksi HTTP tanpa enkripsi</label>
                        <div class="form-text text-danger">Hanya aktifkan jika Anda menerima risiko penyadapan atau perubahan data, khususnya saat mengakses IP publik. Pilihan ini tidak mengamankan koneksi; HTTPS sangat disarankan.</div>
                    </div>
                    <button class="btn btn-primary" type="submit"><i class="bi bi-save"></i> Simpan Konfigurasi</button>
                    <a class="btn btn-outline-secondary" href="{{ route('admin.neo-feeder.index') }}">Kembali ke GET NEO Feeder</a>
                </form>
            </div>
        </div>
    </div>
@endsection
