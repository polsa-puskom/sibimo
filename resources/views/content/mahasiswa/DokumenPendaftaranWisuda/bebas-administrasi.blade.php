<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laporan Penilaian Pembimbing</title>

    <style>
        /* 

        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        } */
        body {
            font-family: 'Times New Roman', Times, serif, sans-serif;
            line-height: 1.5;
        }

        .fomrtable table {
        width: 100%;
        border-collapse: collapse;
        margin: 20px 0;
        line-height: 1.5;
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
                        <div style="font-size: 10px; font-weight: bold; text-align: left;">
                            Jl. Wismoaji 08 Kutoarjo, Telp (0275) 642466, Fax. (0275) 642467, Email : info@polsa.ac.id
                        </div>
                    </td>

                    <td></td>

                    <!-- Info Universitas -->
                    <td style="font-size: 11px; text-align: right; line-height: 1.4;">
                        DIII-Teknik Informatika<br>
                        DIII-Administrasi Bisnis<br>
                        DIII-Akuntansi<br>
                        DIV-Teknologi Rekayasa Perangkat Lunak<br>
                        DIV-Bisnis Digital<br>
                    </td>
                </tr>
            </table>
        </div>
<br>
    <!-- Judul -->
        <h3 style="text-align: center;">FORMULIR BEBAS ADMINISTRASI</h3>
    <!-- Identitas Mahasiswa -->
        <table>
            <tr>
                <td>Nama</td>
                <td>: {{ $mahasiswa->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>: {{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>: {{ $mahasiswa->prodi->nama_prodi }}</td>
            </tr>
        </table>
        <br>

        <div class="fomrtable">
            <table border="1">
                <tr style="text-align: center;">
                    <td>NO</td>
                    <td width="25%">BAGIAN/UNIT</td>
                    <td>PENANGGUNG JAWAB</td>
                    <td>TANGGAL</td>
                    <td>TANDA TANGAN DAN STEMPEL</td>
                </tr>
                <tr>
                    <td style="text-align: center;">1</td>
                    <td width="25%" height="55px">Administrasi Umum dan Keuangan</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td style="text-align: center;">2</td>
                    <td width="25%" height="55px">UPT Perpustakaan</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td width="25%" height="55px">a. Pinjaman Buku</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td width="25%" height="55px">b. Sumbangan Buku</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td width="25%" height="55px">c. Lap.Tugas Akhir + CD</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td style="text-align: center;">3</td>
                    <td width="25%" height="55px">Administrasi Akademik</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
        </div>
        <br><br>
        <div class="ttd">
            <table style="width: 35%; margin-left: 395px;">
                <tr>
                    <td style="text-align: left;">
                        Purworejo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                    </td>
                </tr>
                <tr>
                    <td style="text-align: left;">
                        Kaprodi {{ ucwords(strtolower($mahasiswa->prodi->nama_prodi ?? '-')) }}
                    </td>
                </tr>          
                <br><br><br>      
                <tr>
                    <td style="text-align: left; font-weight: bold;">
                        {{ $mahasiswa->prodi->kaprodi->dosen->nama ?? '(Belum diatur)' }}
                    </td>
                </tr>
            </table>
        </div>

</body>
</html>