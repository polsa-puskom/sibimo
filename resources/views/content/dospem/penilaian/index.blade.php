<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Penilaian Sidang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --light-bg: #f8f9fa;
            --card-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #343a40;
        }

        .container {
            max-width: 800px;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
        }

        .card {
            border-radius: 12px;
            border: none;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #eaeff5;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 12px 12px 0 0 !important;
        }

        .card-body {
            padding: 1.5rem;
        }

        .role-badge {
            background: linear-gradient(to right, #4cc9f0, #4361ee);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.2);
        }

        .btn-submit {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
        }

        .info-box {
            background-color: #eaf6ff;
            border-left: 4px solid var(--primary);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .student-info {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .student-info p {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .student-info strong {
            color: #495057;
            display: block;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .criteria-list {
            padding-left: 1.2rem;
        }

        .criteria-list li {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        @media (max-width: 576px) {
            .header {
                padding: 1rem;
            }

            .card-body {
                padding: 1.25rem;
            }

            .student-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    @php
        $nilai_akhir = $hasilFinal['nilai_akhir'] ?? null;
        $nilai_huruf = $hasilFinal['nilai_huruf'] ?? null;
        $keterangan = $hasilFinal['keterangan'] ?? null;
        $nilaiRevisi = old('revisi', $penilaian->revisi ?? null);
        $nilaiRevisiJudul = old('revisi_judul', $penilaian->revisi_judul ?? null);
        $judulBaru = old('judul_baru', $penilaian->judul_baru ?? '');
        $batasRevisi = old('batas_revisi', optional(optional($penilaian)->batas_revisi)->format('Y-m-d\TH:i'));
        $nilaiRekomendasiUjianUlang = old(
            'rekomendasi_ujian_ulang',
            $penilaian->rekomendasi_ujian_ulang ?? null
        );
    @endphp
    @if ($sidang->status === 'selesai' || $sidang->status === 'belum_dijadwalkan')
        <div class="alert alert-info text-center">
            <i class="fas fa-lock me-2"></i>
            <p>Sidang ini telah diselesaikan. Penilaian tidak dapat dilakukan lagi. Silahkan kembali ke dashboard </p>
            <a href="{{ route('dospem.dashboard.index') }}" class="btn btn-sm btn-success px-5 py-3">Dashboard</a>
        </div>
    @else
        <div class="container my-5">
            <div class="header text-center">
                <h2 class="mb-3"><i class="fas fa-file-alt me-2"></i>Form Penilaian Sidang</h2>
                <p class="mb-0">Sistem Penilaian Tugas Akhir Mahasiswa</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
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

            @if ($perluKeputusanKetua && $peran === 'ketua')
                <div class="card border-warning">
                    <div class="card-header bg-warning-subtle">
                        <i class="fas fa-scale-balanced me-2"></i>Keputusan Akhir Ketua Sidang
                    </div>
                    <div class="card-body">
                        <p>Keputusan para dosen berbeda. Tetapkan apakah mahasiswa harus mengikuti ujian ulang.</p>
                        <div class="row mb-3">
                            @foreach (['pembimbing' => 'Pembimbing', 'penguji' => 'Penguji', 'ketua' => 'Ketua Sidang'] as $role => $label)
                                @php
                                    $rekomendasi = $penilaianList->firstWhere('peran', $role)?->rekomendasi_ujian_ulang;
                                @endphp
                                <div class="col-md-4">
                                    <strong>{{ $label }}:</strong>
                                    {{ $rekomendasi === null ? 'Belum mengirim' : ($rekomendasi ? 'Ujian Ulang' : 'Lulus') }}
                                </div>
                            @endforeach
                        </div>
                        <form action="{{ route('dospem.ujian-ta.store', $sidang->id_sidang) }}" method="POST">
                            @csrf
                            <input type="hidden" name="simpan_keputusan_ujian_ulang" value="1">
                            <div class="mb-3">
                                <label class="form-label">Keputusan akhir</label>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input type="radio" name="keputusan_ujian_ulang" class="form-check-input"
                                            value="1" required id="keputusanUjianUlangYa"
                                            {{ old('keputusan_ujian_ulang', $penilaian?->keputusan_ujian_ulang) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="keputusanUjianUlangYa">Ujian Ulang</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="radio" name="keputusan_ujian_ulang" class="form-check-input"
                                            value="0" required id="keputusanUjianUlangTidak"
                                            {{ $penilaian?->keputusan_ujian_ulang !== null && old('keputusan_ujian_ulang', $penilaian->keputusan_ujian_ulang) == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="keputusanUjianUlangTidak">Lulus</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning">Simpan Keputusan Akhir</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Data Mahasiswa --}}
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-graduate me-2"></i>Data Mahasiswa
                </div>
                <div class="card-body">
                    <div class="student-info">
                        <div>
                            <strong>Nama</strong>
                            <p>{{ $sidang->mahasiswa->nama_mahasiswa }}</p>
                        </div>
                        <div>
                            <strong>NIM</strong>
                            <p>{{ $sidang->mahasiswa->nim }}</p>
                        </div>
                        <div>
                            <strong>Program Studi</strong>
                            <p>{{ $sidang->mahasiswa->prodi->nama_prodi ?? '-' }}</p>
                        </div>
                        <div>
                            <strong>Judul Laporan</strong>
                            <p>{{ $sidang->mahasiswa->pengajuanTA->last()->judul_laporan ?? '-' }}</p>

                        </div>
                    </div>
                </div>
            </div>



            {{-- Notifikasi sudah isi --}}
            @if ($sudahMenilai)
                <div class="alert alert-success d-flex align-items-center">
                    <i class="fas fa-check-circle fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Penilaian Terkirim!</h5>
                        <p class="mb-0">Anda sudah mengisi penilaian sidang ini. Terima kasih.</p>
                        <a href="{{ route('dospem.dashboard.index') }}" class="btn btn-success mt-3">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-clipboard-check me-2"></i>Form Penilaian
                        </div>
                        <div class="role-badge">
                            <i class="fas fa-user-tie me-1"></i>{{ ucfirst($peran) }}
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Info peran --}}
                        @if ($peran == 'ketua')
                            <div class="info-box">
                                <i class="fas fa-info-circle me-2"></i>
                                @if ($perluPilihRevisiJudul || $perluIsiJudulBaru)
                                    Semua dosen sudah menilai. Lengkapi keputusan revisi judul sebelum sidang
                                    diselesaikan.
                                @elseif ($perluPilihRevisi)
                                    Semua dosen sudah menilai. Periksa kembali penilaian dan pilih status revisi agar
                                    hasil akhir dapat disimpan.
                                @elseif ($perluAturBatasRevisi)
                                    Semua dosen sudah menilai. Tentukan batas tanggal dan waktu revisi sebelum sidang
                                    diselesaikan.
                                @else
                                    Anda berperan sebagai <strong>Ketua Sidang</strong>. Pastikan seluruh dosen penguji dan
                                    pembimbing telah mengisi penilaian sebelum menyelesaikan sidang.
                                @endif
                            </div>
                        @else
                            <div class="info-box">
                                <i class="fas fa-info-circle me-2"></i>
                                Anda berperan sebagai <strong>{{ ucfirst($peran) }}</strong>. Silakan isi form penilaian
                                di bawah ini.
                            </div>
                        @endif

                        <form action="{{ route('dospem.ujian-ta.store', $sidang->id_sidang) }}" method="POST">
                            @csrf

                            @if ($peran == 'pembimbing')
                                <h5 class="mb-4"><i class="fas fa-list-check me-2"></i>Aspek Penilaian</h5>
                                <p>Kedisiplinan, Etika, Keuletan, dan Penguasaan Materi.</p>

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Kedisiplinan (20%)</label>
                                        <input type="number" name="kedisiplinan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('kedisiplinan', $penilaian->kedisiplinan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Etika (20%)</label>
                                        <input type="number" name="etika" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('etika', $penilaian->etika ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Keuletan (20%)</label>
                                        <input type="number" name="keuletan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('keuletan', $penilaian->keuletan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penguasaan Materi (40%)</label>
                                        <input type="number" name="penguasaan_materi" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('penguasaan_materi', $penilaian->penguasaan_materi ?? '') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="catatan_pembimbing" class="form-label">Uraian Revisi untuk Mahasiswa</label>
                                        <textarea name="catatan_pembimbing" id="catatan_pembimbing" class="form-control" rows="3"
                                            placeholder="Tuliskan bagian yang perlu diperbaiki...">{{ old('catatan_pembimbing', $penilaian->catatan_pembimbing ?? '') }}</textarea>
                                    </div>
                                </div>
                            @elseif($peran == 'ketua')
                                <h5 class="mb-4"><i class="fas fa-list-check me-2"></i>Aspek Penilaian</h5>
                                <p>Sistematika, Penguasaan, Kelayakan, Tingkat Kesulitan, Penyajian. Tentukan juga
                                    status revisi.</p>

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sistematika (10%)</label>
                                        <input type="number" name="sistematika" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('sistematika', $penilaian->sistematika ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penguasaan (40%)</label>
                                        <input type="number" name="penguasaan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('penguasaan', $penilaian->penguasaan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Kelayakan (15%)</label>
                                        <input type="number" name="kelayakan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('kelayakan', $penilaian->kelayakan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tingkat Kesulitan (20%)</label>
                                        <input type="number" name="tingkat_kesulitan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('tingkat_kesulitan', $penilaian->tingkat_kesulitan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penyajian (15%)</label>
                                        <input type="number" name="penyajian" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('penyajian', $penilaian->penyajian ?? '') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="catatan_ketua" class="form-label">Catatan</label>
                                        <textarea name="catatan_ketua" id="catatan_ketua" class="form-control" rows="3"
                                            placeholder="Tulis catatan untuk mahasiswa...">{{ old('catatan_ketua', $penilaian->catatan_ketua ?? '') }}</textarea>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Revisi Judul Tugas Akhir?</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input
                                                type="radio"
                                                name="revisi_judul"
                                                class="form-check-input"
                                                value="1"
                                                required
                                                id="revisiJudulYa"
                                                {{ $nilaiRevisiJudul == 1 ? 'checked' : '' }}
                                            >
                                            <label class="form-check-label" for="revisiJudulYa">Ya</label>
                                        </div>
                                        <div class="form-check">
                                            <input
                                                type="radio"
                                                name="revisi_judul"
                                                class="form-check-input"
                                                value="0"
                                                required
                                                id="revisiJudulTidak"
                                                {{ $nilaiRevisiJudul !== null && $nilaiRevisiJudul == 0 ? 'checked' : '' }}
                                            >
                                            <label class="form-check-label" for="revisiJudulTidak">Tidak</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4" id="judulBaruContainer">
                                    <label for="judul_baru" class="form-label">Judul Tugas Akhir Baru</label>
                                    <input
                                        type="text"
                                        name="judul_baru"
                                        id="judul_baru"
                                        class="form-control"
                                        maxlength="255"
                                        value="{{ $judulBaru }}"
                                        placeholder="Masukkan judul Tugas Akhir yang telah direvisi"
                                    >
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Status Revisi</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input type="radio" name="revisi" class="form-check-input"
                                                value="1" required id="revisiYa"
                                                {{ $nilaiRevisi == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="revisiYa">Dengan Revisi</label>
                                        </div>
                                        <div class="form-check">
                                            <input type="radio" name="revisi" class="form-check-input"
                                                value="0" required id="revisiTidak"
                                                {{ $nilaiRevisi !== null && $nilaiRevisi == 0 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="revisiTidak">Tanpa Revisi</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4" id="batasRevisiContainer">
                                    <label for="batas_revisi" class="form-label">Batas Waktu Revisi</label>
                                    <input type="datetime-local" name="batas_revisi" id="batas_revisi"
                                        class="form-control" min="{{ now()->format('Y-m-d\TH:i') }}"
                                        value="{{ $batasRevisi }}">
                                    <small class="text-muted">Mahasiswa tidak dapat mengunggah revisi setelah waktu ini.</small>
                                </div>
                            @elseif($peran == 'penguji')
                                <h5 class="mb-4"><i class="fas fa-list-check me-2"></i>Aspek Penilaian</h5>
                                <p>Berikut adalah rincian kriteria penilaian:</p>
                                <ul class="criteria-list">
                                    <li><strong>Sistematika (10%)</strong> - Kesesuaian dengan buku panduan</li>
                                    <li><strong>Penguasaan (40%)</strong> - Kemampuan menjawab pertanyaan dan pemahaman
                                        materi</li>
                                    <li><strong>Kelayakan (15%)</strong> - Kelayakan metode dan implementasi</li>
                                    <li><strong>Tingkat Kesulitan (20%)</strong> - Kompleksitas tugas akhir</li>
                                    <li><strong>Penyajian (15%)</strong> - Kemampuan presentasi dan media</li>
                                </ul>

                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Sistematika</label>
                                        <input type="number" name="sistematika" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('sistematika', $penilaian->sistematika ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penguasaan</label>
                                        <input type="number" name="penguasaan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('penguasaan', $penilaian->penguasaan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Kelayakan</label>
                                        <input type="number" name="kelayakan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('kelayakan', $penilaian->kelayakan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tingkat Kesulitan</label>
                                        <input type="number" name="tingkat_kesulitan" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('tingkat_kesulitan', $penilaian->tingkat_kesulitan ?? '') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penyajian</label>
                                        <input type="number" name="penyajian" class="form-control" required
                                            min="0" max="100" placeholder="0-100"
                                            value="{{ old('penyajian', $penilaian->penyajian ?? '') }}">
                                    </div>
                                    <div class="col-md-12">
                                        <label for="catatan_penguji" class="form-label">Catatan Penguji</label>
                                        <textarea name="catatan_penguji" id="catatan_penguji" class="form-control" rows="3"
                                            placeholder="Tulis catatan untuk mahasiswa..."></textarea>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-4">
                                <label class="form-label">Rekomendasi Keputusan Sidang</label>
                                <p class="text-muted">
                                    Setiap dosen wajib mengirim keputusan Lulus atau Ujian Ulang. Jika rekomendasi berbeda,
                                    Ketua Sidang menetapkan hasil akhir. Jika semua memilih Lulus, hasil skala nilai tetap berlaku.
                                </p>
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input type="radio" name="rekomendasi_ujian_ulang" class="form-check-input"
                                            value="1" required id="rekomendasiUjianUlangYa"
                                            {{ $nilaiRekomendasiUjianUlang !== null && $nilaiRekomendasiUjianUlang == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rekomendasiUjianUlangYa">Ujian Ulang</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="radio" name="rekomendasi_ujian_ulang" class="form-check-input"
                                            value="0" required id="rekomendasiUjianUlangTidak"
                                            {{ $nilaiRekomendasiUjianUlang !== null && $nilaiRekomendasiUjianUlang == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="rekomendasiUjianUlangTidak">Lulus</label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>
                                {{ $penilaian ? 'Perbarui Penilaian' : 'Kirim Penilaian' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Tombol Selesaikan Sidang --}}
            @if ($peran == 'ketua')
                {{-- Rekapitulasi Hasil Sidang --}}
                @if (isset($nilai_akhir))
                    {{-- Hanya tampilkan jika nilai sudah tersedia --}}
                    <div class="card mb-4">
                        <div class="card-header bg-secondary text-white">
                            <i class="fas fa-award me-2"></i>Rekapitulasi Hasil Sidang
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4 mb-3">
                                    <h6>Nilai Akhir</h6>
                                    <p class="fs-4 fw-bold text-primary">{{ number_format($nilai_akhir, 2) }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h6>Nilai Huruf</h6>
                                    <p class="fs-4 fw-bold text-success">{{ $nilai_huruf }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <h6>Keterangan</h6>
                                    <p class="fs-5">{{ $keterangan ? ucwords($keterangan) : '-' }}</p>
                                </div>
                            </div>
                            <p class="mb-0 text-center">
                                <strong>Keputusan sidang:</strong>
                                {{ $keputusanAkhir ? ucwords($keputusanAkhir) : 'Menunggu keputusan seluruh dosen' }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Tombol Selesaikan Sidang --}}
                <div class="text-center mt-4">
                    <form action="{{ route('dospem.ujian-ta.selesaikan', $sidang->id_sidang) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-lg btn-danger px-5 py-3"
                            {{ $bolehSelesaikan ? '' : 'disabled' }}>
                            <i class="fas fa-lock me-2"></i>Selesaikan Sidang
                        </button>
                    </form>
                    <p class="{{ $bolehSelesaikan ? 'text-muted' : 'text-danger' }} mt-3">
                        <i class="fas fa-info-circle me-1"></i>
                        {{ $bolehSelesaikan ? 'Semua syarat terpenuhi. Sidang dapat diselesaikan.' : $alasanBelumSelesai }}
                    </p>
                </div>

            @endif
        </div>
    @endif



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const revisiFields = document.querySelectorAll('input[name="revisi"]');
        const batasRevisiContainer = document.getElementById('batasRevisiContainer');
        const batasRevisiInput = document.getElementById('batas_revisi');
        const revisiJudulFields = document.querySelectorAll('input[name="revisi_judul"]');
        const judulBaruContainer = document.getElementById('judulBaruContainer');
        const judulBaruInput = document.getElementById('judul_baru');

        if (batasRevisiContainer && batasRevisiInput) {
            const updateBatasRevisiVisibility = () => {
                const needsRevision = document.querySelector('input[name="revisi"]:checked')?.value === '1';
                batasRevisiContainer.classList.toggle('d-none', !needsRevision);
                batasRevisiInput.required = needsRevision;
            };

            revisiFields.forEach((field) => field.addEventListener('change', updateBatasRevisiVisibility));
            updateBatasRevisiVisibility();
        }

        if (judulBaruContainer && judulBaruInput) {
            const updateJudulVisibility = () => {
                const revisiJudul = document.querySelector('input[name="revisi_judul"]:checked')?.value === '1';
                judulBaruContainer.classList.toggle('d-none', !revisiJudul);
                judulBaruInput.required = revisiJudul;
            };

            revisiJudulFields.forEach((field) => field.addEventListener('change', updateJudulVisibility));
            updateJudulVisibility();
        }
    </script>
</body>

</html>
