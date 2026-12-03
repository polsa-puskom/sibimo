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

            .nilai table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            line-height: 1;
        }
            .nilai table th{
                vertical-align: middle;
            }

            .ttd{
margin-left: 370px;
            }
            .ttd table {
            border-collapse: collapse;
            margin: 20px 0;
            line-height: 2.5;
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
<br><br>
    <!-- Judul -->
        <h3 style="text-align: center;">LAPORAN NILAI PEMBIMBING</h3>
    <!-- Identitas Mahasiswa -->
        <table>
            <tr>
                <td>Nama</td>
                <td>: {{ $sidang->mahasiswa->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <td>NIM</td>
                <td>: {{ $sidang->mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td>Program Studi</td>
                <td>: {{ $sidang->mahasiswa->prodi->nama_prodi }}</td>
            </tr>
            <tr>
                <td>Hari/Tanggal Ujian</td>
                <td>: {{ $sidang->formatted_tanggal }} </td>
            </tr>
            <tr>
                <td>Judul Tugas Akhir</td>
                <td>: {{ $sidang->mahasiswa->pengajuanTA->last()->judul_laporan ?? '-' }}</td>
            </tr>
        </table>

    {{-- Tabel Penilaian --}}
    <div class="nilai">
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th width="45%">Kriteria Penilaian</th>
                    <th>Bobot</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; font-weight: bold;" rowspan="3">1.</td>
                    <td style="font-weight: bold;">Kedisipinan</td>
                    <td style="text-align: center;" rowspan="3">2%</td>
                    <td  style="text-align: center;" rowspan="3"> {{$penilaians->kedisiplinan ?? '-'}} </td>
                </tr>
                <tr>
                    <td>1. Jumlah minimal bimbingan (5x)</td>
                </tr>
                <tr>
                    <td>2. Bimbingan sesuai dengan waktu yang ditentukan</td>
                </tr>

                <tr>
                    <td style="text-align: center ; font-weight: bold;" rowspan="3">2.</td>
                    <td style="font-weight: bold;">Etika</td>
                    <td style="text-align: center;" rowspan="3">5%</td>
                    <td style="text-align: center;" rowspan="3"> {{$penilaians->etika ?? '-'}} </td>
                </tr>
                <tr>
                    <td>1. Penampilan</td>
                </tr>
                <tr>
                    <td>2. Sikap dan tutur kata</td>
                </tr>            

                <tr>
                    <td style="text-align: center ; font-weight: bold;">3.</td>
                    <td style="font-weight: bold;">Keuletan dan Kesabaran</td>
                    <td style="text-align: center;">20%</td>
                    <td style="text-align: center;">{{$penilaians->keuletan ?? '-'}}</td>
                </tr>

                <tr>
                    <td style="text-align: center ; font-weight: bold;" rowspan="4">4.</td>
                    <td style="font-weight: bold;">Penguasaan dan Kedalaman Materi</td>
                    <td style="text-align: center;" rowspan="4">5%</td>
                    <td style="text-align: center;" rowspan="4"> {{$penilaians->penguasaan_materi ?? '-'}} </td>
                </tr>
                <tr>
                    <td>1. Kemampuan dalam menjabarkan ilmu</td>
                </tr>
                <tr>
                    <td>2. Penguasaan tata tulis laporan</td>
                </tr>
                <tr>
                    <td>3. Kedalaman disiplin ilmu</td>
                </tr>
            </tbody>
        </table>
        <br>
    </div>

    <div class="ttd">
        <p>Purworejo, {{ $sidang->formatted_tanggal }} </p>
        <table border="1">
            <tr>
                <td>Tanda Tangan</td>
                <td width="200px"></td>
            </tr>
            <tr>
                <td>Nama Pembimbing</td>
                <td style="text-align: center;" width="200px">{{ $penilaians->dosen->nama ?? '-' }}</td>
            </tr>
        </table>
    </div>
</body>
</html>