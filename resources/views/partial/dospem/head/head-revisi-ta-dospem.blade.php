<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('sidenav/style.css') }}">
    <style>
        /* ======================== SIDEBAR ======================== */
        .navbar-brand span {
            color: var(--secondary);
        }

        .sidebar-header h4 {
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.RevisiTA {
            background-color: #f0f4ff;
            color: var(--secondary);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: var(--secondary);
        }

        /* ======================== MAIN CONTENT ======================== */
        .main-content {
            min-height: 100vh;
            padding-top: 100px;
            padding-left: 270px;
            transition: padding 0.3s ease;
        }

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

        .dashboard-header h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--secondary);
        }

        /* ======================== CARD ======================== */
        .dashboard-card-status {
            background-color: #ffffff;
            border-radius: 10px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 12px 20px;
            transition: all 0.3s ease-in-out;
            animation: fadeIn 0.4s ease forwards;
        }

        .card.shadow-sm {
            border: 1px solid #e6ecff;
            border-radius: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
        }

        .card.shadow-sm:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .card-title {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .card-text {
            font-size: 0.95rem;
            color: #444;
        }

        .card-header-custom {
            background-color: transparent;
            padding: 16px 20px;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--primary);
            border-bottom: 1px solid #f0f4ff;
            display: flex;
            align-items: center;
        }

        .card-header-custom i {
            color: var(--secondary);
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* ======================== SIDANG CARD ======================== */
        .dashboard-card-status+.row {
            margin-top: 10px;
        }

        /* ======================== BUTTON ======================== */
        .btn-primary-custom,
        .btn-success,
        .btn-danger {
            font-weight: 600;
            border-radius: 6px;
            padding: 8px 16px;
        }

        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        .btn-sm {
            font-size: 0.85rem;
        }

        /* ======================== MODAL ======================== */
        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .modal-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e0e0e0;
        }

        .modal-title {
            font-weight: 700;
            color: var(--primary);
        }

        .modal-body label {
            font-weight: 600;
            color: var(--primary);
        }

        .modal-body textarea {
            border-radius: 6px;
            border: 1px solid #dbe2f0;
            padding: 8px 12px;
            resize: vertical;
        }

        .modal-body textarea:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.1);
        }

        .modal-footer {
            background-color: #f8f9fc;
        }

        /* ======================== UTILITIES ======================== */
        .text-primary {
            color: var(--primary);
        }

        .text-secondary {
            color: var(--secondary) !important;
        }

        .text-info {
            color: #0dcaf0 !important;
        }

        .alert.revisi-alert {
            /* margin-left: 5px;
            margin-right: 5px; */
            padding: 12px 2px;
            font-size: 0.95rem;
            border-left: 4px solid var(--secondary);
            background-color: #f0f4ff;
            color: #333;
        }

        /* Batasi tinggi maksimal dan beri scroll pada kumpulan card mahasiswa */
        .card-container-scrollable {
            max-height: 550px;
            overflow-y: auto;
            padding: 0 16px 0 16px;
            /* Tambahkan padding kiri & kanan */
            margin: 0;
            /* Hapus margin agar tidak menabrak ke luar */
        }

        /* Scrollbar styling */
        .card-container-scrollable::-webkit-scrollbar {
            width: 6px;
        }

        .card-container-scrollable::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 3px;
        }


        /* ======================== RESPONSIVE ======================== */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                padding-left: 15px;
            }

            .mobile-toggle {
                display: flex;
            }

            .card.shadow-sm .btn {
                width: 100%;
                margin-top: 10px;
            }
        }

        @media (max-width: 767.98px) {
            .main-content {
                padding-left: 15px;
                padding-right: 15px;
                padding-top: 100px;
            }

            .sidebar {
                width: 280px;
            }

            .dashboard-card-status {
                padding: 15px;
            }

            .card-title {
                font-size: 1rem;
            }

            .card-text {
                font-size: 0.9rem;
            }

            .card-body.card-container-scrollable {
                flex-direction: column;
                max-height: unset;
            }

            .card-body.card-container-scrollable {
                padding: 15px;
                max-height: unset;
                /* biarkan normal di mobile */
            }
        }
    </style>

</head>
