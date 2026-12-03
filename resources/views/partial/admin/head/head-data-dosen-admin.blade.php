<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Dosen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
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
        .sidebar .nav-link.dosen {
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
        /*
        * MAIN CONTENT AREA - Container utama untuk semua konten dashboard
        * - Padding-left 270px untuk memberikan ruang bagi sidebar (250px + 20px margin)
        * - Padding-top 100px untuk memberikan ruang bagi navbar
        * - Min-height 100vh agar konten selalu mengisi tinggi layar
        * - Smooth transition untuk responsive behavior
        */

        /*
        * DASHBOARD HEADER - Header utama dalam area konten
        * - Styling untuk judul halaman dengan underline accent
        */

        /* ======================== FILTER WRAPPER ======================== */
        .filter-wrapper {
            margin: 0 12px 20px;
            border: 1px solid #e4e9f7;
            background-color: #f9fbff;
            border-radius: 10px;
        }

        .filter-wrapper .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--primary);
        }

        .filter-wrapper .form-control,
        .filter-wrapper .form-select {
            font-size: 0.9rem;
            border-radius: 6px;
        }

        .filter-wrapper .btn {
            font-weight: 600;
            border-radius: 6px;
            padding: 8px 14px;
        }

        /* ======================== DASHBOARD HEADER ======================== */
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

        /* ======================== BUTTON & MODAL ======================== */

        .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e0e0e0;
            padding: 12px 20px;
        }

        .modal-title {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            max-height: 65vh;
        }

        .modal-body label {
            font-weight: 600;
            color: var(--primary);
        }

        .modal-body textarea,
        .modal-body select,
        .modal-body input {
            border-radius: 6px;
            border: 1px solid #dbe2f0;
            padding: 8px 12px;
            font-size: 0.9rem;
            width: 100%;
        }

        .modal-body .form-check-input {
            width: 16px;
            height: 16px;
        }

        .modal-footer {
            background-color: #f8f9fc;
            padding: 12px 20px;
            border-top: 1px solid #e0e0e0;
        }

        /* ======================== CARD WRAPPER ======================== */
        .dashboard-card-status {
            background-color: #fff;
            border-radius: 10px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 12px 20px;
            transition: all 0.3s ease-in-out;
            animation: fadeIn 0.4s ease forwards;
        }

        .card-header-custom {
            background-color: transparent;
            color: var(--primary);
            padding: 16px 20px 10px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header-custom i {
            color: var(--secondary);
            font-size: 1.2rem;
            margin-right: 6px;
        }


        /* ======================== TABLE STYLING ======================== */
        .table-responsive {
            overflow-x: auto;
            margin-top: 1rem;
            border-radius: 8px;
        }

        .table th,
        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
            padding: 10px 12px;
        }

        .table thead th {
            background-color: #f4f6fc;
            color: var(--primary);
            font-weight: 700;
            white-space: nowrap;
            text-align: center;
        }

        .table tbody td {
            white-space: nowrap;
            background-color: #fff;
        }

        .table tbody tr:hover {
            background-color: #f9fbff;
        }

        .table td.text-center i {
            font-size: 1.2rem;
        }

        /* Rata tengah hanya untuk kolom ikon berkas */
        .table td.text-center {
            text-align: center;
        }

        /* Rata kiri untuk info data utama */
        .table td:nth-child(2),
        .table td:nth-child(3),
        .table td:nth-child(4),
        .table td:nth-child(5),
        .table td:nth-child(6) {
            text-align: left;
        }

        /* ======================== FORM & INPUT ======================== */
        .input-group input {
            font-size: 0.9rem;
            border-radius: 6px;
        }

        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            font-weight: 600;
            padding: 6px 16px;
            border-radius: 6px;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        /* ======================== PAGINATION ======================== */
        .pagination {
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .page-item {
            margin: 0 3px;
        }

        .page-link {
            padding: 8px 14px;
            font-size: 0.9rem;
            font-weight: 600;
            border: 1px solid #dbe2f0;
            color: var(--primary);
            background-color: #fff;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }

        .page-link:hover {
            background-color: #f0f4ff;
            color: var(--secondary);
            border-color: var(--secondary);
        }

        .page-item.active .page-link {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: #fff;
        }

        .pagination-summary {
            font-size: 0.9rem;
            color: #6c757d;
            margin-bottom: 8px;
        }

        /* ======================== ICON SIZE ======================== */
        .page-link svg,
        .pagination svg.w-5.h-5 {
            width: 16px !important;
            height: 16px !important;
            vertical-align: middle;
        }

        .bi-file-earmark-pdf-fill {
            font-size: 1.3rem;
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
                margin: 0 0 20px;
            }
        }
    </style>
</head>
