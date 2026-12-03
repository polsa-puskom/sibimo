<div class="sidebar" id="mainSidebar">
    <div class="sidebar-header d-flex justify-content-between align-items-center">
        <h4><i class="bi bi-menu-button-wide"></i> Menu</h4>
        <button class="btn btn-sm d-md-none" id="closeSidebar">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <ul class="nav flex-column">
        @php
            use App\Models\PengajuanPKL;
            use App\Models\PengajuanTA;
            use App\Models\BimbinganPkl;
            use App\Models\BimbinganTA;
            use App\Models\KontrolBimbingan;
            use App\Models\PenilaianSidang;
            use App\Models\RevisiTA;
            use App\Models\AksesBimbinganManual;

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

            $aksesManualPkl = AksesBimbinganManual::where('id_mahasiswa', auth()->user()->id_mahasiswa)
                ->where('jenis_bimbingan', 'pkl')
                ->exists();
            $aksesManualTa = AksesBimbinganManual::where('id_mahasiswa', auth()->user()->id_mahasiswa)
                ->where('jenis_bimbingan', 'ta')
                ->exists();

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbingan = false;
            if (
                $pengajuanApproved &&
                $pengajuanApproved->akses_bimbingan !== null &&
                ($aksesPeriodePkl || $aksesManualPkl)
            ) {
                $aksesBimbingan = true;
            }

            // Sidebar hanya muncul jika akses_bimbingan TIDAK NULL
            $aksesBimbinganTA = false;
            if (
                $pengajuanTAApproved &&
                $pengajuanTAApproved->akses_bimbingan !== null &&
                ($aksesPeriodeTa || $aksesManualTa)
            ) {
                $aksesBimbinganTA = true;
            }

            $bimbingan = $pengajuanApproved
                ? $pengajuanApproved->bimbinganPkl()
                    ->where('is_selesai_dospem', true)
                    ->latest('id_bimbinganpkl')
                    ->first()
                : null;

            $bimbinganTA = BimbinganTA::where('id_mahasiswa', auth()->user()->id_mahasiswa)->first();

            $penilaianRevisi = PenilaianSidang::where('peran', 'ketua')
                ->where('revisi', true)
                ->whereHas('sidang', function ($q) {
                    $q->where('id_mahasiswa', auth()->user()->mahasiswa->id_mahasiswa)
                        ->where('status', 'selesai');
                })
                ->exists();

            $sidangRevisi = auth()->user()->mahasiswa->sidang()
                ->where('status', 'selesai')
                ->whereHas('penilaianSidang', function ($q) {
                    $q->where('peran', 'ketua')->where('revisi', true);
                })
                ->latest('id_sidang')
                ->first();
            $revisiWisuda = $sidangRevisi
                ? RevisiTA::where('id_sidang', $sidangRevisi->id_sidang)
                    ->where('id_mahasiswa', auth()->user()->mahasiswa->id_mahasiswa)
                    ->latest('id_revisi_ta')
                    ->first()
                : null;
            $wisudaSiap = $revisiWisuda
                && $revisiWisuda->status_ketua === 'acc'
                && $revisiWisuda->status_penguji === 'acc'
                && $revisiWisuda->status_pembimbing === 'acc';
        @endphp
        <!-- Menu utama -->
        <li class="nav-item">
            <a href="{{ route('mahasiswa.dashboard.index') }}" class="nav-link beranda">
                <i class="bi bi-house-door"></i>Beranda
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.berkas-mahasiswa.form') }}" class="nav-link BerkasPendukung">
                <i class="bi bi-folder2-open"></i>Kelengkapan Berkas
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.bukti-pembayaran.index') }}" class="nav-link BuktiPembayaran">
                <i class="bi bi-receipt"></i>Bukti Pembayaran
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.panduan-pkl.index') }}" class="nav-link PanduanPKL">
                <i class="bi bi-journal-text"></i>Panduan PKL
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.panduan-ta.index') }}" class="nav-link PanduanTA">
                <i class="bi bi-journal-text"></i>Panduan TA
            </a>
        </li>

        <!-- Menu lainnya sesuai logika PHP -->
        @if ($aksesPeriodePkl || $aksesManualPkl)
            <li class="nav-item">
                <a href="{{ route('mahasiswa.pengajuan-pkl.index') }}" class="nav-link PengajuanPKL">
                    <i class="bi bi-file-earmark-plus"></i>Pengajuan PKL
                </a>
            </li>
            @if ($aksesBimbingan)
                <li class="nav-item">
                    <a href="{{ $pengajuanApproved && $pengajuanApproved->akses_bimbingan
                        ? route('mahasiswa.bimbingan-pkl.index')
                        : route('mahasiswa.bimbingan-pkl.dibatasi') }}"
                        class="nav-link BimbinganPkl">
                        <i class="bi bi-chat-left-text"></i>Bimbingan PKL
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.bimbingan-pkl.riwayat') }}" class="nav-link RiwayatPKL">
                        <i class="bi bi-clock-history"></i>Riwayat PKL
                    </a>
                </li>
                @if ($bimbingan)
                    <li class="nav-item">
                        <a href="{{ route('mahasiswa.bimbingan-pkl.fullbab') }}" class="nav-link FullBabPKL">
                            <i class="bi bi-journal-check"></i>Bimbingan Full BAB
                        </a>
                    </li>
                @endif
            @endif
        @endif

        @if ($bimbingan && !$aksesBimbingan)
            <li class="nav-item">
                <a href="{{ route('mahasiswa.bimbingan-pkl.fullbab') }}" class="nav-link FullBabPKL">
                    <i class="bi bi-journal-check"></i>Bimbingan Full BAB
                </a>
            </li>
        @endif

        @if ($bimbingan && $bimbingan->status_fb === 'setujui')
            <li class="nav-item">
                <a href="{{ route('mahasiswa.distribusi.index') }}" class="nav-link DistribusiPKL">
                    <i class="bi bi-send"></i>Distribusi Laporan
                </a>
            </li>
        @endif

        @if ($aksesPeriodeTa || $aksesManualTa)
            <li class="nav-item">
                <a href="{{ route('mahasiswa.syarat-ta.index') }}" class="nav-link SyaratTA">
                    <i class="bi bi-card-checklist"></i>Syarat TA
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('mahasiswa.pengajuan-ta.index') }}" class="nav-link PengajuanTA">
                    <i class="bi bi-file-earmark-plus"></i>Pengajuan TA
                </a>
            </li>
            @if ($aksesBimbinganTA || $aksesManualTa)
                <li class="nav-item">
                    <a href="{{ $pengajuanTAApproved && $pengajuanTAApproved->akses_bimbingan
                        ? route('mahasiswa.bimbingan-ta.index')
                        : route('mahasiswa.bimbingan-ta.dibatasi') }}"
                        class="nav-link BimbinganTA">
                        <i class="bi bi-chat-left-text"></i>Bimbingan TA
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('mahasiswa.bimbingan-ta.riwayat') }}" class="nav-link RiwayatTA">
                        <i class="bi bi-clock-history"></i>Riwayat TA
                    </a>
                </li>
            @endif
        @endif

        @if ($penilaianRevisi)
            <li class="nav-item">
                <a href="{{ route('mahasiswa.revisi-ta.index') }}" class="nav-link RevisiTA">
                    <i class="bi bi-pencil"></i>Revisi Sidang TA
                </a>
            </li>
        @endif
        @if ($wisudaSiap)
            <li class="nav-item">
                <a href="{{ route('mahasiswa.pendaftaran-wisuda.index') }}" class="nav-link PendaftaranWisuda">
                    <i class="bi bi-mortarboard"></i>Pendaftaran Wisuda
                </a>
            </li>
        @endif
    </ul>
</div>
