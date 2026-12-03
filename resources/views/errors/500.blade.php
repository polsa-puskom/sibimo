<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Waktu Ujian</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f4f6fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            padding: 1rem;
        }

        .maintenance-wrapper {
            max-width: 600px;
            animation: fadeIn 1s ease-in-out;
        }

        .maintenance-wrapper img {
            max-width: 100%;
            height: auto;
            animation: float 3s ease-in-out infinite;
        }

        h1 {
            font-size: 2rem;
            color: #4154f1;
            margin-top: 1.5rem;
        }

        p {
            font-size: 1rem;
            color: #666;
            margin-top: 0.5rem;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 1.5rem;
            }

            p {
                font-size: 0.95rem;
            }
        }
    </style>
</head>

<body>
    <div class="maintenance-wrapper">
        <img src="{{ asset('image/time.svg') }}" alt="Time">
        <h1>Ujian Belum Dimulai</h1>
        <p>Periksa jadwal dan tunggu beberapa saat lagi</p>
    </div>
</body>

</html>
