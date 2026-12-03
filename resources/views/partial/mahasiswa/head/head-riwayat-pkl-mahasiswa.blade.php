<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Riwayat Bimbingan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('sidenav/style.css') }}">
    <style>
        .navbar-brand span {
            color: var(--secondary);
        }

        .sidebar-header h4 {
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.RiwayatPKL {
            background-color: #f0f4ff;
            color: var(--secondary);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: var(--secondary);
        }


        /* ======================== HEADER KONTEN ======================== */
        .dashboard-header {
            margin-bottom: 20px;
            margin-left: 12px;
        }

        .dashboard-header h2 {
            color: var(--primary);
            font-weight: 700;
            font-size: 2rem;
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 5px;
        }

        .dashboard-header h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary);
        }

        /* ======================== KOMPONEN CARD RIWAYAT ======================== */
        .dashboard-card-status {
            background-color: white;
            border-radius: 8px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            margin-left: 12px;
            margin-right: 12px;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
        }

        .card-header-custom {
            background-color: transparent;
            color: var(--primary);
            padding: 18px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }

        .card-header-custom i {
            color: var(--secondary);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .dashboard-card-status .card-body {
            padding: 20px 25px;
        }


        /* ======================== BADGES STATUS ======================== */
        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge.approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-badge.rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        .status-badge.not-submitted {
            background-color: #e2e3e5;
            color: #383d41;
        }

        /* ======================== TOMBOL CETAK ======================== */
        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            font-weight: 600;
            border-radius: 6px;
            padding: 10px 20px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(65, 84, 241, 0.15);
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
            color: white;
        }

        /* ======================== TABEL ======================== */
        .table th,
        .table td {
            vertical-align: middle !important;
            font-size: 0.95rem;
            padding: 12px;
        }

        .table thead th {
            background-color: #f5f7fc;
            color: var(--primary);
            font-weight: 600;
            border-bottom: 1px solid #e4e9f7;
        }

        /* ======================== KOSONG / TIDAK ADA DATA ======================== */
        .status-card {
            padding: 20px;
            background-color: transparent;
            border: none;
            border-radius: 0;
            box-shadow: none;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-content {
            text-align: center;
            padding: 10px 20px;
        }

        .status-icon {
            font-size: 3rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin-bottom: 10px;
            background-color: #e2e3e5;
            color: #383d41;
        }



        /* Animasi fade in */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        /* ======================== RESPONSIVE STYLES ======================== */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            /* Sidebar terlihat ketika class 'active' ditambahkan */
            .sidebar.active {
                transform: translateX(0);
            }

            /* Main content menggunakan full width tanpa sidebar padding */
            .main-content {
                padding-left: 15px;
                padding-top: 100px;
            }

            /* Mobile toggle button muncul di tablet */
            .mobile-toggle {
                display: flex;
            }
        }

        @media (max-width: 767.98px) {
            .main-content {
                padding-left: 15px;
                padding-right: 15px;
                padding-top: 100px;
            }


            /* Sidebar lebih lebar di mobile untuk kemudahan akses */
            .sidebar {
                width: 280px;
            }
        }
    </style>
</head>
