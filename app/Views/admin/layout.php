<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin LPM STBA JIA'); ?> - Admin LPM</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #0a1a3f; --navy-2: #0f2a66; --blue: #2563eb; --blue-2: #3b82f6;
            --blue-3: #1d4ed8; --sky: #60a5fa;
            --card: #ffffff; --page-top: #f5f9ff; --page-bottom: #ffffff;
            --ice: #eff6ff; --ice-2: #dbeafe; --line: #dbe5f5; --line-soft: #eef3fb;
            --ink: #0b1b3b; --muted: #64748b; --side-text: #b6c6ec; --side-sub: #8fa6dc;
            --danger-text: #fecaca;
            --blue-2-rgb: 59, 130, 246; --sky-rgb: 96, 165, 250; --navy-2-rgb: 15, 42, 102;
            --danger-rgb: 239, 68, 68;
        }
        * { -webkit-font-smoothing: antialiased; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 400px at 100% -10%, var(--ice-2) 0%, transparent 60%),
                linear-gradient(180deg, var(--page-top) 0%, var(--page-bottom) 60%);
            background-attachment: fixed;
        }
        .sidebar {
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-2) 55%, var(--blue-3) 130%);
            color: var(--side-text);
        }
        .brand-mark {
            width: 40px; height: 40px; border-radius: 12px; display: grid; place-items: center;
            color: #fff; font-size: 1.1rem; background: linear-gradient(135deg, var(--sky), var(--blue));
            box-shadow: 0 6px 16px rgba(var(--blue-2-rgb), .45);
        }
        .nav-link-x {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px; margin-bottom: 4px;
            border-radius: 12px; color: var(--side-text); text-decoration: none;
            font-size: .9rem; font-weight: 500; transition: background .2s, color .2s, transform .2s;
        }
        .nav-link-x i { width: 18px; text-align: center; }
        .nav-link-x:hover { background: rgba(255,255,255,.09); color: #fff; transform: translateX(3px); }
        .nav-link-x.active {
            color: #fff; font-weight: 600;
            background: linear-gradient(90deg, rgba(var(--sky-rgb), .35), rgba(var(--sky-rgb), .08));
            box-shadow: inset 3px 0 0 var(--sky);
        }
        .nav-link-x.logout:hover { background: rgba(var(--danger-rgb), .18); color: var(--danger-text); }
        .topbar { background: linear-gradient(90deg, var(--navy), var(--navy-2)); color: #fff; }

        .content-card {
            background: var(--card); border: 1px solid var(--line); border-radius: 20px;
            padding: 25px; box-shadow: 0 1px 2px rgba(var(--navy-2-rgb), .04);
        }
        .table thead th { font-size: .75rem; font-weight: 700; color: var(--muted); }
        .table tbody tr:hover { background: var(--ice); }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--sky); outline-offset: 2px; }
    </style>
</head>
<body>

<?php
$menu = [
    ['admin/dashboard',  'fa-chart-line', 'Dashboard'],
    ['admin/profil',     'fa-building',   'Profil LPM'],
    ['admin/staf',       'fa-user-tie',   'Data Staf'],
    ['admin/informasi',  'fa-newspaper',  'Berita & Informasi'],
    ['admin/kategori',   'fa-tags',       'Kategori Dokumen'],
    ['admin/dokumen',    'fa-file-lines', 'Kelola Dokumen'],
    ['admin/saran',      'fa-inbox',      'Saran Masuk'],
    ['admin/laporan',    'fa-file-pdf',   'Laporan PDF'],
];

$currentPage = service('uri')->getSegment(2) ?: 'dashboard';

// Isi sidebar dipakai di desktop & offcanvas mobile
ob_start(); ?>
    <div>
        <div class="d-flex align-items-center gap-3 px-2 mb-4">
            <div class="brand-mark"><i class="fas fa-shield-halved"></i></div>
            <div>
                <div class="fw-bold text-white lh-sm">LPM STBA JIA</div>
                <small style="color:var(--side-sub);">Panel Administrator</small>
            </div>
        </div>
        <nav>
            <?php foreach ($menu as [$url, $ikon, $teks]) : ?>
                <a href="<?= site_url($url); ?>"
                   class="nav-link-x <?= basename($url) === $currentPage ? 'active' : ''; ?>">
                    <i class="fas <?= $ikon; ?>"></i><?= $teks; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="pt-3 mt-3" style="border-top:1px solid rgba(255,255,255,.14);">
        <a href="<?= site_url('logout'); ?>" class="nav-link-x logout">
            <i class="fas fa-right-from-bracket"></i>Logout
        </a>
    </div>
<?php $sidebarHtml = ob_get_clean(); ?>

<!-- Topbar mobile -->
<div class="topbar d-md-none d-flex align-items-center justify-content-between px-3 py-3">
    <div class="fw-bold"><i class="fas fa-shield-halved me-2 text-info"></i>LPM STBA JIA</div>
    <button class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas"
            data-bs-target="#menuMobile" aria-label="Buka menu">
        <i class="fas fa-bars"></i>
    </button>
</div>

<div class="offcanvas offcanvas-start sidebar d-md-none" tabindex="-1" id="menuMobile" style="width:280px;">
    <div class="offcanvas-body d-flex flex-column justify-content-between p-3">
        <?= $sidebarHtml; ?>
    </div>
</div>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 p-3 sidebar d-none d-md-flex flex-column justify-content-between">
            <?= $sidebarHtml; ?>
        </aside>

        <main class="col-md-9 col-lg-10 px-3 px-lg-4 py-4">
            <?= $this->renderSection('content'); ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts'); ?>
</body>
</html>