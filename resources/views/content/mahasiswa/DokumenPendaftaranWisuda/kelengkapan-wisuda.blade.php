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
        <div class="kop" style="text-align: center">
            <img src="{{ public_path('image/logo-polsa-bw.png') }}" width="70" height="70">
            <!-- Judul -->
            <h3 style="text-align: center; border-bottom:2px solid ; border-top: 2px solid;">DAFTAR KELENGKAPAN PENDAFTARAN WISUDA</h3>
        </div>
    <!-- Identitas Mahasiswa -->
        <table>
            <tr>
                <td style="font-weight: bold" height="35px">Nama</td>
                <td>: {{ $mahasiswa->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold" height="35px">NIM</td>
                <td>: {{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold" height="35px">Program Studi</td>
                <td>: {{ $mahasiswa->prodi->nama_prodi }}</td>
            </tr>
            <tr>
                <td style="font-weight: bold" height="35px">No. Telepon</td>
                <td>: {{ $mahasiswa->no_telepon }}</td>
            </tr>
        </table>
        <p style="text-decoration: underline; line-height: 1.5;">BERKAS PENDAFTARAN YANG DILAMPIRKAN :</p>
        <ul style="list-style-type : square;">
            <li>Blangko Formulir bebas administrasi</li>
            <li>Blangko Biodata Ijazah</li>
            <li>Slip bukti pembayaran wisuda yang sudah disahkan bagian keuangan</li>
        </ul>
        <p>Semua berkas kelengkapan dimasukkan map yang di tempel identitas di bawah ini. Adapun syarat map :</p>

        <table style="line-height: 1;">
            <tr>
                <td>Prodi TI</td>
                <td> : Warna Biru</td>
            </tr>
            <tr>
                <td>Prodi AK</td>
                <td> : Warna Hijau</td>
            </tr>
            <tr>
                <td>Prodi AB</td>
                <td> : Warna Merah</td>
            </tr>
            <tr>
                <td>Prodi TRPL</td>
                <td> : Warna Biru Muda</td>
            </tr>
            <tr>
                <td>Prodi BD</td>
                <td> : Warna Kuning</td>
            </tr>
        </table>
        <br>
            <table style="width: 100%; line-height: 1;">
                <tr>
                    <td width="50%">Yang menerima</td>
                    <td>Purworejo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>Yang menerima</td>
                </tr>
                <br><br><br>
                <tr>
                    <td>............................................</td>
                    <td> {{ $mahasiswa->nama_mahasiswa }} </td>
                </tr>
            </table>
            <br>
    <p style="font-size: smaller; font-style: italic;">--------------------------------------------------POTONG DAN TEMPLE PADA MAP---------------------------------------------------</p>
    <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
    <tr>
        <td colspan="2" style="text-align: center; font-weight: bold; border: 1px solid black; height: 45px; font-size: 25px;">
            DATA CALON WISUDAWAN
        </td>
    </tr>
    <tr>
        <td style="border: 1px solid black; width: 50%; font-weight: bold; height: 35px;">NAMA</td>
        <td style="border: 1px solid black; width: 50%;">{{ $mahasiswa->nama_mahasiswa }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid black; width: 50%; font-weight: bold; height: 35px;">NIM</td>
        <td style="border: 1px solid black; width: 50%;">{{ $mahasiswa->nim }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid black; width: 50%; font-weight: bold; height: 35px;">PROGRAM STUDI</td>
        <td style="border: 1px solid black; width: 50%;">{{ optional($mahasiswa->prodi)->nama_prodi ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid black; width: 50%; font-weight: bold; height: 35px;">TAHUN LULUS</td>
        <td style="border: 1px solid black; width: 50%;">{{ $tahunLulus ?? '-' }}</td>
    </tr>
    <tr>
        <td style="border: 1px solid black; width: 50%; font-weight: bold; height: 35px;">NOMOR HP AKTIF</td>
        <td style="border: 1px solid black; width: 50%;">{{ $mahasiswa->no_telepon ?: '-' }}</td>
    </tr>
</table>

</body>
</html>