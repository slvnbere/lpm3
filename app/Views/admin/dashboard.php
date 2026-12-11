<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Dashboard Admin - LPM STBA JIA'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
                * { -webkit-font-smoothing: antialiased; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(900px 400px at 100% -10%, var(--ice-2) 0%, transparent 60%),
                linear-gradient(180deg, var(--page-top) 0%, var(--page-bottom) 60%);
            background-attachment: fixed;
        }

        /* ===== Sidebar ===== */
        .sidebar {
            position: sticky; top: 0; height: 100vh; overflow-y: auto;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-2) 55%, var(--blue-3) 130%);
            color: var(--side-text);
        }
        .brand-mark {
            width: 40px; height: 40px; border-radius: 12px;
            display: grid; place-items: center; color: #fff; font-size: 1.1rem;
            background: linear-gradient(135deg, var(--sky), var(--blue));
            box-shadow: 0 6px 16px rgba(var(--blue-2-rgb), .45);
        }
        .nav-link-x {
            position: relative; display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; margin-bottom: 4px; border-radius: 12px;
            color: var(--side-text); text-decoration: none; font-size: .9rem; font-weight: 500;
            transition: background .2s, color .2s, transform .2s;
        }
        .nav-link-x i { width: 18px; text-align: center; transition: transform .2s; }
        .nav-link-x:hover { background: rgba(255, 255, 255, .09); color: #fff; transform: translateX(3px); }
        .nav-link-x:hover i { transform: scale(1.15); }
        .nav-link-x.active {
            color: #fff; font-weight: 600;
            background: linear-gradient(90deg, rgba(var(--sky-rgb), .35), rgba(var(--sky-rgb), .08));
            box-shadow: inset 3px 0 0 var(--sky);
        }
        .nav-link-x.logout:hover { background: rgba(var(--danger-rgb), .18); color: var(--danger-text); }

        /* ===== Hero ===== */
        .hero {
            position: relative; overflow: hidden; border-radius: 22px; color: #fff;
            padding: 28px 32px;
            background: linear-gradient(120deg, var(--navy) 0%, var(--navy-2) 40%, var(--blue) 100%);
            box-shadow: 0 18px 40px -18px rgba(var(--blue-rgb), .6);
        }
        .hero::before, .hero::after {
            content: ''; position: absolute; border-radius: 50%; pointer-events: none;
            background: radial-gradient(circle, rgba(255, 255, 255, .22), transparent 70%);
        }
        .hero::before { width: 320px; height: 320px; right: -60px; top: -120px; }
        .hero::after  { width: 220px; height: 220px; right: 200px; bottom: -140px; opacity: .6; }
        .hero h2 { font-weight: 800; letter-spacing: -.02em; }
        .hero p { color: var(--hero-text); }
        .hero-date {
            background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .25);
            backdrop-filter: blur(6px); border-radius: 999px; padding: 8px 16px;
            font-size: .85rem; font-weight: 600; white-space: nowrap;
        }

        /* ===== Panel & Kartu ===== */
        .panel {
            background: var(--card); border: 1px solid var(--line); border-radius: 20px;
            box-shadow: 0 1px 2px rgba(var(--navy-2-rgb), .04);
        }
        .stat-card {
            position: relative; overflow: hidden;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s;
        }
        .stat-card::before {
            content: ''; position: absolute; inset: 0 0 auto 0; height: 4px;
            background: var(--accent); transform: scaleX(0); transform-origin: left;
            transition: transform .35s ease;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            border-color: color-mix(in srgb, var(--accent) 40%, white);
            box-shadow: 0 20px 36px -16px color-mix(in srgb, var(--accent) 55%, transparent);
        }
        .stat-card:hover::before { transform: scaleX(1); }
        .stat-icon {
            width: 46px; height: 46px; border-radius: 14px; font-size: 1.15rem;
            display: grid; place-items: center; color: #fff;
            background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 70%, white), var(--accent));
            transition: transform .3s;
        }
        .stat-card:hover .stat-icon { transform: rotate(-8deg) scale(1.08); }
        .stat-num { font-size: 2rem; font-weight: 800; letter-spacing: -.03em; line-height: 1; }

        /* ===== Bar status ===== */
        .seg-bar { display: flex; height: 16px; border-radius: 999px; overflow: hidden; background: var(--track); }
        .seg-bar > div { transform-origin: left; animation: grow .9s cubic-bezier(.2, .8, .2, 1) both; transition: filter .2s; }
        .seg-bar > div:hover { filter: brightness(1.12); }
        @keyframes grow { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        .status-item { padding: 12px 14px; border-radius: 14px; background: var(--ice); transition: transform .2s, background .2s; }
        .status-item:hover { transform: translateY(-3px); background: var(--ice-2); }

        /* ===== Aksi cepat ===== */
        .quick {
            display: flex; align-items: center; gap: 12px; padding: 12px 14px;
            border-radius: 14px; text-decoration: none; font-weight: 600; font-size: .9rem;
            color: var(--navy-2); background: var(--ice); border: 1px solid var(--line);
            transition: transform .2s, box-shadow .2s, background .2s, color .2s;
        }
        .quick .qi {
            width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center;
            background: var(--card); color: var(--blue); transition: inherit;
        }
        .quick .go { margin-left: auto; opacity: 0; transform: translateX(-6px); transition: .2s; }
        .quick:hover { transform: translateX(4px); color: #fff; background: linear-gradient(90deg, var(--blue), var(--navy-2)); box-shadow: 0 10px 20px -10px rgba(var(--blue-rgb), .8); }
        .quick:hover .qi { background: rgba(255, 255, 255, .2); color: #fff; }
        .quick:hover .go { opacity: 1; transform: none; }
        .quick.primary { color: #fff; background: linear-gradient(90deg, var(--blue-2), var(--blue)); border-color: transparent; }
        .quick.primary .qi { background: rgba(255, 255, 255, .22); color: #fff; }
        .quick.primary:hover { background: linear-gradient(90deg, var(--blue), var(--navy)); }

        /* ===== Tabel & daftar ===== */
        .table { --bs-table-bg: transparent; }
        .table thead th {
            font-size: .75rem; font-weight: 700; color: var(--muted); border-bottom: 2px solid var(--line);
            padding-bottom: 10px;
        }
        .table tbody tr { transition: background .15s; }
        .table tbody tr:hover { background: var(--ice); }
        .table td { border-color: var(--line-soft); padding: 12px 8px; }
        .feed-item { padding: 12px; margin: 0 -12px; border-radius: 12px; transition: background .15s; }
        .feed-item:hover { background: var(--ice); }
        .feed-item + .feed-item { border-top: 1px solid var(--line-soft); }
        .link-x { color: var(--blue); font-weight: 700; font-size: .85rem; text-decoration: none; }
        .link-x:hover { color: var(--navy-2); text-decoration: underline; }
        .empty { text-align: center; padding: 24px 8px; color: var(--muted); }
        .empty i { font-size: 1.6rem; color: var(--sky); display: block; margin-bottom: 8px; }

        /* ===== Mobile ===== */
        .topbar { background: linear-gradient(90deg, var(--navy), var(--navy-2)); color: #fff; }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--sky); outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>

<?php
// ============================================================
// PENGATURAN WARNA STATUS & KARTU (ubah kode hex di sini)
// Warna lain (sidebar, banner, tombol) ada di blok <style> paling bawah file.
// ============================================================
$warna = [
    'menunggu'        => '#f59e0b', // kuning
    'sedang diproses' => '#3b82f6', // biru
    'selesai'         => '#10b981', // hijau
];
$warnaNetral = '#94a3b8'; // dipakai jika status tidak dikenali
$paletKartu  = [
    '#2563eb', // kartu 1: Berita & Informasi
    '#0ea5e9', // kartu 2: Dokumen Mutu
    '#4f46e5', // kartu 3: Kategori Dokumen
    '#0f2a66', // kartu 4: Saran Masuk
];
// ============================================================

// Fallback data aman jika variabel controller belum lengkap
$total_info     = $total_info ?? 0;
$total_dokumen  = $total_dokumen ?? 0;
$total_unduhan  = $total_unduhan ?? 0;
$total_kategori = $total_kategori ?? 0;
$total_saran    = $total_saran ?? 0;
$jenis          = $jenis ?? ['berita_informasi' => 0, 'pengumuman' => 0];
$status         = $status ?? ['menunggu' => 0, 'sedang diproses' => 0, 'selesai' => 0];
$saran_terbaru  = $saran_terbaru ?? [];
$konten_terbaru = $konten_terbaru ?? [];

$kartu = [
    ['Berita & Informasi', $total_info, 'fa-newspaper', $paletKartu[0],
        ($jenis['berita_informasi'] ?? 0) . ' berita & informasi · ' . ($jenis['pengumuman'] ?? 0) . ' pengumuman'],
    ['Dokumen Mutu', $total_dokumen, 'fa-file-lines', $paletKartu[1], number_format($total_unduhan, 0, ',', '.') . ' kali diunduh'],
    ['Kategori Dokumen', $total_kategori, 'fa-tags', $paletKartu[2], 'Dikelompokkan oleh admin'],
    ['Saran Masuk', $total_saran, 'fa-inbox', $paletKartu[3], ($status['menunggu'] ?? 0) . ' menunggu ditangani'],
];
$aksi = [
    ['admin/informasi/tambah', 'fa-plus', 'Tulis berita atau pengumuman'],
    ['admin/dokumen',   'fa-upload', 'Unggah dokumen'],
    ['admin/saran',     'fa-reply', 'Balas saran'],
    ['admin/laporan',   'fa-file-pdf', 'Buat laporan PDF'],
];
$menu = [
    ['admin/dashboard', 'fa-chart-line', 'Dashboard'],
    ['admin/profil', 'fa-building', 'Profil LPM'],
    ['admin/staf', 'fa-user-tie', 'Data Staf'],
    ['admin/informasi', 'fa-newspaper', 'Berita & Informasi'],
    ['admin/kategori', 'fa-tags', 'Kategori Dokumen'],
    ['admin/dokumen', 'fa-file-lines', 'Kelola Dokumen'],
    ['admin/saran', 'fa-inbox', 'Saran Masuk'],
    ['admin/laporan', 'fa-file-pdf', 'Laporan PDF'],
];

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
            <?php foreach ($menu as $i => [$url, $ikon, $teks]) : ?>
                <a href="<?= base_url($url); ?>" class="nav-link-x <?= $i === 0 ? 'active' : ''; ?>">
                    <i class="fas <?= $ikon; ?>"></i><?= $teks; ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
    <div class="pt-3 mt-3" style="border-top:1px solid rgba(255,255,255,.14);">
        <a href="<?= base_url('logout'); ?>" class="nav-link-x logout"><i class="fas fa-right-from-bracket"></i>Logout</a>
    </div>
<?php $sidebarHtml = ob_get_clean(); ?>

<!-- Topbar mobile -->
<div class="topbar d-md-none d-flex align-items-center justify-content-between px-3 py-3">
    <div class="fw-bold"><i class="fas fa-shield-halved me-2 text-info"></i>LPM STBA JIA</div>
    <button class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#menuMobile" aria-label="Buka menu"><i class="fas fa-bars"></i></button>
</div>
<div class="offcanvas offcanvas-start sidebar d-md-none" tabindex="-1" id="menuMobile" style="width:280px;">
    <div class="offcanvas-body d-flex flex-column justify-content-between p-3"><?= $sidebarHtml; ?></div>
</div>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar desktop -->
        <aside class="col-md-3 col-lg-2 p-3 sidebar d-none d-md-flex flex-column justify-content-between">
            <?= $sidebarHtml; ?>
        </aside>

        <!-- Konten utama -->
        <main class="col-md-9 col-lg-10 px-3 px-lg-4 py-4">

            <section class="hero mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
                    <div>
                        <h2 class="h3 mb-1">Halo, <?= esc(session()->get('username') ?? 'Admin'); ?> 👋</h2>
                        <p class="mb-0">Ringkasan aktivitas website LPM STBA JIA hari ini.</p>
                    </div>
                    <div class="hero-date"><i class="far fa-calendar me-2"></i><?= date('d/m/Y'); ?></div>
                </div>
            </section>

            <!-- Kartu statistik -->
            <div class="row g-3 mb-4">
                <?php foreach ($kartu as [$label, $angka, $ikon, $warnaKartu, $ket]) : ?>
                    <div class="col-sm-6 col-xl-3">
                        <div class="panel stat-card p-4 h-100" style="--accent:<?= $warnaKartu; ?>;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="small fw-semibold" style="color:var(--muted);"><?= $label; ?></span>
                                <span class="stat-icon"><i class="fas <?= $ikon; ?>"></i></span>
                            </div>
                            <div class="stat-num mb-2" data-count="<?= (int) $angka; ?>">0</div>
                            <div class="small" style="color:var(--muted);"><?= $ket; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Status & aksi cepat -->
            <div class="row g-3 mb-4">
                <div class="col-lg-7">
                    <div class="panel p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h6 fw-bold mb-0">Status penanganan saran</h3>
                            <a href="<?= base_url('admin/saran'); ?>" class="link-x">Kelola saran</a>
                        </div>
                        <?php if ($total_saran > 0) : ?>
                            <div class="seg-bar mb-4" role="img" aria-label="Perbandingan status saran">
                                <?php foreach ($status as $nama => $n) : if ($n > 0) : ?>
                                    <div title="<?= esc(ucfirst($nama)); ?>: <?= $n; ?>" style="width:<?= round($n / $total_saran * 100, 1); ?>%;background:<?= $warna[$nama] ?? $warnaNetral; ?>;"></div>
                                <?php endif; endforeach; ?>
                            </div>
                            <div class="row g-3">
                                <?php foreach ($status as $nama => $n) : ?>
                                    <div class="col-12 col-sm-4">
                                        <div class="status-item">
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:<?= $warna[$nama] ?? $warnaNetral; ?>;"></span>
                                                <span class="small" style="color:var(--muted);"><?= ucfirst($nama); ?></span>
                                            </div>
                                            <div class="fs-3 fw-bold"><?= $n; ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else : ?>
                            <div class="empty"><i class="fas fa-inbox"></i>Belum ada saran yang masuk. Saran dari pengunjung akan tampil di sini.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="panel p-4 h-100">
                        <h3 class="h6 fw-bold mb-3">Aksi cepat</h3>
                        <div class="d-grid gap-2">
                            <?php foreach ($aksi as $i => [$url, $ikon, $teks]) : ?>
                                <a href="<?= base_url($url); ?>" class="quick <?= $i === 0 ? 'primary' : ''; ?>">
                                    <span class="qi"><i class="fas <?= $ikon; ?>"></i></span><?= $teks; ?>
                                    <i class="fas fa-arrow-right go"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Saran terbaru & konten terbaru -->
            <div class="row g-3">
                <div class="col-xl-7">
                    <div class="panel p-4 h-100">
                        <h3 class="h6 fw-bold mb-3">Saran terbaru</h3>
                        <?php if (!empty($saran_terbaru)) : ?>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead><tr><th>Pengirim</th><th>Pesan</th><th>Status</th><th>Tanggal</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($saran_terbaru as $r) : $c = $warna[strtolower($r['status'] ?? '')] ?? $warnaNetral; ?>
                                        <tr>
                                            <td class="fw-semibold small"><?= esc($r['username'] ?? $r['nama_pengirim'] ?? '-'); ?></td>
                                            <td class="small"><?= esc(mb_strimwidth($r['pesan'] ?? $r['subjek'] ?? '', 0, 34, '…')); ?></td>
                                            <td><span class="badge rounded-pill" style="background:<?= $c; ?>1f;color:<?= $c; ?>;"><?= esc($r['status']); ?></span></td>
                                            <td class="small" style="color:var(--muted);"><?= date('d/m/Y', strtotime($r['tanggal_kirim'] ?? $r['created_at'] ?? 'now')); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else : ?>
                            <div class="empty"><i class="fas fa-comments"></i>Belum ada saran.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="panel p-4 h-100">
                        <h3 class="h6 fw-bold mb-3">Konten terbaru</h3>
                        <?php if (!empty($konten_terbaru)) : foreach ($konten_terbaru as $k) : ?>
                            <div class="feed-item d-flex justify-content-between align-items-start">
                                <div class="pe-3">
                                    <div class="small fw-semibold"><?= esc(mb_strimwidth($k['judul'], 0, 44, '…')); ?></div>
                                    <div style="font-size:.75rem;color:var(--muted);"><?= ($k['jenis'] ?? '') === 'pengumuman' ? 'Pengumuman' : 'Berita &amp; Informasi'; ?> · <?= date('d/m/Y', strtotime($k['tanggal_publikasi'] ?? $k['created_at'])); ?></div>
                                </div>
                                <span class="badge rounded-pill <?= ($k['status'] ?? '') === 'diterbitkan' ? 'text-bg-primary' : 'text-bg-secondary'; ?> bg-opacity-75"><?= esc($k['status'] ?? 'draft'); ?></span>
                            </div>
                        <?php endforeach; else : ?>
                            <div class="empty"><i class="fas fa-newspaper"></i>Belum ada berita, informasi, atau pengumuman.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Angka statistik naik perlahan saat halaman dibuka
    document.querySelectorAll('[data-count]').forEach(function (el) {
        var target = parseInt(el.dataset.count, 10) || 0;
        var fmt = function (n) { return n.toLocaleString('id-ID'); };
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || target === 0) {
            el.textContent = fmt(target);
            return;
        }
        var start = null, dur = 900;
        function tick(t) {
            if (start === null) start = t;
            var p = Math.min((t - start) / dur, 1);
            el.textContent = fmt(Math.round(target * (1 - Math.pow(1 - p, 3))));
            if (p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
    });
</script>

<!-- ============================================================
     PENGATURAN WARNA (ubah kode warna di bagian ini saja)
     Semua warna halaman ini mengikuti variabel di bawah.
     Format: --nama: #hex;   (catatan di CSS memakai /* ... */)
     ============================================================ -->
<style>
:root {
    /* ---------- WARNA UTAMA (gradasi biru) ---------- */
    --navy:   #0a1a3f;  /* biru paling gelap */
    --navy-2: #0f2a66;  /* biru gelap */
    --blue:   #2563eb;  /* biru utama (tombol, aksen) */
    --blue-2: #3b82f6;  /* biru terang */
    --blue-3: #1d4ed8;  /* biru ujung gradasi */
    --sky:    #60a5fa;  /* biru muda (ikon, highlight) */

    /* ---------- LATAR & PERMUKAAN (putih) ---------- */
    --card:        #ffffff;  /* warna kartu / panel */
    --page-top:    #f5f9ff;  /* latar halaman bagian atas */
    --page-bottom: #ffffff;  /* latar halaman bagian bawah */
    --ice:    #eff6ff;  /* biru sangat muda (hover, kotak info) */
    --ice-2:  #dbeafe;  /* biru muda sedikit lebih pekat */
    --line:      #dbe5f5;  /* garis tepi kartu */
    --line-soft: #eef3fb;  /* garis pemisah tipis */
    --track:     #e8effb;  /* latar bar / tab */

    /* ---------- TEKS ---------- */
    --ink:       #0b1b3b;  /* teks utama */
    --muted:     #64748b;  /* teks pudar / keterangan */
    --side-text: #b6c6ec;  /* teks di area biru gelap */
    --side-sub:  #8fa6dc;  /* teks kecil di area biru gelap */
    --hero-text: #cfe0ff;  /* paragraf di banner biru */
    --grad-text-end: #93c5fd;  /* ujung gradasi teks judul */
    --danger-text: #fecaca;  /* teks tombol logout saat hover */

    /* ---------- VERSI RGB (untuk bayangan & transparansi) ----------
       PENTING: kalau mengganti warna di atas, ganti juga angka RGB-nya
       supaya bayangan ikut berubah warna. */
    --blue-rgb:    37, 99, 235;    /* sama dengan --blue   */
    --blue-2-rgb:  59, 130, 246;   /* sama dengan --blue-2 */
    --sky-rgb:     96, 165, 250;   /* sama dengan --sky    */
    --navy-2-rgb:  15, 42, 102;    /* sama dengan --navy-2 */
    --danger-rgb:  239, 68, 68;    /* merah logout         */
    --shadow-rgb:  2, 8, 30;       /* bayangan kartu       */
}
</style>

</body>
</html>