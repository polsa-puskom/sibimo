@extends($downloadMode ? 'content.kaprodi.surat_tugas.pdf_layout' : ($jenis === 'PKL' ? 'layout.kaprodi.pengajuan-pkl-kaprodi' : 'layout.kaprodi.pengajuan-ta-kaprodi'))

@section('content')
    @if (!$downloadMode)
    <div class="main-content" id="mainContent">
        <div class="preview-actions">
            <div class="dashboard-header mb-3">
                <h2>Pratinjau Surat Tugas {{ $jenis }}</h2>
                <p class="text-muted mb-0">Periksa isi surat sebelum meneruskan penugasan ke menu dosen pembimbing.</p>
            </div>

            @if ($pengajuan->surat_tugas_sent_at)
                <div class="alert alert-info">
                    Penugasan sudah dikirim. Nomor surat:
                    <strong>{{ $pengajuan->surat_tugas_nomor ?: 'belum tercatat' }}</strong>.
                    Tanggal surat: <strong>{{ $tanggalSurat }}</strong> (tanggal pengiriman oleh Kaprodi).
                    @if ($jenis === 'TA')
                        NIDN pembimbing TA juga belum tersedia pada data dosen.
                    @endif
                </div>
            @elseif ($jenis === 'TA')
                <div class="alert alert-warning">
                    NIDN pembimbing TA belum tersedia pada data dosen. Masukkan nomor surat resmi sebelum mengirim; tanggal surat akan mengikuti tanggal pengiriman oleh Kaprodi.
                </div>
            @else
                <div class="alert alert-info">
                    Masukkan nomor surat resmi sebelum mengirim. Tanggal surat akan mengikuti tanggal pengiriman oleh Kaprodi; pratinjau ini menampilkan mahasiswa yang dipilih pada daftar pengajuan.
                </div>
            @endif

            @if ($errors->has('surat_tugas_nomor'))
                <div class="alert alert-danger">{{ $errors->first('surat_tugas_nomor') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ $indexRoute }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak pratinjau
                </button>
                @if ($pengajuan->surat_tugas_sent_at)
                    <span class="badge bg-success align-content-center">
                        Sudah dikirim{{ $pengajuan->surat_tugas_nomor ? ' — No. ' . $pengajuan->surat_tugas_nomor : ' — nomor belum tercatat' }}
                    </span>
                    @if ($pengajuan->surat_tugas_nomor)
                        <form action="{{ $downloadRoute }}" method="POST" target="_blank">
                            @csrf
                            <button type="submit" class="btn btn-outline-success">
                                <i class="bi bi-download"></i> Unduh PDF
                            </button>
                        </form>
                    @else
                        <form action="{{ route($jenis === 'PKL' ? 'kaprodi.pengajuan-pkl.surat-tugas.set-nomor' : 'kaprodi.pengajuan-ta.surat-tugas.set-nomor', $pengajuan->getKey()) }}"
                            method="POST" class="d-flex flex-wrap align-items-end gap-2">
                            @csrf
                            @method('PUT')
                            <div>
                                <label for="suratNomorInput" class="form-label mb-1">Nomor Surat</label>
                                <input type="text" name="surat_tugas_nomor" id="suratNomorInput"
                                    class="form-control" maxlength="100" required
                                    value="{{ old('surat_tugas_nomor', $pengajuan->surat_tugas_nomor) }}"
                                    placeholder="Nomor surat sesuai pencatatan" autocomplete="off">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Nomor Surat
                            </button>
                        </form>
                    @endif
                @else
                    <form action="{{ $kirimRoute }}" method="POST"
                        class="d-flex flex-wrap align-items-end gap-2">
                        @csrf
                        <div>
                            <label for="suratNomorInput" class="form-label mb-1">Nomor Surat</label>
                            <input type="text" name="surat_tugas_nomor" id="suratNomorInput"
                                class="form-control" maxlength="100" required
                                value="{{ old('surat_tugas_nomor', $pengajuan->surat_tugas_nomor) }}"
                                placeholder="Nomor surat sesuai pencatatan" autocomplete="off">
                            <small class="text-muted">Masukkan nomor resmi sesuai pencatatan surat.</small>
                        </div>
                        <button type="submit" class="btn btn-outline-success"
                            formaction="{{ $downloadRoute }}" formmethod="POST" formtarget="_blank">
                            <i class="bi bi-download"></i> Unduh PDF
                        </button>
                        <button type="submit" class="btn btn-primary"
                            onclick="return confirm('Kirim penugasan ini ke menu dosen pembimbing?')">
                            <i class="bi bi-send"></i> Kirim ke Menu Dosen Pembimbing
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif

        <div class="surat-tugas-preview">
            <article class="surat-page">
                <img class="stationery" src="{{ $backgroundImage }}" alt="">
                <div class="page-content">
                <h1>SURAT TUGAS</h1>
                <p class="nomor-surat">No.
                    <span id="suratNomorPreview">{{ $pengajuan->surat_tugas_nomor ?: ($pengajuan->surat_tugas_sent_at ? '[Nomor belum tercatat]' : '[Nomor surat diisi sebelum pengiriman]') }}</span>
                </p>

                <p>Yang bertanda tangan di bawah ini:</p>
                <div class="identity">
                    <div><span>Nama</span><b>:</b> Supriono, S.E., M.Si., Ak., C.FA.</div>
                    <div><span>{{ $penandatanganIdLabel }}</span><b>:</b> {{ $penandatanganId }}</div>
                    <div><span>Jabatan</span><b>:</b> {{ $penandatanganJabatan }}</div>
                </div>

                @if ($jenis === 'PKL')
                    <p class="paragraph">
                        Berkaitan dengan Praktik Kerja Lapangan Tahun Akademik {{ $tahunAkademik }}, maka dengan ini kami memberikan tugas kepada:
                    </p>
                    <div class="identity">
                        <div><span>Nama</span><b>:</b> {{ $pengajuan->dosen->nama }}</div>
                        <div><span>{{ $pembimbingIdLabel }}</span><b>:</b> {{ $pembimbingId }}</div>
                        <div><span>Jabatan</span><b>:</b> Dosen Tetap Politeknik Sawunggalih Aji</div>
                    </div>
                    <p class="paragraph">
                        Untuk menjadi Dosen Pembimbing Laporan Praktik Kerja Lapangan (PKL) mahasiswa Tahun Akademik {{ $tahunAkademik }}:
                    </p>
                    <p class="paragraph">Dengan ketentuan sebagai berikut:</p>
                    <ol class="conditions">
                        <li>Pelaksanaan pembimbingan Laporan PKL mengacu pada Pedoman Penulisan sebagaimana yang sudah ditetapkan.</li>
                        <li>Selama membimbing Laporan PKL, Dosen harus mengindahkan dan menjunjung tinggi kaidah-kaidah maupun etika ilmiah dengan tetap mengedepankan aspek pelayanan optimal.</li>
                        <li>Dosen Pembimbing Laporan PKL memonitor pelaksanaan penulisan laporan dan mengarahkan mahasiswa yang dibimbing secara sistematis, terjadwal dan mengikuti prosedur PKL yang sudah ditetapkan.</li>
                        <li>Dosen Pembimbing Laporan PKL harus mendorong dan memotivasi mahasiswa untuk melakukan bimbingan secara tertib, rutin dan selesai tepat waktu.</li>
                    </ol>
                @else
                    <p class="paragraph">
                        Berkaitan dengan Tugas Akhir Mahasiswa Tahun Akademik {{ $tahunAkademik }}, maka dengan ini kami memberikan tugas kepada:
                    </p>
                    <div class="identity">
                        <div><span>Nama</span><b>:</b> {{ $pengajuan->dosen->nama }}</div>
                        <div><span>{{ $pembimbingIdLabel }}</span><b>:</b> {{ $pembimbingId }}</div>
                        <div><span>Jabatan</span><b>:</b> Dosen Politeknik Sawunggalih Aji</div>
                    </div>
                    <p class="paragraph">
                        Untuk menjadi Dosen Pembimbing Utama Laporan Tugas Akhir mahasiswa Tahun Akademik {{ $tahunAkademik }}:
                    </p>
                    <p class="paragraph">Dengan ketentuan sebagai berikut:</p>
                    <ol class="conditions">
                        <li>Pelaksanaan pembimbingan Tugas Akhir (TA) mengacu pada Pedoman Tugas Akhir Mahasiswa sebagaimana yang sudah ditetapkan.</li>
                        <li>Selama membimbing TA, Dosen harus mengindahkan dan menjunjung tinggi kaidah-kaidah maupun etika ilmiah dengan tetap mengedepankan aspek pelayanan optimal.</li>
                        <li>Dosen Pembimbing TA memonitor pelaksanaan penulisan laporan dan mengarahkan mahasiswa yang dibimbing secara sistematis, terjadwal dan mengikuti prosedur TA yang sudah ditetapkan.</li>
                        <li>Dosen Pembimbing TA harus mendorong dan memotivasi mahasiswa untuk melakukan bimbingan secara tertib, rutin dan selesai tepat waktu.</li>
                    </ol>
                @endif

                <p class="paragraph closing">
                    Demikian Surat Tugas ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
                </p>

                <div class="signature">
                    <p>Purworejo, {{ $tanggalSurat }}</p>
                    <p class="institution">POLITEKNIK SAWUNGGALIH AJI</p>
                    <div class="signature-art">
                        <img class="seal" src="{{ $sealImage }}" alt="Cap Politeknik Sawunggalih Aji">
                        <img class="autograph" src="{{ $signatureImage }}" alt="Tanda tangan direktur">
                    </div>
                    <p class="signer-name">Supriono, S.E., M.Si., Ak., C.FA.</p>
                    <p class="signer-title">{{ $jabatanTandaTangan }}</p>
                </div>
                </div>
            </article>

            <article class="surat-page student-list-page">
                <img class="stationery" src="{{ $backgroundImage }}" alt="">
                <div class="page-content">
                <h1>DAFTAR MAHASISWA BIMBINGAN {{ $jenis === 'PKL' ? 'PRAKTIK KERJA LAPANGAN' : 'TUGAS AKHIR' }}</h1>
                <p class="academic-year">TAHUN AKADEMIK {{ $tahunAkademik }}</p>

                <table class="student-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>{{ $pengajuan->mahasiswa->nim }}</td>
                            <td>{{ $pengajuan->mahasiswa->nama_mahasiswa }}</td>
                            <td>{{ $pengajuan->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="signature list-signature">
                    <p>Purworejo, {{ $tanggalSurat }}</p>
                    <p class="institution">POLITEKNIK SAWUNGGALIH AJI</p>
                    <div class="signature-art">
                        <img class="seal" src="{{ $sealImage }}" alt="Cap Politeknik Sawunggalih Aji">
                        <img class="autograph" src="{{ $signatureImage }}" alt="Tanda tangan direktur">
                    </div>
                    <p class="signer-name">Supriono, S.E., M.Si., Ak., C.FA.</p>
                    <p class="signer-title">{{ $jabatanTandaTangan }}</p>
                </div>
                </div>
            </article>
        </div>
    @if (!$downloadMode)
    </div>
    @endif

    <style>
        .surat-tugas-preview {
            overflow-x: auto;
            padding: 1rem 0;
            background: #e9ecef;
        }

        .surat-page {
            position: relative;
            box-sizing: border-box;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto 1rem;
            padding: 40mm 25mm 28mm;
            color: #111;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .18);
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.35;
        }

        .surat-page > .stationery {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            width: 100%;
            height: 100%;
        }

        .surat-page > .page-content {
            position: relative;
            z-index: 1;
        }

        .surat-page h1 {
            margin: 0;
            text-align: center;
            font-size: 12pt;
            font-weight: 700;
            text-decoration: underline;
        }

        .surat-page .nomor-surat,
        .surat-page .academic-year {
            margin: 0 0 1.3rem;
            text-align: center;
        }

        .surat-page p {
            margin-bottom: .6rem;
        }

        .surat-page .identity {
            margin: 0 0 .8rem 1.4rem;
        }

        .surat-page .identity div {
            display: grid;
            grid-template-columns: 31mm 4mm 1fr;
        }

        .surat-page .paragraph {
            margin: .8rem 0;
            text-align: justify;
            text-indent: 10mm;
        }

        .surat-page .conditions {
            margin: .5rem 0 1rem;
            padding-left: 9mm;
            text-align: justify;
        }

        .surat-page .conditions li {
            padding-left: 1mm;
            margin-bottom: .3rem;
        }

        .surat-page .closing {
            margin-top: 1rem;
        }

        .surat-page .signature {
            width: 72mm;
            margin: 1rem 0 0 auto;
            text-align: center;
        }

        .surat-page .signature .institution {
            margin: 0;
            font-weight: 700;
        }

        .signature-art {
            position: relative;
            height: 27mm;
        }

        .signature-art .seal {
            position: absolute;
            top: 0;
            left: 5mm;
            width: 26mm;
            height: 26mm;
            object-fit: contain;
        }

        .signature-art .autograph {
            position: absolute;
            top: 2mm;
            left: 19mm;
            z-index: 2;
            width: 38mm;
            height: 19mm;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .surat-page .signer-name {
            margin: 0;
            font-weight: 700;
            text-decoration: underline;
        }

        .surat-page .signer-title {
            margin: 0;
        }

        .student-list-page h1 {
            margin-bottom: .5rem;
        }

        .student-table {
            width: 100%;
            margin-top: 2rem;
            border-collapse: collapse;
            background: rgba(255, 255, 255, .86);
        }

        .student-table th,
        .student-table td {
            border: 1px solid #222;
            padding: .45rem;
        }

        .student-table th {
            text-align: center;
        }

        .student-list-page .list-signature {
            margin-top: 2rem;
        }

        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body * {
                visibility: hidden !important;
            }

            .surat-tugas-preview,
            .surat-tugas-preview * {
                visibility: visible !important;
            }

            .preview-actions {
                display: none !important;
            }

            .surat-tugas-preview {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                overflow: visible;
                padding: 0;
                background: none;
            }

            .surat-page {
                width: 210mm;
                height: 296mm;
                min-height: 296mm;
                margin: 0;
                box-shadow: none;
                break-after: auto;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

        }

        @media screen and (max-width: 850px) {
            .surat-page {
                width: 100%;
                min-height: 0;
                aspect-ratio: 210 / 297;
                padding: 19% 12% 13%;
                font-size: clamp(9px, 1.8vw, 11pt);
            }
        }

        @media print {
            .surat-page {
                width: 210mm;
                max-width: none;
                height: 296mm;
                min-height: 296mm;
                aspect-ratio: auto;
                padding: 40mm 25mm 18mm;
                font-size: 11pt;
            }

            .surat-page > .stationery {
                height: 297mm;
            }
        }
    </style>
    @if (!$downloadMode && !$pengajuan->surat_tugas_sent_at)
        <script>
            document.getElementById('suratNomorInput').addEventListener('input', function () {
                document.getElementById('suratNomorPreview').textContent =
                    this.value.trim() || '[Nomor surat diisi sebelum pengiriman]';
            });
        </script>
    @endif
@endsection
