<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Berita & Informasi') ?> - Admin LPM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172b4d;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 15px;
        }

        .sidebar h5 {
            color: white;
            padding: 0 12px 22px;
        }

        .sidebar a {
            display: block;
            color: #dce4f2;
            text-decoration: none;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #29466f;
            color: white;
        }

        .sidebar i {
            width: 25px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .content-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h5><i class="fas fa-building"></i> ADMIN LPM</h5>

    <a href="<?= site_url('admin/dashboard') ?>">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>

    <a href="<?= site_url('admin/profil') ?>">
        <i class="fas fa-building"></i> Profil LPM
    </a>

    <a href="<?= site_url('admin/staf') ?>">
        <i class="fas fa-user-tie"></i> Data Staf
    </a>

    <a href="<?= site_url('admin/informasi') ?>" class="active">
        <i class="fas fa-newspaper"></i> Berita & Informasi
    </a>

    <a href="<?= site_url('admin/kategori') ?>">
        <i class="fas fa-tags"></i> Kategori Dokumen
    </a>

    <a href="<?= site_url('admin/dokumen') ?>">
        <i class="fas fa-file-lines"></i> Kelola Dokumen
    </a>

    <a href="<?= site_url('admin/saran') ?>">
        <i class="fas fa-inbox"></i> Saran Masuk
    </a>

    <a href="<?= site_url('admin/laporan') ?>">
        <i class="fas fa-file-pdf"></i> Laporan PDF
    </a>

    <a href="<?= site_url('admin/pengaturan') ?>">
        <i class="fas fa-user-gear"></i> Pengaturan Akun
    </a>
</div>

<div class="main">
    <?= $this->renderSection('content') ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
