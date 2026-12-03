<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Formulir Distribusi PKL</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th { border: 1px solid #000; padding: 5px; text-align: center; }
        td { border: 1px solid #000; padding: 20px; text-align: left; }
        .center { text-align: center; }
        .bio-table {
            width: 60%;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        .bio-table td {
            border: none;
            padding: 3px 4px;
            vertical-align: top;
        }
        .bio-table td:first-child {
            width: 30%;
        }
        .bio-table td:nth-child(2) {
            width: 2%;
        }
        .signature {
            float: right;
            text-align: left;
            width: 250px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<h3 class="center">FORMULIR DISTRIBUSI LAPORAN<br>PRAKTIK KERJA LAPANGAN (PKL)</h3>

<table class="bio-table">
    <tr>
        <td>Nama</td>
        <td>:</td>
        <td>{{ $nama }}</td>
    </tr>
    <tr>
        <td>NIM</td>
        <td>:</td>
        <td>{{ $nim }}</td>
    </tr>
    <tr>
        <td>Program Studi</td>
        <td>:</td>
        <td>{{ $prodi }}</td>
    </tr>
</table>

<table>
    <thead>
        <tr>
            <th>NO</th>
            <th>UNIT PENERIMA</th>
            <th>PENANGGUNG JAWAB</th>
            <th>TANGGAL</th>
            <th>TANDA TANGAN DAN / ATAU STEMPEL</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Instansi/Perusahaan Tempat Pelaksana PKL</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>2</td>
            <td>Ketua Program Studi</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>3</td>
            <td>UPT Perpustakaan</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>4</td>
            <td>Pembimbing (Jika meminta)</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>

<div class="signature">
    <p>Purworejo, </p>
    <p>Kaprodi</p>
    <br><br><br>
    <p>{{ $kaprodi }}</p>
</div>

</body>
</html>
