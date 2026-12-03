<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profil</title>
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
        .sidebar .nav-link.active {
            background-color: #f0f4ff;
            color: var(--secondary);
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
            color: var(--secondary);
        }


        /* ======================== MAIN CONTENT STYLES ======================== */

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
            /* 🛠️ tambahan: beri jarak dari paragraf di bawahnya */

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

        /* ======================== CARD WRAPPER ======================== */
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

        .dashboard-card-status .card-body {
            padding: 20px;
        }

        input.is-invalid {
            border-color: #dc3545;
        }


        /* ======================== CARD HEADER CUSTOM ======================== */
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

        /* ======================== BUTTON STYLES ======================== */
        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        /* Tombol outline custom */
        .btn-outline-custom {
            border-color: var(--secondary);
            color: var(--secondary);
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background-color: var(--secondary);
            color: white;
        }

        /* ======================== FORM CONTROL STYLING ======================== */
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #e0e7ff;
            border-radius: 6px;
            padding: 10px 15px;
            transition: all 0.3s;
            box-shadow: 0 1px 3px rgba(1, 41, 112, 0.05);
        }

        .form-control:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.25rem rgba(65, 84, 241, 0.15);
        }

        /* ======================== MODAL STYLING ======================== */
        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        }

        .modal-header,
        .modal-footer {
            background-color: var(--light);
            border-color: #e0e7ff;
            padding: 20px;
        }

        .modal-title {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.2rem;
        }

        /* Tombol "Hapus" dalam modal */
        .modal-body .btn-danger {
            margin-left: 10px;
        }

        /* ======================== SECTION TITLE ======================== */
        h5.border-bottom {
            border-color: #dfe7ff !important;
            font-weight: 700;
            color: var(--primary);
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

            .dashboard-card-status {
                margin-left: 12px;
                margin-right: 12px;
            }

            /* Sidebar lebih lebar di mobile untuk kemudahan akses */
            .sidebar {
                width: 280px;
            }

            .btn-riwayat-wrapper {
                text-align: center;
                padding: 10px 12px;
            }
        }
    </style>
</head>
