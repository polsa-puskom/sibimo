<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Acara Ujian Akhir</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm 14mm;
        }

        body {
            margin: 0;
            color: #000;
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            line-height: 1.2;
        }

        .kop,
        .identitas,
        .nilai,
        .tanda-tangan {
            width: 100%;
            border-collapse: collapse;
        }

        .kop {
            margin-bottom: 10px;
        }

        .kop td {
            vertical-align: middle;
        }

        .kop-logo {
            width: 72px;
            text-align: center;
        }

        .kop-nama {
            width: 55%;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .kop-alamat {
            font-size: 8pt;
            line-height: 1.25;
        }

        h3 {
            margin: 8px 0;
            font-size: 14pt;
        }

        h4 {
            margin: 8px 0 4px;
        }

        p {
            margin: 6px 0;
        }

        .identitas {
            margin: 8px 0;
        }

        .identitas td {
            padding: 2px 3px;
            vertical-align: top;
        }

        .identitas .label {
            width: 120px;
        }

        .nilai {
            table-layout: fixed;
            margin: 6px 0;
            font-size: 9pt;
        }

        .nilai th,
        .nilai td {
            padding: 4px;
            border: 1px solid #000;
            overflow-wrap: break-word;
        }

        .nilai th {
            text-align: center;
        }

        .hasil,
        .tanda-tangan,
        .nilai tr {
            page-break-inside: avoid;
        }

        .hasil h3 {
            text-align: center;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .tanda-tangan {
            margin-top: 12px;
            text-align: center;
        }

        .tanda-tangan td {
            width: 50%;
            vertical-align: top;
        }

        .ruang-ttd {
            height: 48px;
        }
    </style>
</head>
<body>
    @php
        $penilaianAkhir = $sidang->penilaianSidang->firstWhere('nilai_akhir', '!=', null);
        $judulTA = $sidang->mahasiswa->pengajuanTA->last()->judul_laporan ?? '-';
    @endphp

    <table class="kop">
        <tr>
            <td class="kop-logo">
                <img src="{{ public_path('image/logo-polsa-bw.png') }}" width="58" height="58" alt="Logo POLSA">
            </td>
            <td class="kop-nama">
                POLITEKNIK<br>
                SAWUNGGALIH AJI
            </td>
            <td class="kop-alamat">
                Kampus: Jln. Wismaoji No 8<br>
                Kutoarjo–Purworejo<br>
                Jawa Tengah Indonesia 54212<br>
                Telp. +62 275 642468, 3140444<br>
                Fax. +62 275 642467<br>
                Website: www.polsa.ac.id
            </td>
        </tr>
    </table>

    <h3 style="text-align: center;">BERITA ACARA UJIAN AKHIR</h3>
    <p>
        Pada hari ini {{ $sidang->formatted_tanggal }} mulai dari pukul {{ $sidang->formatted_jam }}
        sampai dengan selesai di Ruang {{ $sidang->ruang->nama_ruang ?? '-' }} Ujian Akhir telah
        dilaksanakan ujian akhir atas mahasiswa sebagai berikut:
    </p>

    <table class="identitas">
        <tr>
            <td class="label">Nama</td>
            <td>: {{ $sidang->mahasiswa->nama_mahasiswa ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">NIM</td>
            <td>: {{ $sidang->mahasiswa->nim ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi</td>
            <td>: {{ $sidang->mahasiswa->prodi->nama_prodi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Judul Tugas Akhir</td>
            <td>: {{ $judulTA }}</td>
        </tr>
    </table>

    <h4>Tabel Penilaian</h4>
    <table class="nilai">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 28%;">Nama Dosen</th>
                <th style="width: 19%;">Total Bobot Nilai</th>
                <th colspan="2" style="width: 33%;">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $nomor = 1;
                $roles = ['ketua', 'penguji', 'pembimbing'];
            @endphp
            @foreach ($roles as $role)
                @foreach ($penilaians->where('peran', $role) as $penilaian)
                    @php
                        if ($role === 'pembimbing') {
                            $bobot = ($penilaian->kedisiplinan * 0.20)
                                + ($penilaian->etika * 0.20)
                                + ($penilaian->keuletan * 0.20)
                                + ($penilaian->penguasaan_materi * 0.40);
                        } else {
                            $bobot = ($penilaian->sistematika * 0.10)
                                + ($penilaian->penguasaan * 0.40)
                                + ($penilaian->kelayakan * 0.15)
                                + ($penilaian->tingkat_kesulitan * 0.20)
                                + ($penilaian->penyajian * 0.15);
                        }
                    @endphp
                    <tr>
                        <td>{{ $nomor }}</td>
                        <td>{{ ucfirst($penilaian->peran) }}</td>
                        <td>{{ $penilaian->dosen->nama ?? '-' }}</td>
                        <td>{{ number_format($bobot, 2) }}</td>
                        @if ($role === 'penguji')
                            <td></td>
                            <td>{{ $nomor }}</td>
                        @else
                            <td colspan="2">{{ $nomor }}</td>
                        @endif
                    </tr>
                    @php $nomor++ @endphp
                @endforeach
            @endforeach
            <tr>
                <td style="border-bottom: 0;"></td>
                <td colspan="5" style="border-bottom: 0;">
                    Total Nilai: {{ $penilaianAkhir->nilai_akhir ?? '-' }}
                </td>
            </tr>
            <tr>
                <td style="border-top: 0;"></td>
                <td colspan="5" style="border-top: 0;">
                    Nilai Huruf: {{ $penilaianAkhir->nilai_huruf ?? '-' }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="hasil">
        <p>Berdasarkan rapat Tim Ujian Akhir maka diputuskan:</p>
        <h3>
            {{ $penilaianAkhir->keterangan ?? '-' }}
            @if ($penilaianAkhir && $penilaianAkhir->keterangan === 'lulus')
                - {{ $penilaianAkhir->revisi ? 'Dengan Revisi' : 'Tanpa Revisi' }}
            @endif
        </h3>
    </div>

    <table class="tanda-tangan">
        <tr>
            <td>
                Mengetahui,<br>
                Wakil Direktur 1
                <div class="ruang-ttd"></div>
                <u>&nbsp;</u>
            </td>
            <td>
                POLITEKNIK SAWUNGGALIH AJI<br>
                Ketua Ujian
                <div class="ruang-ttd"></div>
                <u>&nbsp;</u>
            </td>
        </tr>
    </table>
</body>
</html>
