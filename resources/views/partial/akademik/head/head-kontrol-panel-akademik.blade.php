<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kontrol Panel</title>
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
        .sidebar .nav-link.KontrolPanel {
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

        /* ======================== DASHBOARD INFO CARD ======================== */
        .dashboard-info-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin: 20px 12px;
        }

        .dashboard-card-status {
            flex: 1 1 100%;
            background-color: #ffffff;
            border-radius: 10px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            animation: fadeIn 0.4s ease forwards;
        }

        .dashboard-card-status:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .card-header-custom {
            background-color: transparent;
            color: var(--primary);
            padding: 16px 0 10px;
            font-weight: 700;
            font-size: 1.15rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #f0f4ff;
        }

        .card-header-custom i {
            font-size: 1.4rem;
            color: var(--secondary);
        }

        /* ======================== BUTTON CUSTOM ======================== */
        .btn-primary-custom,
        .btn-success-custom {
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: #fff;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        .btn-success-custom {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
        }

        .btn-success-custom:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        /* ======================== TEKS DAN LINK ======================== */
        .dashboard-card-status p {
            margin: 0;
            font-size: 0.95rem;
            color: #777;
            font-weight: 600;
        }

        .dashboard-card-status a {
            font-weight: 600;
            color: var(--secondary);
            text-decoration: underline;
        }

        .dashboard-card-status a:hover {
            color: #1c2cc5;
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

            .dashboard-info-cards {
                flex-direction: column;
                gap: 15px;
                margin: 12px;
            }

            .dashboard-card-info {
                width: 100%;
                flex: 1 1 100%;
            }


        }
    </style>
</head>
