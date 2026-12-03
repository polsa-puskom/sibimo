<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pengajuan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('sidenav/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .navbar-brand span {
            color: var(--secondary);
        }

        .sidebar-header h4 {
            color: var(--primary);
            font-weight: 700;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.PengajuanPKL {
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

        /* ======================== CARD COMPONENTS ======================== */
        .dashboard-card-status {
            background-color: white;
            border-radius: 8px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            margin-left: 12px;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
        }

        .dashboard-card-panduan {
            border-radius: 1xpx;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            margin-left: 1px;
            margin-right: 13px;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
        }

        .card-header-custom {
            background-color: transparent !important;
            color: var(--primary) !important;
            padding: 18px 20px !important;
            border-bottom: 1px solid #f0f4ff !important;
            font-weight: 700 !important;
            font-size: 1.2rem !important;
            margin: 0 !important;
            border-radius: 0 !important;
            display: flex !important;
            align-items: center !important;
            box-sizing: border-box !important;
        }

        .card-header-custom i,
        .card-header-panduan i {
            color: var(--secondary) !important;
            margin-right: 10px !important;
            font-size: 1.2rem !important;
        }

        .card-header-panduan {
            background-color: white !important;
            color: var(--primary) !important;
            padding: 5px 20px !important;
            border-bottom: 1px solid #f0f4ff !important;
            font-weight: 700 !important;
            font-size: 1.2rem !important;
            margin: 0 !important;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            display: flex !important;
            align-items: center !important;
            box-sizing: border-box !important;
        }


        .card-body-syarat,
        .card-body-proses {

            background-color: white !important;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            display: flex !important;
            align-items: center !important;
            box-sizing: border-box !important;
        }

        /* ======================== STATUS CARD ENHANCED ======================== */
        .status-card {
            padding: 20px;
            background-color: transparent;
            border: none;
            box-shadow: none;
            border-radius: 0;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-content {
            text-align: center;
            padding: 10px 20px;
        }

        /* Ikon Status */
        .status-icon {
            font-size: 3rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .status-icon i {
            font-size: 2.2rem;
        }

        .status-icon.status-default {
            background-color: #e2e3e5;
            color: #383d41;
        }

        .status-icon.status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-icon.status-approved {
            background-color: #d4edda;
            color: #155724;
        }

        .status-icon.status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Badges */
        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-top: 15px;
        }

        .status-badge.pending {
            background-color: #fff3cd;
            color: #856404;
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



        /* ======================== BUTTON STYLES ======================== */
        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            font-weight: 600;
            border-radius: 5px;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
            color: white;
        }


        /* Tombol Akses Bimbingan */
        .btn-bimbingan {
            background-color: var(--secondary);
            color: #fff;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(65, 84, 241, 0.15);
            text-decoration: none;
        }

        .btn-bimbingan:hover {
            background-color: #2c42e0;
            color: #fff;
            text-decoration: none;
        }

        /* ======================== FORM ======================== */
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #e0e7ff;
            border-radius: 6px;
            padding: 10px 15px;
            transition: all 0.3s;
            box-shadow: 0 1px 3px rgba(1, 41, 112, 0.05);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.25rem rgba(65, 84, 241, 0.15);
        }

        /* ======================== MODAL ======================== */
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
            font-size: 1.3rem;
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

            .dashboard-card-panduan,
            .dashboard-card-status {
                margin-left: 12px;
                margin-right: 12px;
            }

            /* Sidebar lebih lebar di mobile untuk kemudahan akses */
            .sidebar {
                width: 280px;
            }
        }

        /* ======================== UTILITIES ======================== */
        .mb-30 {
            margin-bottom: 20px;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .text-accent {
            color: var(--accent);
        }

        ========================NAVBAR OVERRIDE========================.navbar-brand span {
            color: var(--secondary);
        }


        .status-card {
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .status-content {
            text-align: center;
            padding: 30px;
        }
    </style>
</head>
