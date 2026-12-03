<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Mahasiswa PKL</title>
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
        .sidebar .nav-link.MahasiswaPKL {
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

        /* ======================== CARD STYLES ======================== */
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

        /* ======================== CARD HEADER CUSTOM ======================== */
        .card-header-custom {
            background-color: transparent;
            color: var(--primary);
            padding: 18px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-custom i {
            color: var(--secondary);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* ======================== TABLE STYLES ======================== */
        /* .table thead th {
            background-color: #f8f9fa;
            color: var(--primary);
            font-weight: 600;
            vertical-align: middle;
            text-align: center;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.95rem;
        }

        .table-responsive {
            overflow-x: auto;
        } */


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

        .status-badge.never {
            background-color: #fff3cd;
            color: #856404;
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
        .table td.detail-cell,
        .table th.detail-cell,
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


        /* ======================== MODAL CUSTOM ======================== */
        .modal-content {
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        }

        .modal-title {
            color: var(--primary);
            font-weight: 700;
        }

        /* ======================== NOTE (Below Table) ======================== */
        .note-info {
            font-style: italic;
            font-size: 0.9rem;
            color: #6c757d;
            margin-top: 10px;
            padding-left: 5px;
        }

        /* ======================== BUTTON STYLES ======================== */
        .btn-outline-info.btn-sm {
            font-weight: 600;
            padding: 5px 12px;
        }

        .btn-success.btn-sm {
            padding: 6px 14px;
            font-weight: 600;
        }

        .btn-secondary {
            font-weight: 600;
        }

        /* ======================== PAGINATION ======================== */
        .pagination {
            justify-content: center;
        }

        .pagination .page-link {
            color: var(--primary);
            font-weight: 600;
        }

        .pagination .page-link:hover {
            background-color: #f0f4ff;
            color: var(--secondary);
        }

        /* ======================== RESPONSIVE ======================== */
        @media (max-width: 767.98px) {
            .dashboard-card-status {
                margin-left: 12px;
                margin-right: 12px;
            }

            .card-header-custom {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .table td,
            .table th {
                font-size: 0.85rem;
                white-space: nowrap;
            }

            .table thead th {
                font-size: 0.85rem;
            }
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

            .dashboard-dospem-info {
                flex-direction: column;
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
            }

            .jadwal-alert {
                margin-left: 0;
                margin-right: 0;
            }
        }
    </style>
</head>
