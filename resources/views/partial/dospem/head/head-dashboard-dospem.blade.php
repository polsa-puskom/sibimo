<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Dosen</title>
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

        /* ======================== DASHBOARD DOSPEM ======================== */
        .dashboard-dospem-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 0 12px 20px;
        }

        .dashboard-card-info {
            flex: 1 1 30%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 20px;
            border: 1px solid #e4e9f7;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: start;
            min-width: 250px;
        }

        .dashboard-card-info h5 {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .dashboard-card-info .info-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
        }

        .dashboard-card-info .info-icon {
            font-size: 2rem;
            color: var(--secondary);
            margin-right: 10px;
        }

        .dashboard-card-informasi {
            flex: 1 1 100%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid #e4e9f7;
            padding: 0;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeIn 0.5s ease forwards;
            margin: 0 12px 20px;
        }

        .dashboard-card-informasi .card-header-custom {
            background-color: transparent;
            color: var(--primary);
            padding: 18px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
        }

        .dashboard-card-informasi .card-header-custom i {
            color: var(--secondary);
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Scrollable area di dalam card */
        .scrollable-card {
            max-height: 280px;
            overflow-y: auto;
            padding: 20px;
        }

        .scrollable-card::-webkit-scrollbar {
            width: 6px;
        }

        .scrollable-card::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 3px;
        }

        /* ======================== ALERT JADWAL ======================== */
        .jadwal-alert {
            margin: 0 12px;
            padding: 15px 20px;
            background-color: #f0f4ff;
            border: 1px solid #cfd9ff;
            border-radius: 8px;
            color: #3a3f58;
            font-size: 0.95rem;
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
