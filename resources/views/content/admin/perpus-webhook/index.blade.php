@extends('layout.admin.dashboard-admin')

@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Parameter API Keluar</h2>
            <p class="text-muted">Webhook notifikasi SIBIMO ke backend perpustakaan, lalu diteruskan ke FCM dan aplikasi mobile.</p>
        </div>

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-send"></i> Koneksi webhook</div>
            <div class="card-body">
                @if ($configured)
                    <div class="alert alert-success">Konfigurasi webhook siap digunakan.</div>
                @else
                    <div class="alert alert-warning">
                        Konfigurasi webhook belum siap:
                        <ul class="mb-0 mt-2">
                            @foreach ($issues as $issue)
                                <li>{{ $issue }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <dl class="row mb-0">
                    <dt class="col-sm-3">Metode</dt>
                    <dd class="col-sm-9"><code>POST</code></dd>

                    <dt class="col-sm-3">URL webhook</dt>
                    <dd class="col-sm-9"><code>{{ $endpoint }}</code></dd>

                    <dt class="col-sm-3">Autentikasi</dt>
                    <dd class="col-sm-9">
                        Bearer token
                        <span class="badge {{ $tokenConfigured ? 'bg-success' : 'bg-secondary' }}">
                            {{ $tokenConfigured ? 'Terkonfigurasi' : 'Belum diatur' }}
                        </span>
                        <div class="form-text">Nilai token tidak ditampilkan.</div>
                    </dd>

                    <dt class="col-sm-3">Timeout</dt>
                    <dd class="col-sm-9">{{ $timeout }} detik</dd>

                    <dt class="col-sm-3">Transport</dt>
                    <dd class="col-sm-9">HTTPS wajib</dd>
                </dl>
            </div>
        </div>

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-braces"></i> Atribut body JSON</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($payloadFields as $field)
                        <code class="border rounded px-2 py-1">{{ $field }}</code>
                    @endforeach
                </div>
                <p class="text-muted small mt-3 mb-0">
                    Identitas penerima untuk <code>user_identifier</code> dan <code>username</code> memakai NIM mahasiswa atau email dosen/pegawai.
                    Timestamp dikirim dalam format ISO 8601.
                </p>
            </div>
        </div>

        <div class="card dashboard-card-status mx-3 mb-4">
            <div class="card-header-custom"><i class="bi bi-bell"></i> Event notifikasi</div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($eventTypes as $eventType)
                        <code class="border rounded px-2 py-1">{{ $eventType }}</code>
                    @endforeach
                </div>
                <div class="alert alert-info mt-3 mb-0">
                    URL dan token diatur melalui environment server:
                    <code>PERPUS_WEBHOOK_URL</code> dan <code>PERPUS_WEBHOOK_TOKEN</code>.
                    Jangan menyimpan token pada kode atau membagikannya melalui chat.
                </div>
            </div>
        </div>
    </div>
@endsection
