@extends('layout.dospem.jadwal-ujian-dospem')
@section('content')
    <div class="main-content" id="mainContent">
        <div class="dashboard-header">
            <h2>Jadwal Sidang</h2>
            <p class="text-muted">Berikut adalah daftar jadwal sidang yang melibatkan Anda sebagai dosen pembimbing, ketua,
                atau penguji.</p>
        </div>
        @if (session('error'))
            <div class="alert alert-warning">{{ session('error') }}</div>
        @endif

        <div class="dashboard-card-status">
            <div class="card-header-custom">
                <i class="bi bi-calendar-event me-2"></i> Jadwal Sidang Saya
            </div>

            <div class="card-body">
                @if ($jadwalSidang->isEmpty())
                    <div class="col-12">
                        <div class="alert alert-info jadwal-alert">
                            Belum ada jadwal sidang yang melibatkan Anda.
                        </div>
                    </div>
                @else
                    <div class="row card-container-scrollable">
                        @foreach ($jadwalSidang as $sidang)
                            @php
                                $mahasiswa = $sidang->mahasiswa;
                                $prodi = $mahasiswa->prodi->nama_prodi ?? '-';
                                $judul = $mahasiswa->pengajuanTA()->latest()->first()->judul_laporan ?? '-';
                                $waktuSekarang = \Carbon\Carbon::now();
                                $penilaianTidakAktif = !$sidang->slotWaktu
                                    || $waktuSekarang->lt(
                                        \Carbon\Carbon::parse(
                                            $sidang->tanggal_sidang . ' ' . $sidang->slotWaktu->jam_mulai,
                                        ),
                                    )
                                    || $waktuSekarang->gte(
                                        \Carbon\Carbon::parse(
                                            $sidang->tanggal_sidang . ' ' . $sidang->slotWaktu->jam_selesai,
                                        ),
                                    );

                                $jabatan = '';
                                if ($sidang->id_dosen_pembimbing == $dosen->id_dosen) {
                                    $jabatan = 'Pembimbing';
                                } elseif ($sidang->id_dosen_ketua == $dosen->id_dosen) {
                                    $jabatan = 'Ketua Sidang';
                                } elseif ($sidang->id_dosen_penguji == $dosen->id_dosen) {
                                    $jabatan = 'Penguji';
                                }
                            @endphp

                            <div class="col-md-6 mb-4">
                                <div class="card shadow-sm p-3">
                                    <h5 class="text-primary fw-bold">
                                        <i class="bi bi-mortarboard-fill me-2 text-theme-secondary"></i>
                                        {{ $mahasiswa->nama_mahasiswa }} ({{ $mahasiswa->nim }})
                                    </h5>

                                    <p class="mb-1">
                                        <i class="bi bi-diagram-3-fill me-2 text-theme-primary"></i>
                                        <strong>Program Studi:</strong> {{ $prodi }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="bi bi-journal-text me-2 text-theme-primary"></i>
                                        <strong>Judul TA:</strong> {{ $judul }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="bi bi-calendar-event me-2 text-theme-primary"></i>
                                        <strong>Tanggal:</strong> {{ $sidang->formatted_tanggal }}
                                    </p>
                                    <p class="mb-1">
                                        <i class="bi bi-clock me-2 text-theme-primary"></i>
                                        <strong>Waktu:</strong> {{ $sidang->formatted_jam }} WIB
                                    </p>
                                    <p class="mb-1">
                                        <i class="bi bi-geo-alt-fill me-2 text-theme-primary"></i>
                                        <strong>Ruang:</strong> {{ $sidang->ruang->nama_ruang }}
                                    </p>
                                    <p class="mb-3">
                                        <i class="bi bi-person-badge-fill me-2 text-theme-primary"></i>
                                        <strong>Jabatan Anda:</strong>
                                        <span class="badge bg-info text-dark">{{ $jabatan }}</span>
                                    </p>

                                    @if ($penilaianTidakAktif)
                                        <button type="button" class="btn btn-primary-custom" disabled>
                                            <i class="bi bi-pencil-square me-1"></i> Penilaian Sidang
                                        </button>
                                    @else
                                        <a href="{{ route('dospem.ujian-ta.penilaian', $sidang->id_sidang) }}"
                                            class="btn btn-primary-custom">
                                            <i class="bi bi-pencil-square me-1"></i> Penilaian Sidang
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
