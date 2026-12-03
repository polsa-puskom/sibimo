@extends('layout.mahasiswa.bimbingan-ta-mahasiswa')
@section('content')

    <!-- Main Content -->
    <div class="main-content" id="mainContent">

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
            $pengajuan = PengajuanPKL::where('id_mahasiswa', Auth::user()->id_mahasiswa)
                ->latest()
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

            $bimbingan = BimbinganPkl::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $bimbinganTA = BimbinganTA::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $penilaianRevisi = PenilaianSidang::whereHas('sidang', function ($q) {
                $q->where('id_mahasiswa', auth()->user()->id_mahasiswa);
            })
                ->where('revisi', true)
                ->first();
        @endphp
        <div class="dashboard-header mb-30">
            <h2>Bimbingan TA</h2>
            <p class="text-muted">Kelola proses bimbingan Tugas AKhir kamu.</p>
        </div>

        @php
            // Ambil periode aktif berdasarkan tipe (misalnya PKL)
            $periodeAktif = KontrolBimbingan::where('jenis_bimbingan', 'ta')
                ->where('status_akses', true)
                ->latest()
                ->first();
        @endphp

        @if ($pengajuanTA && $pengajuanTA->status === 'approved' && $pengajuanTA->akses_bimbingan)
            <div class="dashboard-card-status fade-in mb-3">
                <div class="card-header-custom">
                    <i class="bi bi-info-circle"></i> Informasi Bimbingan
                </div>
                <div class="card-body">
                    <p><i class="bi bi-book me-2 text-secondary"></i><strong>Judul PKL:</strong>
                        {{ $pengajuanTA->judul_laporan }}</p>
                    <p><i class="bi bi-calendar-event me-2 text-secondary"></i><strong>Periode:</strong>
                        {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') : '-' }} s/d
                        {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') : '-' }}
                    </p>
                    <p><i class="bi bi-person-check me-2 text-secondary"></i><strong>Dosen Pembimbing:</strong>
                        {{ $pengajuanTA->dosen->nama ?? '-' }}</p>
                </div>
            </div>
        @else
            <div class="alert alert-warning">Kamu belum memiliki akses bimbingan. Silakan tunggu persetujuan dari akademik.
            </div>
        @endif

        @php
            $bimbinganTerakhirTA = $pengajuanTA ? $pengajuanTA->bimbinganTA()->latest()->first() : null;
        @endphp

        <div class="mt-4">
            @if (!$bimbinganTerakhirTA)
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content text-center">
                            <p class="text-muted">Kamu belum mengajukan bimbingan.</p>
                            <button class="btn btn-primary-custom" data-bs-toggle="modal"
                                data-bs-target="#modalBimbingan">Ajukan Bimbingan</button>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhirTA->status === 'pending')
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            <p class="text-warning">Laporanmu sedang direview oleh dosen pembimbing. Mohon tunggu.</p>
                            <div class="mt-3">
                                <h5><i class="bi bi-file-earmark-text"></i> Laporan Terkirim</h5>
                                <p><strong>Materi:</strong> {{ $bimbinganTerakhirTA->materi }}</p>
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhirTA->catatan }}</p>
                                @if ($bimbinganTerakhirTA->file && $bimbinganTerakhirTA->mahasiswa?->nim)
                                    <p>
                                        <a href="{{ asset('storage/bimbinganTA/mahasiswa/' . $bimbinganTerakhirTA->mahasiswa->nim . '/' . $bimbinganTerakhirTA->file) }}"
                                            target="_blank">
                                            <i class="bi bi-download"></i> Lihat File Bimbingan
                                        </a>
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhirTA->status === 'revisi')
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            <p class="text-danger">Bimbingan kamu mendapat revisi dari dosen pembimbing.</p>
                            <span class="status-badge rejected">Revisi</span>
                            <div class="mt-3">
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhirTA->balasan }}</p>
                                @if ($bimbinganTerakhirTA->file_balasan)
                                    <p><strong>File Balasan:</strong>
                                        <a href="{{ asset('storage/bimbinganTA/dospem/' . $bimbinganTerakhirTA->dosen->id_dosen . '/' . $bimbinganTerakhirTA->file_balasan) }}"
                                            target="_blank">Download</a>
                                    </p>
                                @endif
                            </div>
                            <button class="btn btn-danger mt-3" data-bs-toggle="modal"
                                data-bs-target="#modalBimbingan">Ajukan Revisi</button>
                        </div>
                    </div>
                </div>
            @elseif ($bimbinganTerakhirTA->status === 'acc')
                <div class="dashboard-card-status fade-in mb-3">
                    <div class="card-body status-card">
                        <div class="status-content">
                            <p class="text-success">Bimbingan telah mendapat acc oleh dosen pembimbing.</p>
                            <span class="status-badge approved">Disetujui</span>

                            <div class="mt-3">
                                <p><strong>Catatan:</strong> {{ $bimbinganTerakhirTA->balasan }}</p>
                                @if ($bimbinganTerakhirTA->file_balasan)
                                    <p><strong>File Balasan:</strong>
                                        <a href="{{ asset('storage/bimbinganTA/dospem/' . $bimbinganTerakhirTA->dosen->id_dosen . '/' . $bimbinganTerakhirTA->file_balasan) }}"
                                            target="_blank">Download</a>
                                    </p>
                                @endif
                            </div>

                            {{-- CEK STATUS SELESAI DARI DOSPEM --}}
                            @if ($bimbinganTerakhirTA->is_selesai_dospem)
                                <div class="alert alert-success mt-3">🎉 Rangkaian bimbingan TA telah selesai.</div>
                                <a href="{{ route('mahasiswa.bimbingan-ta.form-sidang') }}" target="_blank"
                                    class="btn btn-primary-custom">
                                    <i class="bx bx-printer"></i> Cetak Form Pendaftaran Sidang
                                </a>
                            @else
                                {{-- Jika belum selesai tampilkan info dan tombol lanjut --}}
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
                <a href="{{ route('mahasiswa.bimbingan-ta.riwayat') }}" class="btn btn-primary-custom">
                    <i class="bi bi-clock-history me-1"></i> Lihat Riwayat Bimbingan
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Kirim Bimbingan -->
    <div class="modal fade" id="modalBimbingan" tabindex="-1" aria-labelledby="modalBimbinganLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('mahasiswa.bimbingan-ta.store') }}" method="POST" enctype="multipart/form-data"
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
