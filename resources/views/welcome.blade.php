    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8">
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <title>SiBimo POSLA</title>
        <meta name="description" content="">
        <meta name="keywords" content="">

        <!-- Favicons -->
        <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
        <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com" rel="preconnect">
        <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
        <link
            href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
            rel="stylesheet">

        <!-- Vendor CSS Files -->
        <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

        <!-- Main CSS File -->
        <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

        <!-- =======================================================
    * Template Name: FlexStart
    * Template URL: https://bootstrapmade.com/flexstart-bootstrap-startup-template/
    * Updated: Nov 01 2024 with Bootstrap v5.3.3
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
    </head>

    <body class="index-page">

        <header id="header" class="header d-flex align-items-center fixed-top">
            <div class="container-fluid container-xl position-relative d-flex align-items-center">

                <a href="{{ route('lanpage') }}" class="logo d-flex align-items-center me-auto">
                    <!-- Uncomment the line below if you also wish to use an image logo -->
                    <img src="{{ asset('assets/img/logo.png') }}" alt="">
                    <h1 class="sitename">SiBimo</h1>
                </a>

                <nav id="navmenu" class="navmenu">
                    <ul>
                        <li><a href="#hero" class="active">Beranda<br></a></li>
                        <li><a href="#services">Pengumuman</a></li>
                        <li><a href="#portfolio">Panduan</a></li>
                    </ul>
                    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
                </nav>

                <a class="btn-getstarted flex-md-shrink-0" href="{{ route('login') }}">Login</a>

            </div>
        </header>

        <main class="main">

            <!-- Hero Section -->
            <section id="hero" class="hero section">

                <div class="container">
                    <div class="row gy-4">
                        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                            <h1 data-aos="fade-up">Sistem Informasi Bimbingan Praktik Kerja Lapangan dan Tugas Akhir
                            </h1>
                            <p data-aos="fade-up" data-aos-delay="100">Website pengelola aktivitas bimbingan PKL dan TA
                                Politeknik Sawunggalih Aji</p>
                            <div class="d-flex flex-column flex-md-row" data-aos="fade-up" data-aos-delay="200">
                                <a class="btn-get-started" href="{{ route('login') }}">Login <i
                                        class="bi bi-arrow-right"></i></a>
                                {{-- <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8"
                                    class="glightbox btn-watch-video d-flex align-items-center justify-content-center ms-0 ms-md-4 mt-4 mt-md-0"><i
                                        class="bi bi-play-circle"></i><span>Watch Video</span></a> --}}
                            </div>
                        </div>
                        <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out">
                            <img src="{{ asset('assets/img/icon-lanpage.svg') }}" class="img-fluid animated"
                                alt="">
                        </div>
                    </div>
                </div>

            </section><!-- /Hero Section -->

            <!-- informasi Section -->
            <section id="services" class="services section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Informasi</h2>
                    <p>Informasi Akademik Terbaru<br></p>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4">

                        {{-- konten pengumuman --}}

                        @if ($informasi)
                            <div class="col-12 d-flex justify-content-center" data-aos="fade-up">
                                <div class="responsive-iframe-wrapper">
                                    <iframe src="{{ asset('storage/' . $informasi->file_path) }}" frameborder="0">
                                    </iframe>
                                </div>
                            </div>
                        @else
                            <div class="col-12">
                                <p class="text-muted fst-italic">Belum ada informasi akademik yang diunggah.</p>
                            </div>
                        @endif


                    </div>

                </div>

            </section><!-- /Services Section -->

            <!-- Panduan Section -->
            <section id="portfolio" class="portfolio section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Panduan</h2>
                </div><!-- End Section Title -->

                <div class="container">

                    <div class="row gy-4">

                        <div class="col-lg-6" data-aos="fade-up">
                            <h3>Panduan PKL</h3>
                            @if ($panduanPkl || $panduanGabungan)
                                @php
                                    $filePanduanPkl = $panduanPkl ?: $panduanGabungan;
                                @endphp
                                @if (!$panduanPkl)
                                    <p class="text-muted">Menggunakan panduan gabungan yang diunggah sebelumnya.</p>
                                @endif
                                <div class="responsive-iframe-wrapper">
                                    <iframe src="{{ asset('storage/' . $filePanduanPkl->file_path) }}" title="Panduan PKL">
                                    </iframe>
                                </div>
                            @else
                                <p class="text-muted fst-italic">Belum ada panduan PKL yang diunggah.</p>
                            @endif
                        </div>

                        <div class="col-lg-6" data-aos="fade-up">
                            <h3>Panduan TA</h3>
                            @if ($panduanTa || $panduanGabungan)
                                @php
                                    $filePanduanTa = $panduanTa ?: $panduanGabungan;
                                @endphp
                                @if (!$panduanTa)
                                    <p class="text-muted">Menggunakan panduan gabungan yang diunggah sebelumnya.</p>
                                @endif
                                <div class="responsive-iframe-wrapper">
                                    <iframe src="{{ asset('storage/' . $filePanduanTa->file_path) }}" title="Panduan TA">
                                    </iframe>
                                </div>
                            @else
                                <p class="text-muted fst-italic">Belum ada panduan TA yang diunggah.</p>
                            @endif
                        </div>

                    </div>

                </div><br><br>

                <div class="container">

                    <div class="isotope-layout" data-default-filter="*" data-layout="masonry">
                        <div class="container section-title" data-aos="fade-up">
                            <p>Panduan Penggunaan Sistem</p>
                        </div>
                        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>Mahasiswa</h4>
                                        <p>Video panduan penggunaan sistem role Mahasiswa</p>
                                        <a href="{{ asset('tutorial/tutor.mp4') }}" target="blank"
                                            title="More Details" class="details-link"><i
                                                class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>Kaprodi</h4>
                                        <p>Video panduan penggunaan sistem role Kaprodi</p>
                                        <a href="#" target="blank" title="More Details"
                                            class="details-link"><i class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>Dosen Pembimbing</h4>
                                        <p>Video panduan penggunakan sistem role Dosen Pembimbing</p>
                                        <a href="#" target="blank" title="More Details"
                                            class="details-link"><i class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-books">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>Akademik</h4>
                                        <p>Video panduan penggunaan sistem role Akademik</p>
                                        <a href="#" target="blank" title="More Details"
                                            class="details-link"><i class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>UPT Perpustakaan</h4>
                                        <p>Video panduan penggunaan sistem role UPT Perpustakaan</p>
                                        <a href="#" target="blank" title="More Details"
                                            class="details-link"><i class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                                <div class="portfolio-content h-100">
                                    <img src="{{ asset('assets/img/portfolio/tutorial.png') }}" class="img-fluid"
                                        alt="">
                                    <div class="portfolio-info">
                                        <h4>Direktur</h4>
                                        <p>Video panduan penggunaan sistem role Direktur</p>
                                        <a href="#" target="blank" title="More Details"
                                            class="details-link"><i class="bi bi-link-45deg"></i></a>
                                    </div>
                                </div>
                            </div><!-- End Portfolio Item -->

                            <!-- End Portfolio Item -->

                        </div><!-- End Portfolio Container -->

                    </div>

                </div>

            </section><!-- /Portfolio Section -->
        </main>

        <footer id="footer" class="footer">

            <div class="container footer-top">
                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6 footer-about">
                        <a href="index.html" class="d-flex align-items-center">
                            <span class="sitename">SiBimo</span>
                        </a>
                        <div class="footer-contact pt-3">
                            <p>Politeknik Sawunggalih Aji</p>
                            <p>Jl. Wismo Aji No. 8 , Kutoarjo</p>
                            <p class="mt-3"><strong>Telepon:</strong> <span>08560100027000</span></p>
                            <p><strong>Email:</strong> <span>polsa@ac.id</span></p>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-3 footer-links">
                        <h4>Useful Links</h4>
                        <ul>
                            <li><i class="bi bi-chevron-right"></i> <a href="#">Beranda</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="https://polsa.ac.id/">Informasi
                                    Kampus</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a href="https://pmb.polsa.ac.id/">PMB</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a
                                    href="https://elearning.polsa.ac.id/">E-Learning</a></li>
                            <li><i class="bi bi-chevron-right"></i> <a
                                    href="https://e-journal.polsa.ac.id/">E-Journal</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        <h4>Follow Us</h4>
                        <p>Ikuti kami untuk mendapatkan informasi terbaru seputar sistem informasi bimbingan pkl dan ta
                            dan pengumuman penting lainnya!</p>
                        <div class="social-links d-flex">
                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container copyright text-center mt-4">
                <p>© <span>Copyright</span> <strong class="px-1 sitename">SiBimo</strong> <span>Politeknik Sawunggalih
                        Aji</span></p>
            </div>

        </footer>

        <!-- Scroll Top -->
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
                class="bi bi-arrow-up-short"></i></a>

        <!-- Vendor JS Files -->
        <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
        <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
        <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
        <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

        <!-- Main JS File -->
        <script src="{{ asset('assets/js/main.js') }}"></script>

    </body>

    </html>
