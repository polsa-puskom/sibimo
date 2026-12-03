@extends('layout.mahasiswa.bimbingan-pkl-mahasiswa')
@section('content')

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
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

        @php
            use App\Models\PengajuanPKL;
            use App\Models\PengajuanTA;
            use App\Models\BimbinganPkl;
            use App\Models\BimbinganTA;
            use App\Models\KontrolBimbingan;
            use App\Models\PenilaianSidang;
            use Illuminate\Support\Carbon;

            $tahun = auth()->user()->mahasiswa->tahun_masuk;
            $idProdi = auth()->user()->mahasiswa->id_prodi;

            // Cek status kontrol untuk PKL
            $kontrolPkl = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
                ->where('id_prodi', $idProdi)
                ->where('tahun_masuk', $tahun)
                ->first();

            $aksesPeriodePkl =
                $kontrolPkl &&
                $kontrolPkl->status_akses &&
                Carbon::now()->between($kontrolPkl->tanggal_mulai, $kontrolPkl->tanggal_selesai);

            // Cek status kontrol untuk TA
            $kontrolTa = KontrolBimbingan::where('jenis_bimbingan', 'ta')
                ->where('id_prodi', $idProdi)
                ->where('tahun_masuk', $tahun)
                ->first();

            $aksesPeriodeTa =
                $kontrolTa &&
                $kontrolTa->status_akses &&
                Carbon::now()->between($kontrolTa->tanggal_mulai, $kontrolTa->tanggal_selesai);

            // Ambil pengajuan terbaru (apapun statusnya)
            $pengajuan = $pengajuan ?? PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->where('status', 'approved')
                ->latest('id_pengajuanpkl')
                ->first();

            // Ambil pengajuan terbaru (apapun statusnya)
            $pengajuanTA = PengajuanTA::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->latest()
                ->first();

            // Ambil pengajuan yang sudah disetujui saja (untuk sidebar bimbingan PKL)
            $pengajuanApproved = PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->where('status', 'approved')
                ->latest()
                ->first();

            // Ambil pengajuan yang sudah disetujui saja (untuk sidebar bimbingan TA)
            $pengajuanTAApproved = PengajuanTA::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->where('status', 'approved')
                ->latest()
                ->first();

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbingan = $pengajuanApproved && $pengajuanApproved->akses_bimbingan !== null && $aksesPeriodePkl;

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbinganTA =
                $pengajuanTAApproved && $pengajuanTAApproved->akses_bimbingan !== null && $aksesPeriodeTa;

            $bimbinganTA = BimbinganTA::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $penilaianRevisi = PenilaianSidang::whereHas('sidang', function ($q) {
                $q->where('id_mahasiswa', auth()->user()->id_mahasiswa);
            })
                ->where('revisi', true)
                ->first();
        @endphp
        <div class="dashboard-header mb-30">
            <h2>Bimbingan PKL</h2>
            <p class="text-muted">Kelola proses bimbingan Praktek Kerja Lapangan kamu.</p>
        </div>

        @php
            $periodeAktif = KontrolBimbingan::where('jenis_bimbingan', 'pkl')
                ->where('status_akses', true)
                ->latest()
                ->first();
        @endphp

        @if ($pengajuan && $pengajuan->status === 'approved' && $pengajuan->akses_bimbingan)
            <div class="dashboard-card-status fade-in mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle"></i> Informasi Bimbingan
                </div>
                <div class="card-body">
                    <p><i class="bi bi-book me-2 text-secondary"></i><strong>Judul PKL:</strong>
                        {{ $pengajuan->judul_laporan }}</p>
                    <p><i class="bi bi-geo-alt me-2 text-secondary"></i><strong>Tempat PKL:</strong>
                        {{ $pengajuan->tempat_pkl }}</p>
                    <p><i class="bi bi-map me-2 text-secondary"></i><strong>Alamat:</strong> {{ $pengajuan->alamat_pkl }}
                    </p>
                    <p><i class="bi bi-calendar-event me-2 text-secondary"></i><strong>Periode:</strong>
                        {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') : '-' }} s/d
                        {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') : '-' }}
                    </p>
                    <p><i class="bi bi-person-check me-2 text-secondary"></i><strong>Dosen Pembimbing:</strong>
                        {{ $pengajuan->dosen->nama ?? '-' }}</p>
                </div>
            </div>
        @else
            <div class="alert alert-warning">Kamu belum memiliki akses bimbingan. Silakan tunggu persetujuan dari akademik.
            </div>
        @endif

        @php
            $bimbinganTerakhir = $bimbingan;
        @endphp

        <div class="mt-4">
            @if (!$bimbinganTerakhir)
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content text-center">
                            <p class="text-muted">Kamu belum mengajukan bimbingan.</p>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal"
                                data-bs-target="#modalBimbingan">Ajukan Bimbingan</button>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhir->status === 'pending' && !$bimbinganTerakhir->is_selesai_dospem)
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            <p class="text-warning">Laporanmu sedang direview oleh dosen pembimbing. Mohon tunggu.</p>
                            <div class="mt-3">
                                <h5><i class="bi bi-file-earmark-text"></i> Laporan Terkirim</h5>
                                <p><strong>Materi:</strong> {{ $bimbinganTerakhir->materi }}</p>
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhir->catatan }}</p>
                                @if ($bimbinganTerakhir->file && $bimbinganTerakhir->mahasiswa?->nim)
                                    <p>
                                        <a href="{{ asset('storage/bimbingan/mahasiswa/' . $bimbinganTerakhir->mahasiswa->nim . '/' . $bimbinganTerakhir->file) }}"
                                            target="_blank">
                                            <i class="bi bi-download"></i> Lihat File Bimbingan
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhir->status === 'revisi' && !$bimbinganTerakhir->is_selesai_dospem)
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            <p class="text-danger">Bimbingan kamu mendapat revisi dari dosen pembimbing.</p>
                            <span class="status-badge rejected">Revisi</span>
                            <div class="mt-3">
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhir->balasan }}</p>
                                @if ($bimbinganTerakhir->file_balasan)
                                    <p><strong>File Balasan:</strong>
                                        <a href="{{ asset('storage/bimbingan/dospem/' . $bimbinganTerakhir->dosen->id_dosen . '/' . $bimbinganTerakhir->file_balasan) }}"
                                            target="_blank">Download</a>
                                    </p>
                                @endif
                            </div>
                            <button class="btn btn-danger mt-3" data-bs-toggle="modal"
                                data-bs-target="#modalBimbingan">Ajukan Revisi</button>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhir->status === 'acc' || $bimbinganTerakhir->is_selesai_dospem)
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            @if ($bimbinganTerakhir->is_selesai_dospem)
                                <p class="text-success">Bimbingan PKL telah diselesaikan oleh dosen pembimbing.</p>
                                <span class="status-badge approved">Selesai</span>
                            @else
                                <p class="text-success">Laporanmu sudah disetujui oleh dosen pembimbing.</p>
                                <span class="status-badge approved">Disetujui</span>
                            @endif

                            <div class="mt-3">
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhir->balasan }}</p>
                                @if ($bimbinganTerakhir->file_balasan)
                                    <p><strong>File Balasan:</strong>
                                        <a href="{{ asset('storage/bimbingan/dospem/' . $bimbinganTerakhir->dosen->id_dosen . '/' . $bimbinganTerakhir->file_balasan) }}"
                                            target="_blank">Download</a>
                                    </p>
                                @endif
                            </div>

                            <a href="{{ route('mahasiswa.bimbingan-pkl.cetak') }}" target="_blank"
                                class="btn btn-outline-primary mt-3">
                                <i class="bi bi-download me-1"></i>Download Kartu Bimbingan PKL
                            </a>

                            @if ($bimbinganTerakhir->is_selesai_dospem)
                                {{-- FULL BAB KE KAPRODI --}}
                                @if ($bimbinganTerakhir->status_fb === 'setujui')
                                    <div class="alert alert-success mt-3">🎉 Rangkaian bimbingan PKL telah selesai.</div>
                                @elseif ($bimbinganTerakhir->status_fb === 'tolak')
                                    <div class="alert alert-danger mt-3">❌ Full bab mendapat revisi dari kaprodi.</div>
                                    <div class="mt-2">
                                        <p><strong>Catatan:</strong> {{ $bimbinganTerakhir->note_fb_balasan }}</p>
                                        @if ($bimbinganTerakhir->balasan_fb)
                                            <p><strong>File Balasan:</strong>
                                                <a href="{{ asset('storage/fullbabpkl/kaprodi/' . $bimbinganTerakhir->kaprodi->id_kaprodi . '/' . $bimbinganTerakhir->balasan_fb) }}"
                                                    target="_blank">Download</a>
                                            </p>
                                        @endif
                                    </div>

                                    <form action="{{ route('mahasiswa.fullbab-pkl.store') }}" method="POST"
                                        enctype="multipart/form-data" class="card p-3 border mt-3">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="file_fb" class="form-label">Upload File Full Bab (.pdf)</label>
                                            <input type="file" name="file_fb" class="form-control"
                                                accept=".pdf,.doc,.docx" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="note" class="form-label">Catatan untuk Kaprodi</label>
                                            <textarea name="note" class="form-control" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary-custom">
                                            Ajukan Bimbingan Full BAB ke Kaprodi
                                        </button>
                                    </form>
                                @elseif (!$bimbinganTerakhir->file_fb)
                                    <div class="alert alert-info mt-3">
                                        Bimbingan dengan dosen pembimbing telah selesai dan mendapat ACC.
                                        Langkah berikutnya adalah mengajukan bimbingan Full BAB ke Kaprodi.
                                    </div>
                                    <form action="{{ route('mahasiswa.fullbab-pkl.store') }}" method="POST"
                                        enctype="multipart/form-data" class="card p-3 border mt-3">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="file_fb" class="form-label">Upload File Full Bab (.pdf)</label>
                                            <input type="file" name="file_fb" class="form-control"
                                                accept=".pdf,.doc,.docx" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="note" class="form-label">Catatan untuk Kaprodi</label>
                                            <textarea name="note" class="form-control" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary-custom">
                                            Ajukan Bimbingan Full BAB ke Kaprodi
                                        </button>
                                    </form>
                                @else
                                    <div class="alert alert-info mt-3">⌛ Full bab sedang direview oleh kaprodi.</div>
                                @endif
                            @else
                                <div class="alert alert-info mt-3">
                                    Bimbingan telah mendapat acc. Silakan lanjutkan proses bimbingan berikutnya.
                                </div>
                                <button class="btn btn-primary-custom" data-bs-toggle="modal"
                                    data-bs-target="#modalBimbingan">Ajukan Bimbingan Selanjutnya</button>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="btn-riwayat-wrapper fade-in">
                <a href="{{ route('mahasiswa.bimbingan-pkl.riwayat') }}" class="btn btn-primary-custom">
                    <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Bimbingan
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Kirim Bimbingan -->
    <div class="modal fade" id="modalBimbingan" tabindex="-1" aria-labelledby="modalBimbinganLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('mahasiswa.bimbingan-pkl.store') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalBimbinganLabel">Kirim Bimbingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="materi" class="form-label">Materi</label>
                        <input type="text" name="materi" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File Laporan (.pdf, .doc, .docx)</label>
                        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan</label>
                        <textarea class="form-control" name="catatan" rows="2" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary-custom">Kirim</button>
                </div>
            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
@endsection
