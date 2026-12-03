<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Ujian Tugas Akhir</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', serif;
        }
        
        body {
            background-color: #f5f5f5;
            padding: 20px;
            color: #000;
            font-size: 14px;
            line-height: 1.6;
        }
        
        /* .kop table {
            border: none !important; 
        }
        .kop table td {
            border: none !important; 
        }
         */
        /* Header Styles */
        /* Tambahan dan revisi khusus untuk header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #000;
        }

        .logo-and-name {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            flex-shrink: 0;
        }

        .university-names {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.2;
        }

        .institution-name {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
            letter-spacing: 7px; /* spacing antar huruf POLITEKNIK */
        }

        .institution-subname {
            font-size: 20px;
            font-weight: bold;
            color: #000;
            text-transform: uppercase;
        }


        .address-info {
            text-align: left;
            font-size: 12px;
            padding-left: 15px;
        }

        
        /* Document Title */
        .document-title {
            text-align: left;
            font-size: 14px;
            margin: 30px 15px;
        }
        
        /* Recipient Section */
        .recipient {
            margin: 15px 15px;
            font-size: 14px;
        }
        
        /* Content Section */
        .content {
            margin: 20px 15px;
            font-size: 14px;
        }
        
        .content table[
            margin: 20px 5px;
        ]

        .content p {
            margin: 10px ;
        }
        
        /* .form-row {
            margin: 15px 0;
        }
        
        .form-label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        
        .form-field {
            border-bottom: 1px solid #000;
            height: 20px;
            width: 100%;
            margin-top: 5px;
        } */
        
        .long-field {
            margin: 10px 15px;
            height: 20px;
            width: 100%;
            font-style: italic;
        }
        

        .spacer {
            height: 15px;
        }
        

        .ttd {
            width: 100%;
            margin-top: 40px;
            text-align: center;
        }
        
        /* Footer/Lampiran Section */
        .lampiran {
            margin-top: 60px;
            font-size: 10px;
        }
        
        .lampiran-title {
            font-weight: bold;
            text-align: left;
            margin-bottom: 0px;
        }
        
        .divider-line {
            border-top: 1px solid #000;
            margin: 5px 0 0 0;
        }
        
        .requirements-list {
            padding-left: 20px;

        }
        
        .requirements-list li {
            margin-bottom: 0;
        }
        
        .print-btn {
            display: block;
            width: 200px;
            margin: 20px auto;
            padding: 10px 15px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
        }
        
        .print-btn:hover {
            background: #283593;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .document-container {
                box-shadow: none;
                padding: 20px;
                max-width: 100%;
                border: none;
            }
            
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>
    

        <!-- Header Section -->
        <div class="kop">
            <table style="width: 100%; padding-bottom: 1px; margin-bottom: 5px;">
                <tr>
                    <!-- Logo -->
                    <td style="width: 100px; text-align: center;">
                        <img src="{{ public_path('image/logo-polsa-bw.png') }}" width="70" height="70">
                    </td>

                    <!-- Nama Universitas -->
                    <td style="text-align: center;">
                        <div style="font-size: 25px; font-weight: bold; text-transform: uppercase; letter-spacing: 9px; text-align: left;">
                            POLITEKNIK
                        </div>
                        <div style="font-size: 25px; font-weight: bold; text-transform: uppercase; text-align: left;">
                            SAWUNGGALIH AJI
                        </div>
                    </td>

                    <td></td>

                    <!-- Info Universitas -->
                    <td style="font-size: 11px; text-align: left; line-height: 1.4;">
                        Kampus: Jln. Wismaoji No 8<br>
                        Kutoarjo–Purworejo<br>
                        Jawa Tengah Indonesia 54212<br>
                        Telp. +62 275 642468, 3140444<br>
                        Fax. +62 275 642467<br>
                        Website: www.polsa.ac.id
                    </td>
                </tr>
            </table>
        </div>

        
        <!-- Document Title -->
        <div class="document-title">
            Hal : Pendaftaran Ujian Tugas Akhir
        </div>
        
        <!-- Recipient Section -->
        <div class="recipient">
            <strong>Kepada Yth.</strong><br>
            Koordinator Ujian Tugas Akhir<br>
            Politeknik Sawunggalih Aji
        </div>
        
        <!-- Content Section -->
        <div class="content">
            <p><strong>Dengan hormat,</strong></p>
            
            <p>Yang bertanda tangan di bawah ini :</p>
            
            <table>
                <tr>
                    <td style="padding-right: 40px;">Nama</td>
                    <td style="padding-right: 10px;">:</td>
                    <td>{{ $mahasiswa->nama_mahasiswa }}</td>
                </tr>
                <tr>
                    <td style="padding-right: 40px;">NIM</td>
                    <td style="padding-right: 10px;">:</td>
                    <td>{{ $mahasiswa->nim }}</td>
                </tr>
                <tr>
                    <td style="padding-right: 40px;">Program Studi</td>
                    <td style="padding-right: 10px;">:</td>
                    <td>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</td>
                </tr>
            </table>
            
            <div class="spacer"></div>
            
            <p>Telah menyelesaikan tugas akhir dengan judul :</p>
            <div class="long-field">
                <table>
                    <td>{{ $pengajuanTA->judul_laporan }}</td>
                </table>
            </div>
            {{-- {{ $pengajuanTA->judul_laporan }} --}}
            
            <div class="spacer"></div>
            
            <p>Dengan dosen pembimbing sebagai berikut:</p>
            <div class="form-row">
                <table>
                <tr>
                    <td style="padding-right: 40px;">Pembimbing</td>
                    <td style="padding-right: 10px;">:</td>
                    <td>{{ $pengajuanTA->dosen->nama ?? '-' }}</td>
                </tr>
                </table>
            </div>
            
            <p>dan siap diuji dalam sidang tugas akhir tahun ajaran 20...../20.....</p>
            <p>Dengan ini mohon di buatkan jadwal ujian dan tim penguji.</p>
        </div>
        
        <br>
        <table style="width: 100%; text-align: center;">
            <tr>
                <!-- Kolom Kaprodi -->
                <td style="width: 50%;">
                    <br>
                    Mengetahui,<br>
                    Kaprodi<br><br><br><br><br>
                    <u>{{ $kaprodi->nama }}</u><br>
                    NUPTK: {{ $kaprodi->nuptk }}
                </td>

                <!-- Kolom Mahasiswa -->
                <td style="width: 50%;">
                    Purworejo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
                    Mengetahui,<br>
                    <br><br><br><br>
                    <u>{{ $mahasiswa->nama_mahasiswa }}</u><br>
                    NIM: {{ $mahasiswa->nim }}
                </td>
            </tr>
        </table>

        
        <!-- Footer/Lampiran Section -->
        <div class="lampiran">
            <div class="lampiran-title">Pendaftaran Ujian Tugas Akhir dilampiri :</div>
            <div class="divider-line"></div>
            <ol class="requirements-list">
                <li>Slip spp s/d Juni 2024, B. TA dan tanggungan dispensasi lainnya</li>
                <li>Form biodata diri</li>
                <li>Lembar Bimb. TA asli</li>
                <li>Laporan TA 3 (tiga) bendel</li>
                <li>Form dan data pendukung SKPI</li>
                <li>FC KK terbaru 1 lembar</li>
            </ol>
        </div>
</body>
</html>