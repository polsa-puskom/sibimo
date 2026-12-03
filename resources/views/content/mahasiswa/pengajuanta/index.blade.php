@extends('layout.mahasiswa.pengajuan-ta-mahasiswa')
@section('content')
    <!-- Konten Utama -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Pengajuan TA</h2>
            <p class="text-muted">Kelola pengajuan Tugas Akhir Anda</p>
        </div>

        @if (!$hasBuktiPembayaran)
            <div class="alert alert-warning">
                Bukti pembayaran TA wajib diunggah sebelum mengirim pengajuan.
                <a href="{{ route('mahasiswa.bukti-pembayaran.index') }}">Unggah bukti pembayaran</a>.
            </div>
        @endif

        <div class="row">
            <!-- Kartu Status -->
            <div class="col-lg-8">
                <div class="dashboard-card-status fade-in">
                    <div class="card-header-custom">
                        <i class="bi bi-info-circle"></i> Status Pengajuan
                    </div>
                    <div class="card-body status-card">
                        <div class="status-content">
                            @if (!$pengajuanTA)
                                <div class="status-icon status-default mb-3">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <p class="mb-3 text-muted">Kamu belum mengajukan judul</p>
                                <button class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalPengajuanTA">Ajukan</button>
                            @else
                                @if ($pengajuanTA->status == 'pending')
                                    <div class="status-icon status-pending mb-3">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                    <p class="text-warning">Status pengajuan laporanmu saat ini <strong>Pending</strong>,
                                        Pengajuan TA kamu sedang menunggu persetujuan Kaprodi.</p>
                                    <span class="status-badge pending">Pending</span>
                                @elseif ($pengajuanTA->status == 'approved')
                                    <div class="status-icon status-approved mb-3">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <p class="text-success">
                                        Status pengajuan laporanmu telah <strong>disetujui</strong> oleh Kaprodi, dengan
                                        <strong>{{ $pengajuanTA->dosen->nama }}</strong> sebagai dosen pembimbing mu.
                                    </p>
                                    @if ($pengajuanTA->akses_bimbingan)
                                        <p class="text-success">
                                            Akademik telah membuka akses bimbingan kamu. Silakan lakukan bimbingan dengan
                                            dosen pembimbing.
                                        </p>
                                    @else
                                        <p class="text-success">
                                            Mohon tunggu sampai akademik membuka bimbinganmu.
                                        </p>
                                    @endif

                                    <span class="status-badge approved d-block mt-3">Disetujui</span>

                                    @if ($pengajuanTA->akses_bimbingan)
                                        <a href="{{ route('mahasiswa.bimbingan-ta.index') }}"
                                            class="btn btn-bimbingan mt-3">Masuk ke Halaman Bimbingan</a>
                                    @endif
                                @elseif ($pengajuanTA->status == 'rejected')
                                    <div class="status-icon status-rejected mb-3">
                                        <i class="bi bi-x-circle"></i>
                                    </div>
                                    <p class="text-danger">Status pengajuan laporanmu <strong>ditolak</strong> oleh Kaprodi,
                                        dengan alasan "<strong>{{ $pengajuanTA->alasan_reject }}</strong>"</p>
                                    <div class="mt-3">
                                        <span class="status-badge rejected">Ditolak</span>
                                        <div class="mt-3">
                                            <button class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalPengajuanTA">
                                                Ajukan Ulang
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Panduan & Jadwal -->
            <div class="col-lg-4">
                <div class="dashboard-card-panduan">
                    <div class="card-header-panduan">
                        <i class="bi bi-info-circle"></i> Syarat Pengajuan
                    </div>
                    <div class="card-body-syarat">
                        <ul class="mt-3">
                            <li>Mahasiswa minimal semester 5</li>
                            <li>Telah menyelesaikan minimal 100 SKS</li>
                            <li>IPK minimal 3.00</li>
                            <li>sndfsnjdfjsdf</li>
                            <li>sjfnjsnjfsdf</li>
                        </ul>
                    </div>

                </div>

                <div class="dashboard-card-panduan">
                    <div class="card-header-panduan">
                        <i class="bi bi-info-circle"></i> Proses Pengajuan
                    </div>
                    <div class="card-body-proses">
                        <ol class="mt-3">
                            <li>Lengkapi formulir pengajuan</li>
                            <li>Ajukan formulir</li>
                            <li>Tunggu verifikasi dari jurusan</li>
                            <li>Proses persetujuan (3-5 hari kerja)</li>
                            <li>fjsdnfsdff</li>
                            <li>jsdfajf</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pengajuan PKL -->
    <div class="modal fade" id="modalPengajuanTA" tabindex="-1" aria-labelledby="modalPengajuanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPengajuanLabel">Form Pengajuan PKL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" action="{{ route('mahasiswa.pengajuan-ta.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul_laporan" class="form-label">Judul Laporan</label>
                            <input type="text" class="form-control" id="judul_laporan" name="judul_laporan" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_dosen" class="form-label">Pilih Dosen Pembimbing</label>
                            <select name="id_dosen" class="form-select" id="select-dosen" style="width: 100%" required>
                                <option value="" selected disabled>Pilih Dosen</option>
                                @foreach ($dosen as $d)
                                    <option value="{{ $d->id_dosen }}">{{ $d->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary-custom">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#select-dosen').select2({
                placeholder: 'Cari atau pilih dosen...',
                allowClear: true,
                dropdownParent: $('#modalPengajuanTA')
            });
        });
    </script>
@endsection
