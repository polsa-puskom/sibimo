<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ujian TA</title>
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
        .sidebar .nav-link.JadwalUjian {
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


        /* ======================== CARD WRAPPER SIDANG ======================== */
        .dashboard-card-status {
            background-color: #ffffff;
            border-radius: 10px;
            border: 1px solid #e4e9f7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin: 0 12px 20px;
            transition: all 0.3s ease-in-out;
            animation: fadeIn 0.4s ease forwards;
        }

        /* ======================== CARD HEADER CUSTOM ======================== */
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

        /* ======================== SIDANG CARD ======================== */
        .dashboard-card-status+.row {
            margin-top: 10px;
        }

        .card.shadow-sm {
            border: 1px solid #e6ecff;
            border-radius: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
            height: 100%;
            position: relative;
        }

        .card.shadow-sm:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .card.shadow-sm h5 {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 10px;
        }

        .card.shadow-sm h5::before {
            /* Bootstrap Icon: mortarboard */
            font-family: "Bootstrap-icons";
            font-weight: normal;
            display: inline-block;
            margin-right: 8px;
            font-size: 1.2rem;
            color: var(--secondary);
        }

        .card.shadow-sm p {
            font-size: 0.95rem;
            color: #555;
            margin-bottom: 6px;
        }

        .card-header-custom i {
            color: var(--secondary);
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* ======================== CUSTOM BUTTON ======================== */
        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: #fff;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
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

        .text-theme-primary {
            color: var(--primary) !important;
        }

        .text-theme-secondary {
            color: var(--secondary) !important;
        }

        .alert.jadwal-alert {
            margin-left: 20px;
            margin-right: 20px;
            padding: 12px 20px;
            font-size: 0.95rem;
            border-left: 4px solid var(--secondary);
            background-color: #f0f4ff;
            color: #333;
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

            /* Card per mahasiswa agar full-width */
            .card.shadow-sm {
                padding: 15px;
                margin-bottom: 20px;
                width: 100%;
            }

            /* Heading dan teks agar tidak terlalu besar */
            .card.shadow-sm h5 {
                font-size: 1.1rem;
            }

            .dashboard-header h2 {
                font-size: 1.5rem;
            }

            .card.shadow-sm p {
                font-size: 0.9rem;
            }

            /* Tombol agar menyesuaikan ruang sempit */
            .card.shadow-sm .btn {
                width: 100%;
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

            .dashboard-header h2 {
                font-size: 1.4rem;
            }

            .card.shadow-sm {
                padding: 15px;
                margin-bottom: 20px;
            }

            .card.shadow-sm h5 {
                font-size: 1rem;
            }

            .card.shadow-sm p {
                font-size: 0.9rem;
            }

            .btn-primary-custom {
                width: 100%;
                text-align: center;
                font-size: 0.95rem;
            }

            .card.shadow-sm h5::before {
                font-size: 1rem;
            }

            .card-container-scrollable {
                max-height: 400px;
            }
        }
    </style>
</head>
