@extends('layout.mahasiswa.pengajuan-pkl-mahasiswa')
@section('content')
    <!-- Konten Utama -->
    <div class="main-content" id="mainContent">
        <div class="dashboard-header mb-30">
            <h2>Pengajuan PKL</h2>
            <p class="text-muted">Kelola pengajuan Praktek Kerja Lapangan Anda</p>
        </div>

        @if (!$hasBuktiPembayaran)
            <div class="alert alert-warning">
                Bukti pembayaran PKL wajib diunggah sebelum mengirim pengajuan.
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

                            @if (!$pengajuan)
                                <div class="status-icon status-default mb-3">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <p class="mb-3 text-muted">Kamu belum mengajukan judul</p>
                                <button class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#modalPengajuan">Ajukan</button>
                            @else
                                @if ($pengajuan->status == 'pending')
                                    <div class="status-icon status-pending mb-3">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                    <p class="text-warning">Status pengajuan laporanmu saat ini <strong>Pending</strong>,
                                        Pengajuan PKL kamu sedang menunggu persetujuan Kaprodi.</p>
                                    <span class="status-badge pending">Pending</span>
                                @elseif ($pengajuan->status == 'approved')
                                    <div class="status-icon status-approved mb-3">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <p class="text-success">
                                        Status pengajuan laporanmu telah <strong>disetujui</strong> oleh Kaprodi, dengan
                                        <strong>{{ $pengajuan->dosen->nama }}</strong> sebagai dosen pembimbing mu.
                                    </p>
                                    @if ($pengajuan->akses_bimbingan)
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

                                    @if ($pengajuan->akses_bimbingan)
                                        <a href="{{ route('mahasiswa.bimbingan-pkl.index') }}"
                                            class="btn btn-bimbingan mt-3">Masuk ke Halaman Bimbingan</a>

                                        <!-- Tombol untuk membuka modal edit judul -->
                                        {{-- <button class="btn btn-outline-warning mt-2" data-bs-toggle="modal"
                                            data-bs-target="#modalEditJudul">
                                            <i class="bi bi-pencil-square"></i> Ubah Judul Laporan
                                        </button> --}}
                                    @endif
                                @elseif ($pengajuan->status == 'rejected')
                                    <div class="status-icon status-rejected mb-3">
                                        <i class="bi bi-pencil-square"></i>
                                    </div>
                                    <p class="text-warning">Pengajuan laporanmu perlu direvisi oleh Kaprodi. Alasan revisi:
                                        "<strong>{{ $pengajuan->alasan_reject }}</strong>"</p>
                                    <div class="mt-3">
                                        <span class="status-badge rejected">Perlu Revisi</span>
                                        <div class="mt-3">
                                            <button class="btn btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#modalPengajuan">Ajukan Ulang</button>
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
    <div class="modal fade" id="modalPengajuan" tabindex="-1" aria-labelledby="modalPengajuanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPengajuanLabel">Form Pengajuan PKL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form method="POST" action="{{ route('mahasiswa.pengajuan-pkl.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul_laporan" class="form-label">Judul Laporan</label>
                            <input type="text" class="form-control" id="judul_laporan" name="judul_laporan" required>
                        </div>
                        <div class="mb-3">
                            <label for="tempat_pkl" class="form-label">Tempat PKL</label>
                            <input type="text" class="form-control" id="tempat_pkl" name="tempat_pkl" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat_pkl" class="form-label">Alamat Tempat PKL</label>
                            <textarea class="form-control" id="alamat_pkl" name="alamat_pkl" rows="2" required></textarea>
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

    <!-- Modal Ubah Judul Laporan -->
    {{-- <div class="modal fade" id="modalEditJudul" tabindex="-1" aria-labelledby="modalEditJudulLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('mahasiswa.pengajuan-pkl.updateJudul', $pengajuan->id_pengajuanpkl) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalEditJudulLabel">Ubah Judul Laporan PKL</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Peringatan -->
                        <div class="alert alert-warning d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            Harap konsultasikan perubahan judul dengan dosen pembimbing sebelum melakukan penggantian.
                        </div>

                        <!-- Input Judul Baru -->
                        <div class="mb-3">
                            <label for="judul_laporan_baru" class="form-label">Judul Laporan Baru</label>
                            <input type="text" name="judul_laporan" class="form-control" id="judul_laporan_baru"
                                value="{{ $pengajuan->judul_laporan }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div> --}}


    <!-- JS: Select2, Bootstrap, dll -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('sidenav/main.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#select-dosen').select2({
                placeholder: 'Cari atau pilih dosen...',
                allowClear: true,
                dropdownParent: $('#modalPengajuan')
            });
        });
    </script>

@endsection
