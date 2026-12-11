<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Portal Resmi - LPM STBA JIA'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
                * { -webkit-font-smoothing: antialiased; }
        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            min-height: 100vh; display: flex; align-items: center; color: var(--ink);
            position: relative; overflow-x: hidden;
            background: linear-gradient(135deg, var(--navy) 0%, var(--navy-2) 55%, var(--blue-3) 120%);
            background-attachment: fixed;
        }
        /* Gelembung cahaya di latar */
        body::before, body::after {
            content: ''; position: fixed; border-radius: 50%; pointer-events: none; z-index: 0;
            background: radial-gradient(circle, rgba(var(--sky-rgb), .35), transparent 70%);
            animation: drift 14s ease-in-out infinite alternate;
        }
        body::before { width: 520px; height: 520px; left: -160px; top: -160px; }
        body::after  { width: 440px; height: 440px; right: -120px; bottom: -140px; animation-delay: -6s; }
        @keyframes drift { to { transform: translate(40px, 30px) scale(1.12); } }
        .container { position: relative; z-index: 1; }

        .portal-card {
            background: var(--card); border-radius: 28px; overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(var(--shadow-rgb), .6);
            animation: rise .7s cubic-bezier(.2, .8, .2, 1) both;
        }
        @keyframes rise { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }

        /* ===== Sisi kiri ===== */
        .hero-section {
            position: relative; overflow: hidden; color: #fff;
            padding: 4rem 3rem; display: flex; flex-direction: column; justify-content: center;
            background: linear-gradient(160deg, var(--navy) 0%, var(--navy-2) 55%, var(--blue) 140%);
        }
        .hero-section::before {
            content: ''; position: absolute; width: 380px; height: 380px; right: -140px; top: -140px;
            border-radius: 50%; background: radial-gradient(circle, rgba(255, 255, 255, .22), transparent 70%);
        }
        .hero-section::after {
            content: ''; position: absolute; inset: 0; pointer-events: none; opacity: .5;
            background-image: radial-gradient(rgba(255, 255, 255, .16) 1px, transparent 1px);
            background-size: 22px 22px;
            mask-image: linear-gradient(135deg, transparent 30%, #000 100%);
            -webkit-mask-image: linear-gradient(135deg, transparent 30%, #000 100%);
        }
        .hero-section > * { position: relative; z-index: 1; }
        .brand-mark {
            width: 52px; height: 52px; border-radius: 16px; display: grid; place-items: center;
            font-size: 1.4rem; color: #fff;
            background: linear-gradient(135deg, var(--sky), var(--blue));
            box-shadow: 0 10px 24px rgba(var(--blue-2-rgb), .5);
        }
        .hero-title { font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
        .hero-title .grad {
            background: linear-gradient(90deg, #ffffff, var(--grad-text-end));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .feature {
            display: flex; align-items: center; gap: 12px; padding: 10px 14px; border-radius: 14px;
            background: rgba(255, 255, 255, .08); border: 1px solid rgba(255, 255, 255, .14);
            font-size: .88rem; color: var(--hero-text);
            transition: transform .2s, background .2s;
        }
        .feature:hover { transform: translateX(6px); background: rgba(255, 255, 255, .16); }
        .feature i { color: var(--sky); }

        /* ===== Sisi kanan ===== */
        .auth-container { padding: 3.5rem 3rem; background: linear-gradient(180deg, var(--card) 0%, var(--page-top) 100%); }
        .text-navy { color: var(--navy) !important; }

        .nav-pills { background: var(--track); padding: 6px; border-radius: 16px; }
        .nav-pills .nav-link {
            color: var(--navy-2); font-weight: 600; font-size: 13.5px; border-radius: 12px;
            transition: background .2s, color .2s, transform .2s;
        }
        .nav-pills .nav-link:not(.active):hover { background: rgba(255, 255, 255, .7); transform: translateY(-1px); }
        .nav-pills .nav-link.active {
            color: #fff; background: linear-gradient(135deg, var(--blue-2), var(--blue)) !important;
            box-shadow: 0 6px 16px rgba(var(--blue-rgb), .35);
        }
        .tab-pane.show { animation: swap .35s ease both; }
        @keyframes swap { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

        .input-group { border-radius: 14px; transition: box-shadow .2s; }
        .input-group:focus-within { box-shadow: 0 0 0 4px rgba(var(--blue-2-rgb), .18); }
        .input-group-text {
            border-radius: 14px 0 0 14px; background: var(--ice); color: var(--blue);
            border: 1.5px solid var(--line); border-right: none; padding: 0 16px;
        }
        .form-control {
            padding: 13px 15px; font-size: 14px; background: var(--card);
            border: 1.5px solid var(--line); border-radius: 0 14px 14px 0;
        }
        .form-control:focus { border-color: var(--blue-2); box-shadow: none; }
        .input-group:focus-within .input-group-text { border-color: var(--blue-2); background: var(--ice-2); }
        .toggle-pass {
            border: 1.5px solid var(--line); border-left: none; background: var(--card); color: var(--muted);
            border-radius: 0 14px 14px 0; padding: 0 16px; transition: color .2s;
        }
        .toggle-pass:hover { color: var(--blue); }
        .input-group .form-control:has(+ .toggle-pass) { border-radius: 0; }

        .btn-custom-blue {
            position: relative; overflow: hidden; color: #fff; border: none; border-radius: 14px;
            padding: 13px; font-weight: 700;
            background: linear-gradient(135deg, var(--blue-2) 0%, var(--blue) 55%, var(--navy-2) 130%);
            background-size: 140% 100%; background-position: 0 0;
            transition: background-position .4s, transform .2s, box-shadow .2s;
        }
        .btn-custom-blue:hover {
            color: #fff; background-position: 100% 0; transform: translateY(-2px);
            box-shadow: 0 14px 24px -10px rgba(var(--blue-rgb), .75);
        }
        .btn-custom-blue:active { transform: translateY(0); }
        .btn-custom-blue i { transition: transform .2s; }
        .btn-custom-blue:hover i { transform: translateX(4px); }

        .alert { border-radius: 16px; }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--sky); outline-offset: 2px; }
        @media (max-width: 991.98px) {
            .hero-section { padding: 2.5rem 1.75rem; }
            .auth-container { padding: 2.5rem 1.5rem; }
        }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-xl-11">

            <!-- Notifikasi pesan -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= esc(session()->getFlashdata('error')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="fas fa-check-circle me-2"></i> <?= esc(session()->getFlashdata('success')); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <div class="row portal-card g-0">

                <!-- Sisi kiri: branding -->
                <div class="col-lg-6 hero-section">
                    <div class="brand-mark mb-4"><i class="fas fa-shield-halved"></i></div>
                    <h1 class="hero-title display-6 mb-3">Portal Resmi<br><span class="grad">LPM STBA JIA</span></h1>
                    <p class="mb-4" style="line-height:1.8;font-size:15px;color:var(--hero-text);">
                        Pusat layanan digital penjaminan mutu akademik dan non-akademik. Akses dokumen standar, evaluasi, hingga transparansi akreditasi dalam satu platform terpadu.
                    </p>
                    <div class="d-grid gap-2">
                        <div class="feature"><i class="fas fa-user-plus"></i>Daftar dengan username unik</div>
                        <div class="feature"><i class="fas fa-file-pdf"></i>Akses dokumen PDF</div>
                        <div class="feature"><i class="fas fa-chart-line"></i>Dashboard admin</div>
                    </div>
                </div>

                <!-- Sisi kanan: tab autentikasi -->
                <div class="col-lg-6 auth-container d-flex flex-column justify-content-center">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold text-navy mb-1">Akses Sistem</h3>
                        <p class="small mb-0" style="color:var(--muted);">Pilih menu di bawah untuk masuk atau mendaftar</p>
                    </div>

                    <ul class="nav nav-pills nav-fill mb-4" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-2" id="pills-daftar-tab" data-bs-toggle="pill" data-bs-target="#pills-daftar" type="button" role="tab"><i class="fas fa-user-plus me-1"></i> Daftar</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2" id="pills-user-tab" data-bs-toggle="pill" data-bs-target="#pills-user" type="button" role="tab"><i class="fas fa-user me-1"></i> Masuk User</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-2" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button" role="tab"><i class="fas fa-user-shield me-1"></i> Admin</button>
                        </li>
                    </ul>

                    <div class="tab-content" id="pills-tabContent">

                        <!-- 1. Daftar user baru -->
                        <div class="tab-pane fade show active" id="pills-daftar" role="tabpanel">
                            <form action="<?= base_url('auth/register-user'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-navy" for="reg-username">Buat username unik</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-plus"></i></span>
                                        <input type="text" id="reg-username" name="username" class="form-control" placeholder="Contoh: kevin1" required autocomplete="off">
                                    </div>
                                    <div class="form-text mt-1" style="font-size:11px;">Username harus unik dan tidak boleh sama dengan pengguna lain.</div>
                                </div>
                                <button type="submit" class="btn btn-custom-blue w-100"><i class="fas fa-arrow-right me-1"></i> Daftarkan akun</button>
                            </form>
                        </div>

                        <!-- 2. Masuk user (tanpa password) -->
                        <div class="tab-pane fade" id="pills-user" role="tabpanel">
                            <form action="<?= base_url('auth/login-user'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-navy" for="login-username">Username terdaftar</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user-check"></i></span>
                                        <input type="text" id="login-username" name="username" class="form-control" placeholder="Masukkan username kamu" required autocomplete="off">
                                    </div>
                                    <div class="form-text mt-1" style="font-size:11px;">Pengunjung publik cukup menggunakan username unik tanpa password.</div>
                                </div>
                                <button type="submit" class="btn btn-custom-blue w-100"><i class="fas fa-sign-in-alt me-1"></i> Masuk ke beranda</button>
                            </form>
                        </div>

                        <!-- 3. Masuk admin (dengan password) -->
                        <div class="tab-pane fade" id="pills-admin" role="tabpanel">
                            <form action="<?= base_url('auth/login-admin'); ?>" method="post">
                                <?= csrf_field(); ?>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-navy" for="admin-password">Password administrator</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" id="admin-password" name="password" class="form-control" placeholder="Masukkan password admin" required>
                                        <button type="button" class="toggle-pass" id="togglePass" aria-label="Tampilkan password"><i class="fas fa-eye"></i></button>
                                    </div>
                                    <div class="form-text mt-1" style="font-size:11px;">Khusus pengelola sistem penjaminan mutu internal.</div>
                                </div>
                                <button type="submit" class="btn btn-custom-blue w-100"><i class="fas fa-lock-open me-1"></i> Masuk panel admin</button>
                            </form>
                        </div>

                    </div>

                    <div class="text-center mt-4 pt-3" style="border-top:1px solid var(--line);">
                        <small style="font-size:11px;color:var(--muted);">Lembaga Penjaminan Mutu &copy; 2026 STBA JIA</small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Buka tab sesuai parameter URL (?tab=user | admin | daftar).
    // Dipindah ke bawah agar berjalan setelah Bootstrap dan elemen tab termuat.
    (function () {
        var tab = new URLSearchParams(window.location.search).get('tab');
        var el = tab && document.querySelector('#pills-' + tab + '-tab');
        if (el) bootstrap.Tab.getOrCreateInstance(el).show();
    })();

    // Tampilkan / sembunyikan password admin
    (function () {
        var btn = document.getElementById('togglePass');
        var input = document.getElementById('admin-password');
        if (!btn || !input) return;
        btn.addEventListener('click', function () {
            var hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.querySelector('i').className = hidden ? 'fas fa-eye-slash' : 'fas fa-eye';
            btn.setAttribute('aria-label', hidden ? 'Sembunyikan password' : 'Tampilkan password');
        });
    })();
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