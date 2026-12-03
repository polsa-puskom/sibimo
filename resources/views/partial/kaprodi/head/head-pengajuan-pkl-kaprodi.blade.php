<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pengajuan PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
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


        /* ======================== CARD PENGAJUAN ======================== */
        .dashboard-card-status {
            background-color: #ffffff;
            border-radius: 10px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 12px 20px;
            transition: all 0.3s ease-in-out;
            animation: fadeIn 0.4s ease forwards;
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

        /* ======================== TABLE STYLING ======================== */
        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
            font-size: 0.9rem;
        }

        .table thead th {
            background-color: #f4f6fc;
            color: var(--primary);
            font-weight: 700;
        }

        .table tbody tr:hover {
            background-color: #f9fbff;
        }

        .table .badge {
            font-size: 0.75rem;
            padding: 6px 10px;
            border-radius: 6px;
        }

        /* ======================== BUTTON & MODAL ======================== */
        .btn-sm {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-success,
        .btn-danger,
        .btn-secondary {
            font-weight: 600;
        }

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

        .modal-body textarea,
        .modal-body select {
            border-radius: 6px;
            border: 1px solid #dbe2f0;
            padding: 8px 12px;
        }

        .modal-footer {
            background-color: #f8f9fc;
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

        .status-badge.pending {
            background-color: #fff3cd;
            color: #856404;
        }

        /* ======================== UTILITY ======================== */
        .text-primary {
            color: var(--primary);
        }

        .text-secondary {
            color: var(--secondary) !important;
        }

        .text-muted {
            font-size: 0.9rem;
            color: #777 !important;
        }

        .alert {
            font-size: 0.9rem;
            border-radius: 8px;
        }

        .table .btn-approve {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        .table .btn-approve:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        .table .btn-reject {
            background-color: #e74c3c;
            border-color: #e74c3c;
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        .table .btn-reject:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }


        /* ======================== TABEL STYLES ======================== */
        .table-responsive {
            overflow-x: auto;
            margin-top: 1rem;
            border-radius: 8px;
            margin-left: 12px;
            margin-right: 12px;
        }

        .table th:nth-child(1),
        .table td:nth-child(1) {
            width: 40px;
        }

        .table th:nth-child(2),
        .table td:nth-child(2) {
            min-width: 160px;
        }

        .table th:nth-child(3),
        .table td:nth-child(3) {
            min-width: 110px;
        }

        .table th:nth-child(4),
        .table td:nth-child(4) {
            min-width: 80px;
        }

        .table th:nth-child(5),
        .table td:nth-child(5) {
            min-width: 200px;
        }

        .table th:nth-child(6),
        .table td:nth-child(6),
        .table th:nth-child(7),
        .table td:nth-child(7) {
            min-width: 180px;
        }

        .table th:nth-child(8),
        .table td:nth-child(8) {
            min-width: 100px;
        }

        .table th:nth-child(9),
        .table td:nth-child(9),
        .table th:nth-child(10),
        .table td:nth-child(10) {
            min-width: 150px;
        }

        /* Kolom Status & Aksi: tengah */
        .table td.status-cell,
        .table th.status-cell,
        .table td.aksi-cell,
        .table th.aksi-cell {
            text-align: center;
            vertical-align: middle;
        }

        /* Kolom lainnya: rata kiri */
        .table td,
        .table th {
            text-align: left;
            vertical-align: middle;
        }

        /* Pastikan tombol dalam aksi sejajar horizontal */
        .action-buttons {
            display: flex;
            gap: 8px;
            justify-content: center;
            flex-wrap: wrap;
            /* Optional: biar responsif di layar kecil */
        }

        /* Optional: konsisten ukuran tombol */
        .action-buttons .btn {
            min-width: 80px;
        }

        /* ======================== PAGINATION CUSTOM ======================== */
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

        .page-item.disabled .page-link {
            color: #ccc;
            background-color: #f8f9fa;
            border-color: #ddd;
        }

        /* Ukuran ikon SVG panah */
        .page-link svg,
        .pagination svg.w-5.h-5 {
            width: 16px !important;
            height: 16px !important;
            vertical-align: middle;
        }

        /* ======================== RESPONSIVE STYLES ======================== */
        /*
        * TABLET & MOBILE RESPONSIVENESS
        * - Menyesuaikan layout untuk layar kecil
        * - Sidebar menjadi overlay dengan slide animation
        * - Main content menyesuaikan padding
        */

        /* Tablet view (max-width: 991.98px) */
        @media (max-width: 991.98px) {

            /* Sidebar disembunyikan secara default di tablet */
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
            }

            /* Mobile toggle button muncul di tablet */
            .mobile-toggle {
                display: flex;
            }

        }

        /* Mobile view (max-width: 767.98px) */
        @media (max-width: 767.98px) {

            /* Main content adjustment untuk mobile */
            .main-content {
                padding-left: 15px;
                padding-right: 15px;
                padding-top: 100px;
            }

            /* Sidebar lebih lebar di mobile untuk kemudahan akses */
            .sidebar {
                width: 280px;
            }

            .dashboard-card-info {
                width: 100%;
                flex: 1 1 100%;
            }

        }
    </style>
</head>
