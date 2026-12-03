<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Mahasiswa</title>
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
        .sidebar .nav-link.beranda {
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


        .dashboard-header {
            margin-bottom: 20px;
        }

        /* ======================== CARD COMPONENTS ======================== */

        /* Base Card Styling - Komponen card dasar untuk semua widget dashboard */
        .dashboard-card {
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 15px;
            background-color: white;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        /* Card Header Universal Styling */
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

        .dashboard-header h2 {
            color: var(--primary);
            font-weight: 700;
            font-size: 2rem;
            position: relative;
            padding-bottom: 10px;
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

        .card-header-custom i {
            color: var(--secondary) !important;
            margin-right: 10px !important;
            font-size: 1.2rem !important;
        }

        /* ======================== FIXED HEIGHT CARDS - NOTIFIKASI & AKTIVITAS ======================== */
        /* Cards dengan tinggi tetap untuk konsistensi layout */
        body .main-content .dashboard-card.notifikasi,
        body .main-content .dashboard-card.aktivitas,
        .container .dashboard-card.notifikasi,
        .container .dashboard-card.aktivitas,
        .row .col .dashboard-card.notifikasi,
        .row .col .dashboard-card.aktivitas {
            height: 450px !important;
            max-height: 450px !important;
            min-height: 450px !important;
            overflow: hidden !important;
            display: block !important;
            box-sizing: border-box !important;
            flex: none !important;
            flex-grow: 0 !important;
            flex-shrink: 0 !important;
            flex-basis: auto !important;
        }

        /* Override Bootstrap Grid System */
        .row .col-md-6 .dashboard-card.notifikasi,
        .row .col-md-6 .dashboard-card.aktivitas,
        .row .col-lg-6 .dashboard-card.notifikasi,
        .row .col-lg-6 .dashboard-card.aktivitas,
        .row .col-xl-6 .dashboard-card.notifikasi,
        .row .col-xl-6 .dashboard-card.aktivitas {
            height: 450px !important;
            max-height: 450px !important;
            min-height: 450px !important;
        }

        /* Card Header untuk Fixed Height Cards */
        body .dashboard-card.notifikasi .card-header-custom,
        body .dashboard-card.aktivitas .card-header-custom,
        .dashboard-card.notifikasi .card-header.card-header-custom,
        .dashboard-card.aktivitas .card-header.card-header-custom {
            background-color: white;
            color: var(--primary);
            padding: 18px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.2rem;
            height: 70px !important;
            max-height: 70px !important;
            min-height: 70px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            display: block !important;
            flex: none !important;
        }

        /* Card Body untuk Fixed Height Cards */
        body .dashboard-card.notifikasi .card-body,
        body .dashboard-card.aktivitas .card-body,
        .dashboard-card.notifikasi .card-body:not(.ignore),
        .dashboard-card.aktivitas .card-body:not(.ignore) {
            height: 380px !important;
            max-height: 380px !important;
            min-height: 380px !important;
            padding: 20px !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            display: block !important;
            margin: 0 !important;
            flex: none !important;
            flex-grow: 0 !important;
            flex-shrink: 0 !important;
        }

        /* Scrollable Content Area */
        body .dashboard-card.notifikasi .scrollable-content,
        body .dashboard-card.aktivitas .scrollable-content,
        .dashboard-card.notifikasi .card-body .scrollable-content,
        .dashboard-card.aktivitas .card-body .scrollable-content {
            height: 340px !important;
            max-height: 340px !important;
            min-height: 340px !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-right: 5px !important;
            box-sizing: border-box !important;
            display: block !important;
            flex: none !important;
        }


        .scrollable-content::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .scrollable-content::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .scrollable-content::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* ======================== CARD DOSEN PEMBIMBING - FIXED HEIGHT ======================== */
        /* Card khusus untuk daftar dosen pembimbing dengan scrollable area */
        body .main-content .row.dosen-row .dashboard-card,
        body .main-content .dosen-row .dashboard-card,
        .container .dosen-row .dashboard-card,
        .row.dosen-row .col .dashboard-card,
        .row.dosen-row .col-12 .dashboard-card {
            height: 500px !important;
            max-height: 500px !important;
            min-height: 500px !important;
            overflow: hidden !important;
            display: block !important;
            box-sizing: border-box !important;
            flex: none !important;
            flex-grow: 0 !important;
            flex-shrink: 0 !important;
            flex-basis: auto !important;
        }

        /* Header untuk Card Dosen */
        body .dosen-row .dashboard-card .card-header-custom,
        .row.dosen-row .dashboard-card .card-header-custom {
            background-color: white;
            color: var(--primary);
            padding: 18px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.2rem;
            height: 70px !important;
            max-height: 70px !important;
            min-height: 70px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            display: block !important;
            flex: none !important;
        }

        /* Body untuk Card Dosen */
        body .dosen-row .dashboard-card .card-body,
        .row.dosen-row .dashboard-card .card-body {
            height: 430px !important;
            max-height: 430px !important;
            min-height: 430px !important;
            padding: 20px !important;
            overflow: hidden !important;
            box-sizing: border-box !important;
            display: block !important;
            margin: 0 !important;
            flex: none !important;
            flex-grow: 0 !important;
            flex-shrink: 0 !important;
        }

        /* Scrollable area untuk dosen cards */
        body .dosen-row .dashboard-card .card-body .row,
        .row.dosen-row .dashboard-card .card-body .row {
            height: 330px !important;
            max-height: 330px !important;
            min-height: 330px !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            margin: 0 !important;
            padding-right: 5px !important;
            box-sizing: border-box !important;
        }

        /* Scrollbar untuk dosen row */
        .dosen-row .dashboard-card .card-body .row::-webkit-scrollbar {
            width: 6px;
        }

        .dosen-row .dashboard-card .card-body .row::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .dosen-row .dashboard-card .card-body .row::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .dosen-row .dashboard-card .card-body .row::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* ======================== SPECIFIC CARD HEADERS ======================== */
        /* Card Status PKL */
        .dashboard-card.status-pkl .card-header-custom {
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

        .dashboard-card.status-pkl .card-header-custom i {
            color: var(--secondary) !important;
            margin-right: 10px !important;
            font-size: 1.2rem !important;
        }

        /* Card Status TA */
        .dashboard-card.status-ta .card-header-custom {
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

        .dashboard-card.status-ta .card-header-custom i {
            color: var(--secondary) !important;
            margin-right: 10px !important;
            font-size: 1.2rem !important;
        }

        /* Card Informasi Sidang */
        .dashboard-card.sidang-card .card-header-custom {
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

        .dashboard-card.sidang-card .card-header-custom i {
            color: var(--secondary) !important;
            margin-right: 10px !important;
            font-size: 1.2rem !important;
        }

        /* ======================== UTILITY COMPONENTS ======================== */
        /* Regular card body untuk card tanpa fixed height */
        .dashboard-card:not(.notifikasi):not(.aktivitas) .card-body {
            padding: 20px;
        }





        .progress-custom .progress-bar {
            background-color: var(--secondary);
        }



        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
            color: white;
        }

        .btn-outline-custom:hover {
            background-color: var(--secondary);
            color: white;
        }

        /* Activity items */
        .activity-item {
            display: flex;
            margin-bottom: 18px;
            padding-bottom: 18px;
            border-bottom: 1px solid #f0f4ff;
        }

        .activity-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .activity-icon {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
            background-color: #f0f4ff;
            color: var(--secondary);
            font-size: 1.2rem;
        }

        .activity-content {
            flex-grow: 1;
        }

        .activity-content .fw-semibold {
            color: var(--primary);
        }



        /* ======================== DOSEN COMPONENTS ======================== */
        /* Individual dosen cards dalam scrollable area */
        .dosen-card {
            background-color: white;
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
            height: 100%;
            margin-bottom: 15px;
        }

        .dosen-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(65, 84, 241, 0.15);
        }

        .dosen-header {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0f4ff;
        }

        .dosen-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            background-color: #f0f4ff;
            color: var(--secondary);
            font-size: 1.4rem;
        }

        .dosen-info {
            flex-grow: 1;
        }

        /* Styling untuk dosen dalam scrollable area */
        .dosen-row .dosen-card {
            background-color: #fafbff;
            border: 1px solid #e8ecf7;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            height: auto;
            min-height: 120px;
        }

        .dosen-row .dosen-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(65, 84, 241, 0.12);
            border-color: #d1d9f7;
        }

        .dosen-row .dosen-card:last-child {
            margin-bottom: 0;
        }

        .dosen-role {
            font-size: 0.85rem;
            color: var(--secondary);
            font-weight: 600;
            margin-top: 2px;
        }

        .dosen-detail {
            margin-top: 10px;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .dosen-detail>div {
            margin-bottom: 4px;
        }

        .dosen-detail>div:last-child {
            margin-bottom: 0;
        }

        /* ======================== LAYOUT COMPONENTS ======================== */
        /* Row spacing adjustments */
        .status-row {
            margin-bottom: 15px;
        }

        .dosen-row {
            margin-top: 0;
            margin-bottom: 15px;
        }

        .sidang-row {
            margin-top: 0;
        }

        .notifikasi-row {
            margin-bottom: 15px;
        }

        .aktivitas-row {
            margin-top: 0;
        }

        /* Sidang card specific styling */
        .sidang-card {
            width: 100%;
        }

        .sidang-card .alert-custom {
            padding: 15px;
        }

        .sidang-card .btn-primary-custom {
            margin-top: 10px;
        }

        /* Container untuk kolom kanan */
        .kanan-container {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .sidang-container {
            width: 100%;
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

            /* Dosen card spacing di mobile */
            .dosen-card {
                margin-bottom: 15px;
            }

            /* Fixed height cards disesuaikan untuk mobile */
            .dashboard-card.notifikasi,
            .dashboard-card.aktivitas {
                height: 400px !important;
            }

            .dashboard-card.notifikasi .card-body,
            .dashboard-card.aktivitas .card-body {
                height: 330px;
            }

            .dashboard-card.notifikasi .scrollable-content,
            .dashboard-card.aktivitas .scrollable-content {
                height: 290px;
            }

            /* Card dosen pembimbing di mobile */
            .dosen-row .dashboard-card {
                height: 450px !important;
                max-height: 450px !important;
                min-height: 450px !important;
            }

            .dosen-row .dashboard-card .card-body {
                height: 380px !important;
                max-height: 380px !important;
                min-height: 380px !important;
                padding: 15px !important;
            }

            .dosen-row .dashboard-card .card-body .row {
                height: 290px !important;
                max-height: 290px !important;
                min-height: 290px !important;
            }

            /* Mobile: Kolom dosen jadi full width */
            .dosen-row .col-md-6 {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .dosen-row .dosen-card {
                margin-bottom: 12px;
                padding: 12px;
                min-height: 110px;
            }
        }
    </style>
</head>
