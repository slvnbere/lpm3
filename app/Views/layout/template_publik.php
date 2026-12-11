
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LPM STBA JIA'; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --navy-primary: #0A2540;
            --gold-accent: #FFC107;
        }

        /* =====================================
           GLOBAL STYLE
        ===================================== */

        .bg-navy {
            background-color: var(--navy-primary) !important;
        }

        .text-navy {
            color: var(--navy-primary) !important;
        }

        .text-gold {
            color: var(--gold-accent) !important;
        }

        .btn-gold {
            background-color: var(--gold-accent);
            color: #000;
            font-weight: 600;
            border: 1px solid var(--gold-accent);
        }

        .btn-gold:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            color: #000;
        }

        .hover-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }

        /* =====================================
           NAVBAR UTAMA
        ===================================== */

        .navbar {
            min-height: 82px;
        }

        .navbar .container {
            max-width: 1640px;
            width: calc(100% - 50px);
        }

        /* LOGO DAN NAMA LEMBAGA */

        .navbar-brand {
            display: flex;
            align-items: center;
            flex-shrink: 0;
            margin-right: 22px;
        }

        .navbar-brand img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        .navbar-brand span {
            font-size: 27px !important;
            line-height: 1.1;
        }

        .navbar-brand small {
            font-size: 10px !important;
            letter-spacing: 0.4px;
            line-height: 1.5;
        }

        /* MENU NAVIGASI */

        .navbar-collapse {
            min-width: 0;
        }

        .navbar-nav {
            gap: 2px !important;
            align-items: center;
        }

        .navbar-nav .nav-item {
            flex-shrink: 0;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            padding: 9px 8px !important;
            transition: color 0.2s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--gold-accent) !important;
        }

        /* DROPDOWN MENU */

        .navbar-nav .dropdown-menu {
            border: none;
            border-radius: 9px;
            padding: 8px;
            min-width: 210px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .navbar-nav .dropdown-item {
            font-size: 14px;
            padding: 9px 13px;
            border-radius: 5px;
            transition: all 0.2s ease;
        }

        .navbar-nav .dropdown-item:hover {
            background-color: #f1f4f7;
            color: var(--navy-primary);
        }

        /* =====================================
           AKUN SAYA
        ===================================== */

        .navbar-nav a[href*="akun-saya"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            white-space: nowrap;
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        /* =====================================
           TOMBOL LOGOUT
        ===================================== */

        .navbar-nav .btn-outline-light {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            white-space: nowrap;
            font-size: 14px;
            padding: 9px 17px !important;
            border-radius: 8px;
            margin-left: 5px !important;
            transition: all 0.2s ease;
        }

        .navbar-nav .btn-outline-light:hover {
            background-color: var(--gold-accent);
            border-color: var(--gold-accent);
            color: var(--navy-primary);
        }

        /* =====================================
           RESPONSIVE DESKTOP / LAPTOP
        ===================================== */

        @media (max-width: 1399.98px) {

            .navbar .container {
                width: calc(100% - 30px);
            }

            .navbar-brand {
                margin-right: 10px;
            }

            .navbar-brand img {
                height: 39px;
            }

            .navbar-brand span {
                font-size: 24px !important;
            }

            .navbar-brand small {
                font-size: 9px !important;
            }

            .navbar-nav {
                gap: 0 !important;
            }

            .navbar-nav .nav-link {
                font-size: 12.5px;
                padding-left: 5px !important;
                padding-right: 5px !important;
            }

            .navbar-nav a[href*="akun-saya"] {
                padding-left: 6px !important;
                padding-right: 6px !important;
            }

            .navbar-nav .btn-outline-light {
                font-size: 12.5px;
                padding: 8px 11px !important;
                margin-left: 3px !important;
            }
        }

        /* =====================================
           RESPONSIVE TABLET
        ===================================== */

        @media (max-width: 991.98px) {

            .navbar .container {
                width: 100%;
                padding-left: 15px;
                padding-right: 15px;
            }

            .navbar-brand {
                margin-right: 10px;
            }

            .navbar-nav {
                align-items: flex-start !important;
                padding-top: 12px;
                padding-bottom: 10px;
                gap: 3px !important;
            }

            .navbar-nav .nav-link {
                font-size: 14px;
                padding: 9px 10px !important;
            }

            .navbar-nav a[href*="akun-saya"] {
                justify-content: flex-start;
            }

            .navbar-nav .btn-outline-light {
                margin: 7px 0 0 8px !important;
                font-size: 14px;
                padding: 9px 16px !important;
            }

            .navbar-nav .dropdown-menu {
                box-shadow: none;
                border-radius: 6px;
            }
        }

        /* =====================================
           RESPONSIVE HP
        ===================================== */

        @media (max-width: 575.98px) {

            .navbar {
                min-height: 70px;
            }

            .navbar-brand img {
                height: 36px;
            }

            .navbar-brand span {
                font-size: 23px !important;
            }

            .navbar-brand small {
                font-size: 9px !important;
            }

            .navbar-toggler {
                padding: 5px 9px;
            }
        }

    </style>
</head>

<body>

    <!-- =====================================
         HEADER DAN NAVIGASI
    ====================================== -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm py-2">

        <div class="container">

            <!-- LOGO DAN NAMA LEMBAGA -->

            <a class="navbar-brand d-flex align-items-center"
               href="<?= base_url(); ?>">

                <img src="<?= base_url('assets/img/logo-jia.png'); ?>"
                     alt="Logo STBA JIA"
                     height="42"
                     class="me-2">

                <div class="vr mx-2 bg-secondary d-none d-sm-block"
                     style="height: 35px; opacity: 0.5;"></div>

                <div class="lh-1 ms-1">

                    <span class="fw-bold fs-4 d-block text-white">
                        lpm
                    </span>

                    <small class="text-light opacity-75 fw-semibold">
                        Lembaga Penjaminan Mutu<br>STBA JIA
                    </small>

                </div>

            </a>

            <!-- TOMBOL RESPONSIVE -->

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- MENU NAVIGASI -->

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav ms-auto gap-2 align-items-lg-center">

                    <!-- BERANDA -->

                    <li class="nav-item">

                        <a class="nav-link text-white fw-semibold"
                           href="<?= base_url(); ?>">

                            Beranda

                        </a>

                    </li>

                    <!-- TENTANG KAMI -->

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-white"
                           href="#"
                           data-bs-toggle="dropdown">

                            Tentang Kami

                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="<?= base_url('profil'); ?>">
                                    Profil & Sambutan
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('struktur'); ?>">
                                    Struktur Organisasi
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('visi-misi'); ?>">
                                    Visi, Misi & Tujuan
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- AKREDITASI -->

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-white"
                           href="#"
                           data-bs-toggle="dropdown">

                            Akreditasi

                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="<?= base_url('akreditasi/apt'); ?>">
                                    APT (Sertifikat & SK)
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('akreditasi/aps-sastra-inggris'); ?>">
                                    APS Sastra Inggris
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('akreditasi/aps-sastra-jepang'); ?>">
                                    APS Sastra Jepang
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- DOKUMEN MUTU -->

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-white"
                           href="#"
                           data-bs-toggle="dropdown">

                            Dokumen Mutu

                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="<?= base_url('penetapan'); ?>">
                                    1. Penetapan
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('evaluasi'); ?>">
                                    2. Evaluasi
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('pengendalian'); ?>">
                                    3. Pengendalian
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('peningkatan'); ?>">
                                    4. Peningkatan
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- DAMPAK TRIDHARMA -->

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-white"
                           href="#"
                           data-bs-toggle="dropdown">

                            Dampak Tridharma

                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="<?= base_url('dampak/pendidikan'); ?>">
                                    1. Dampak Pendidikan
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('dampak/penelitian'); ?>">
                                    2. Dampak Penelitian
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="<?= base_url('dampak/pkm'); ?>">
                                    3. Dampak PkM
                                </a>
                            </li>

                        </ul>

                    </li>

                    <!-- AKUN SAYA KHUSUS USER LOGIN -->

                    <?php if (
                        session()->has('username') &&
                        !session()->get('is_admin')
                    ) : ?>

                        <li class="nav-item">

                            <a class="nav-link text-white fw-semibold"
                               href="<?= base_url('akun-saya'); ?>">

                                <i class="fas fa-user-circle me-1"></i>

                                Akun Saya

                            </a>

                        </li>

                    <?php endif; ?>

                    <!-- LOGOUT -->

                    <?php if (session()->has('username')) : ?>

                        <li class="nav-item">

                            <a class="btn btn-outline-light ms-lg-2 px-3"
                               href="<?= base_url('logout'); ?>"
                               onclick="return confirm('Apakah kamu yakin ingin logout?');">

                                <i class="fas fa-sign-out-alt me-1"></i>

                                Logout

                            </a>

                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

    </nav>

    <!-- =====================================
         KONTEN HALAMAN
    ====================================== -->

    <main>

        <?= $this->renderSection('content'); ?>

    </main>

    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="bg-navy text-white pt-5 pb-3 mt-5 border-top border-warning">

        <div class="container text-center text-md-start">

            <div class="row g-4">

                <div class="col-md-6">

                    <h5 class="text-gold fw-bold">
                        LPM STBA JIA
                    </h5>

                    <p class="small text-light">
                        Lembaga Penjaminan Mutu Sekolah Tinggi Bahasa Asing JIA Bekasi.
                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    <p class="small text-light">
                        Jl. Cut Mutia No.16A, Bekasi<br>
                        Email: lpm@stba-jia.ac.id
                    </p>

                </div>

            </div>

            <hr class="border-secondary">

            <div class="text-center small text-light">

                Copyright &copy; 2026 LPM STBA JIA. All Rights Reserved.

            </div>

        </div>

    </footer>

    <!-- BOOTSTRAP JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>