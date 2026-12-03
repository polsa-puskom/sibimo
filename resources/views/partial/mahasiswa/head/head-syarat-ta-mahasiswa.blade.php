<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Upload Syarat TA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .sidebar .nav-link.SyaratTA {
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

        /* ======================== SYARAT TA PAGE STYLES ======================== */

        .dashboard-card-syarat {
            background-color: white;
            border-radius: 8px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            margin-left: 12px;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
            padding-right: 10px;
            padding-left: 10px;
        }

        /* Header Card */
        .card-header-custom {
            background-color: white !important;
            color: var(--primary) !important;
            padding: 18px 20px !important;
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

        .card-header-custom i {
            color: var(--secondary);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Form */
        .form-label {
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 8px;
            margin-left: 15px;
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

        /* Tombol submit */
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

        /* Tombol lihat modal */
        .btn-outline-custom {
            border-color: var(--secondary);
            color: var(--secondary);
            font-weight: 600;
            border-radius: 5px;
            padding: 8px 16px;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background-color: var(--secondary);
            color: white;
        }

        /* Modal styling */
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

        .modal-backdrop {
            z-index: 1040 !important;
        }

        .modal {
            z-index: 1050 !important;
        }


        @keyframes shake {
            0% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-6px);
            }

            40% {
                transform: translateX(6px);
            }

            60% {
                transform: translateX(-4px);
            }

            80% {
                transform: translateX(4px);
            }

            100% {
                transform: translateX(0);
            }
        }

        .shake {
            animation: shake 0.5s ease;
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
    </style>
</head>
