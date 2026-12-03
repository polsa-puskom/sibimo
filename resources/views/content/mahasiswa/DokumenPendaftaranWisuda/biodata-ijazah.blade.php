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

    </style>
</head>
<body>
    <p style="font-size: 14; text-align: center;">BLANKO BIODATA IJAZAH</p>
    <br>
    <p style="text-align: center">Harus ditulis dengan huruf balok dan disi sendiri oleh mahasiswa yang bersangkutan</p><p></p>
    <p style="text-align: center">PERNYATAAN</p>
    <p style="text-align: center; margin-bottom: 0px;">1.	BAHWA APABILA TERJADI KESALAHAN DIDALAM PENGISIAN BIODATA IJAZAH TERSEBUT DIBAWAH INI MENJADI TANGGUNG JAWAB SAYA DAN  TIDAK AKAN MENUNTUT PENGGANTIAN IJAZAH</p>
    <p style="text-align: center; margin-top: 0px; margin-bottom: 0px;">2.	IJAZAH DAN TRANSKIP YANG TIDAK DIAMBIL DALAM WAKTU 3 (TIGA) BULAN, HILANG DAN ATAU RUSAK BUKAN MENJADI TANGGUNG JAWAB POLITEKNIK SAWUNGGALIH AJI SERTA TIDAK AKAN MENUNTUT PENGGANTIAN IJAZAH</p><br>
    <!-- Identitas Mahasiswa -->
        <table>
            <tr>
                <td height="35px" width="155px">NAMA</td>
                <td>: {{ ucwords(strtoupper($mahasiswa->nama_mahasiswa)) }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">NIM</td>
                <td>: {{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">NIK</td>
                <td>: {{ $mahasiswa->nik }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">TEMPAT LAHIR</td>
                <td>: {{ ucwords(strtoupper($mahasiswa->tempat_lahir)) }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">TANGGAL LAHIR</td>
                <td>: {{ $mahasiswa->tanggal_lahir }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">PRODI</td>
                <td>: {{ ucwords(strtoupper($mahasiswa->prodi->nama_prodi ?? '-')) }}</td>
            </tr>
            <tr>
                <td height="35px" width="155px">JUDUL LAPORAN</td>
                <td>: ................................................................................................................</td>
            </tr>
        </table>
        <br>
        <p style="margin-bottom: 0px">* Data yang diisi sesuai dengan data ijazah terakhir</p>
        <p style="margin-top: 0px">* Judul tugas akhir yang tercantum miring (miring) harap dibubuhkan garis bawah pada 
    kata/kalimat tersebut
</p><br>
    <table style="width: 39%; line-height: 1; margin-left: 425px;">
        <tr>
            <td>Purworejo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Yang mengisi biodata</td>
        </tr>
    </table>    
        <br>
    <table style="width:5%; border:1px solid rgb(85, 240, 85); margin-left: 400px;">
        <td>Materai 10000</td>
    </table>
        <br>
    <table style="width: 39%; line-height: 1; margin-left: 425px;">
        <tr>
            <td>{{$mahasiswa->nama_mahasiswa}}</td>
        </tr>
        <tr>
            <td>NIM {{$mahasiswa->nim}}</td>
        </tr>
    </table>            
</body>
</html>