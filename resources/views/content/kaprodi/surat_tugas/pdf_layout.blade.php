<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Tugas</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body class="pdf-render">
    @yield('content')

    <style>
        .pdf-render .surat-tugas-preview {
            position: static !important;
            width: 210mm !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            background: none !important;
        }

        .pdf-render .surat-page {
            width: 160mm !important;
            height: 238mm !important;
            min-height: 238mm !important;
            margin: 0 !important;
            padding: 40mm 25mm 18mm !important;
            box-shadow: none !important;
            page-break-inside: avoid !important;
        }

        .pdf-render .surat-page > .stationery {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 210mm !important;
            height: 297mm !important;
        }
    </style>
</body>
</html>
