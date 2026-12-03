<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Bimbingan</title>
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
        .sidebar .nav-link.BimbinganFB {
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

        /* ======================== CARD CONTAINER ======================== */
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
            color: var(--primary);
            padding: 16px 20px;
            border-bottom: 1px solid #f0f4ff;
            font-weight: 700;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
        }

        .card-header-custom i {
            color: var(--secondary);
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* ======================== MAHASISWA BIMBINGAN CARD ======================== */
        .card.shadow-sm {
            border: 1px solid #e6ecff;
            border-radius: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: #ffffff;
        }

        .card.shadow-sm:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }

        .card h5 {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .card p {
            margin-bottom: 6px;
            font-size: 0.95rem;
        }

        .dashboard-card-status .card-body {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* ======================== BUTTON STYLE ======================== */
        .btn-primary-custom,
        .btn-success,
        .btn-danger {
            font-weight: 600;
            border-radius: 6px;
            padding: 8px 16px;
        }

        .btn-primary-custom {
            background-color: var(--secondary);
            border-color: var(--secondary);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        /* ======================== MODAL STYLING ======================== */
        .modal-content {
            border-radius: 10px;
            border: none;
        }

        .modal-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e0e0e0;
        }

        .modal-title {
            font-weight: 700;
            color: var(--primary);
        }

        .modal-body p,
        .modal-body li {
            font-size: 0.95rem;
        }

        /* ======================== FORM INSIDE MODAL ======================== */
        .modal-body label {
            font-weight: 600;
            color: var(--primary);
        }

        .modal-body input,
        .modal-body textarea {
            border-radius: 6px;
            border: 1px solid #dbe2f0;
            padding: 8px 12px;
        }

        .modal-body input:focus,
        .modal-body textarea:focus {
            border-color: var(--secondary);
            box-shadow: 0 0 0 0.2rem rgba(65, 84, 241, 0.1);
        }

        /* ======================== TINJAU CARD ENHANCEMENT ======================== */
        .card.shadow-sm {
            padding: 20px;
            border: 1px solid #e4e9f7;
            border-radius: 12px;
            background-color: #fdfdff;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease-in-out;
        }

        .card.shadow-sm:hover {
            background-color: #f7f9ff;
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
        }

        .card.shadow-sm p i,
        .card.shadow-sm h5 i {
            color: var(--secondary);
            margin-right: 6px;
        }

        /* ======================== TOMBOL TINJAU & LINK FILE ======================== */
        .card .btn-primary {
            background-color: var(--secondary);
            border-color: var(--secondary);
            font-weight: 600;
            transition: all 0.3s;
        }

        .card .btn-primary:hover {
            background-color: #2c42e0;
            border-color: #2c42e0;
        }

        .card a {
            font-weight: 600;
            color: var(--secondary);
            text-decoration: none;
            transition: color 0.3s;
        }

        .card a:hover {
            color: #2c42e0;
            text-decoration: underline;
        }

        .alert.bimbingan-alert {
            margin-left: 20px;
            margin-right: 20px;
            padding: 12px 20px;
            font-size: 0.95rem;
            border-left: 4px solid var(--secondary);
            background-color: #f0f4ff;
            color: #333;
        }

        /* ======================== MODAL ENHANCEMENT ======================== */
        .modal-content {
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        .modal-header {
            background-color: #f1f4ff;
            border-bottom: 1px solid #e0e6f7;
            padding: 20px;
        }

        .modal-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .modal-body {
            background-color: #ffffff;
            padding: 20px 24px;
        }

        .modal-body h6 {
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .modal-body p {
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .modal-body a {
            color: var(--secondary);
            font-weight: 600;
        }

        .modal-body a:hover {
            color: #2c42e0;
        }

        /* ======================== MODAL BUTTON ======================== */
        .modal-body .btn-danger,
        .modal-body .btn-success {
            padding: 10px 20px;
            font-weight: 600;
            border-radius: 6px;
        }

        .modal-body .btn-danger:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }

        .modal-body .btn-success:hover {
            background-color: #218c74;
            border-color: #218c74;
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

            .card.shadow-sm p {
                font-size: 0.9rem;
            }

            /* Tombol agar menyesuaikan ruang sempit */
            .card.shadow-sm .btn {
                width: 100%;
                margin-top: 10px;
            }

            /* Modal dialog responsive */
            .modal-dialog.modal-lg {
                max-width: 95%;
                margin: 1.5rem auto;
            }

            /* Responsive layout spacing inside modal */
            .modal-body {
                padding: 15px;
            }

            .modal-body p {
                font-size: 0.9rem;
            }

            .modal-header,
            .modal-footer {
                padding: 12px 15px;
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

            .modal-dialog {
                margin: 1.75rem auto;
                max-width: 95%;
            }

            .modal-body {
                padding: 15px;
            }

            .card.shadow-sm {
                padding: 15px;
            }
        }
    </style>
</head>
