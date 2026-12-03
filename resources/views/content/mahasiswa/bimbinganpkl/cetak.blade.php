<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            font-size: 10pt;
        }
        
        /* HEADER (KOP) */
        .kop table {
            border: none !important; /* Hilangkan border di tabel kop */
        }
        .kop table td {
            border: none !important; /* Hilangkan border di sel tabel kop */
        }
        
        /* BAGIAN UTAMA */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1px solid black; /* Tambahkan border ke tabel umum */
        }
        th, td {
            border: 1px solid black; /* Border untuk sel tabel */
            padding: 4px;
        }

        /* TABEL BIMBINGAN - RATA KIRI */
        .informasi table,
        .riwayat table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .informasi table th{
            text-align: left;
        },
        .informasi table td{
            text-align: left;
        },
        .riwayat table th {
            text-align: center;
        }
        .riwayat table td {
            text-align: left; /* Rata kiri untuk semua konten tabel */
            padding: 4px;
            border: 1px solid black;
        }
        
        /* TANDA TANGAN (TTD) */
        .ttd table {
            border: none !important; /* Hilangkan border di tabel ttd */
        }
        .ttd table td {
            border: none !important; /* Hilangkan border di sel tabel ttd */
        }

        /* Gaya lainnya tetap sama */
        .kop {
            text-align: center;
            margin-bottom: 5px;
        }
        .kop h1 {
            font-size: 12pt;
            letter-spacing: 2px;
            font-weight: normal;
            margin: 0;
            line-height: 1;
        }
        .kop h2 {
            font-size: 14pt;
            font-weight: bold;
            margin: 0;
            line-height: 1;
        }
        .kop p {
            font-size: 9pt;
            margin-top: 5px;
        }
        .line {
            border-top: 4px solid black;
            margin-top: 5px;
            margin-bottom: 10px;
        }
        .ttd {
            width: 100%;
            margin-top: 40px;
            text-align: center;
        }
        .qr {
            margin-bottom: 5px;
            position: absolute; left: 50px; bottom: 100px;
        }
        .qr img {
            display: block !important;
            margin: 0 auto !important;
            border: 1px solid #ddd !important;
            padding: 5px !important;
            background: white !important;
        }

        /* Force SVG rendering */
        svg {
            transform: scale(1) !important;
            overflow: visible !important;
        }
    </style>

</head>
<body>

<div class="kop">
    <table>
        <tr>
            <td width="10">
                <img src="{{ public_path('image/logo-polsa-bw.png') }}" width="70" height="70">
            </td>
            <td style="text-align: left;">
                <h1 style="font-weight: normal; letter-spacing: 3px;">POLITEKNIK</h1>
                <h2 style="font-weight: bold;">SAWUNGGALIH AJI</h2>
                <p>Jl. Wismoaji 08 Kutoarjo, Telp (0275) 642466, Fax. (0275) 642467, Email : info@polsa.ac.id</p>
            </td>
        </tr>
    </table>
</div>

<div class="line"></div>

<h3 style="text-align: center; margin-bottom: 20px;">LEMBAR BIMBINGAN PKL</h3>

{{-- Tabel Informasi --}}
<div class="informasi">
    @php
        use App\Models\KontrolBimbingan;

        // Ambil periode aktif berdasarkan tipe (misalnya PKL)
        $periodeAktif = KontrolBimbingan::where('Jenis_bimbingan', 'pkl')
            ->where('status_akses', true)
            ->latest()
            ->first();
    @endphp
    <table>
        <tr>
            <th>Nama Mahasiswa</th>
            <td>{{ $mahasiswa->nama_mahasiswa }}</td>
        </tr>
        <tr>
            <th>NIM</th>
            <td>{{ $mahasiswa->nim }}</td>
        </tr>
        <tr>
            <th>Program Studi</th>
            <td>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Judul PKL</th>
            <td>{{ $pengajuan->judul_laporan }}</td>
        </tr>
        <tr>
            <th>Dosen Pembimbing</th>
            <td>{{ $pengajuan->dosen->nama ?? '-' }}</td>
        </tr>
        <tr>
            <th>Periode Bimbingan</th>
            <td>
                {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_mulai)->format('d M Y') : '-' }} s/d 
                {{ $periodeAktif ? \Carbon\Carbon::parse($periodeAktif->tanggal_selesai)->format('d M Y') : '-' }}
            </td>
        </tr>
    </table>
</div>

<h4 style="text-align: center; margin-bottom: 20px;">Catatan Bimbingan</h4>

{{-- Riwayat Bimbingan --}}
<div class="riwayat">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Materi</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($riwayat as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_bimbingan)->format('d/m/Y') }}</td>
                <td>{{ $item->materi }}</td>
                <td>{{ ucfirst($item->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Belum ada riwayat bimbingan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<p style="margin-top: 20px;">
    @if ($bimbinganSelesai && $fullbab)
        Dengan ini dinyatakan bimbingan Laporan Praktik Kerja Lapangan telah selesai dan mahasiswa diperbolehkan mengambil mata kuliah Tugas Akhir.
    @elseif ($bimbinganSelesai)
        Bimbingan PKL telah diselesaikan oleh dosen pembimbing. Persetujuan Full BAB dari Kaprodi belum diterbitkan.
    @else
        Lembar ini memuat riwayat bimbingan Praktik Kerja Lapangan yang telah mendapat persetujuan dosen pembimbing.
    @endif
</p>

{{-- Tanda Tangan --}}
<div class="ttd">
    <table style="margin-top: 20px;">
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top; position: relative;">
                <div style="margin-bottom: 15px;">
                    @if ($fullbab)
                        Purworejo, {{ optional($fullbab)->waktu_selesai_kaprodi ? \Carbon\Carbon::parse($fullbab->waktu_selesai_kaprodi)->translatedFormat('d F Y') : '-' }}<br>
                        Kaprodi<br><br>
                    @else
                        Full BAB Kaprodi<br>
                        Belum disetujui<br><br>
                    @endif
                </div>
                
                <!-- QR Kaprodi -->
                <div style="position: absolute; left: 50%; transform: translateX(-50%); width: 100px;">
                    {{-- <img src="{{ $qrKaprodi }}" style="width: 100%; height: auto; border: 1px solid #ccc;"> --}}
                    <br><br><br>
                    <p style="margin: 5px 0 0 0; font-weight: bold;">
                        {{ $fullbab ? ($kaprodi->nama ?? '-') : '-' }}
                    </p>
                </div>
            </td>

            <td style="width: 50%; text-align: center; vertical-align: top; position: relative;">
                <div style="margin-bottom: 15px;">
                    Purworejo, {{ optional($bimbingan->last())->tanggal_bimbingan ? \Carbon\Carbon::parse($bimbingan->last()->tanggal_bimbingan)->translatedFormat('d F Y') : '-' }}<br>
                    Dosen Pembimbing<br><br>
                </div>
                
                <!-- QR Dospem -->
                <div style="position: absolute; left: 50%; transform: translateX(-50%); width: 100px;">
                        {{-- <img src="{{ $qrDospem }}" style="width: 100%; height: auto; border: 1px solid #ccc;"> --}}
                        <br><br><br>
                        <p style="margin: 5px 0 0 0; font-weight: bold;">
                            {{ $dospem->nama }}
                        </p>

                </div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
