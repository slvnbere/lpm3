
<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<?php
$profil = $profil ?? [];
?>

<style>
    .hero-modern {
        background: linear-gradient(135deg, #0d1b2a 0%, #1b263b 50%, #223843 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-modern::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top right, rgba(58, 134, 255, 0.15), transparent 50%);
        pointer-events: none;
    }

    .hover-card {
        transition: all 0.3s ease-in-out;
    }

    .hover-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.08) !important;
    }

    .text-gold {
        color: #f39c12 !important;
    }

    .btn-gold {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        border: none;
        color: #fff;
        transition: opacity 0.2s;
    }

    .btn-gold:hover {
        opacity: 0.9;
        color: #fff;
    }

    .sambutan-section {
        background: #fff;
    }

    .foto-ketua {
        width: 100%;
        max-width: 320px;
        height: 360px;
        object-fit: cover;
        object-position: center;
        border-radius: 20px;
        box-shadow: 0 12px 30px rgba(0,0,0,.12);
    }

    .sambutan-placeholder {
        width: 100%;
        max-width: 320px;
        height: 360px;
        background: #f1f3f5;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #89919a;
        margin: auto;
    }

    .judul-section {
        color: #0d1b2a;
    }

    .garis-gold {
        height: 4px;
        width: 60px;
        background: #f39c12;
        border-radius: 2px;
    }
</style>

<!-- HERO SECTION -->
<section class="hero-modern text-white py-5">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                    <i class="fas fa-shield-alt me-1"></i>
                    Sistem Penjaminan Mutu Internal
                </span>

                <h1 class="display-4 fw-extrabold mb-3 lh-base">
                    Lembaga Penjaminan Mutu <br>
                    <span class="text-gold">STBA JIA Bekasi</span>
                </h1>

                <p class="lead text-light opacity-85 mb-4" style="font-size: 1.1rem; line-height: 1.7;">
                    Mengendalikan dan meningkatkan mutu penyelenggaraan pendidikan tinggi secara terencana, sistematis, dan berkelanjutan menuju standar unggul.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="#section-pengumuman"
                       class="btn btn-gold btn-lg px-4 py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-bullhorn me-2"></i>
                        Pengumuman Terbaru
                    </a>

                    <button type="button"
                            class="btn btn-outline-light btn-lg px-4 py-3 fw-bold rounded-pill"
                            data-bs-toggle="modal"
                            data-bs-target="#modalSaran">
                        <i class="fas fa-comment-dots me-2 text-warning"></i>
                        Kirim Saran
                    </button>

                </div>
            </div>

            <div class="col-lg-5 text-center">
                <div class="position-relative">

                    <div class="position-absolute top-0 start-0 translate-middle bg-warning rounded-circle"
                         style="width: 100px; height: 100px; filter: blur(50px); opacity: 0.3;">
                    </div>

                    <img src="<?= base_url('assets/img/foto-jia.jpg'); ?>"
                         alt="Gedung STBA JIA"
                         class="img-fluid rounded-5 shadow-lg border border-4 border-white border-opacity-10 position-relative">

                </div>
            </div>

        </div>
    </div>
</section>

<!-- PENGUMUMAN TERBARU -->
<section id="section-pengumuman" class="py-5" style="background-color: #f4f6f9;">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="text-warning fw-bold text-uppercase tracking-wider small bg-warning bg-opacity-10 px-3 py-1 rounded-pill">
                Informasi Resmi
            </span>

            <h2 class="fw-bold text-dark mt-2">Pengumuman Terbaru</h2>

            <div class="mx-auto bg-warning mt-2"
                 style="height: 4px; width: 60px; border-radius: 2px;">
            </div>
        </div>

        <?php if (empty($pengumuman)) : ?>

            <p class="text-center text-muted">
                Belum ada pengumuman terbaru saat ini.
            </p>

        <?php else : ?>

            <div class="row g-4">

                <?php foreach ($pengumuman as $p) : ?>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">

                            <?php if (!empty($p['gambar'])) : ?>
                                <img src="<?= base_url($p['gambar']); ?>"
                                     class="card-img-top"
                                     alt="<?= esc($p['judul']); ?>"
                                     style="height:180px;object-fit:cover">
                            <?php endif; ?>

                            <div class="card-body">

                                <small class="text-muted">
                                    <?= date('d M Y', strtotime($p['tanggal_publikasi'] ?? $p['created_at'] ?? 'now')); ?>
                                </small>

                                <h5 class="card-title mt-1">
                                    <?= esc($p['judul']); ?>
                                </h5>

                                <p class="card-text">
                                    <?= esc(mb_strimwidth(strip_tags($p['isi'] ?? ''), 0, 120, '...')); ?>
                                </p>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <div class="text-center mt-4">
                <a href="<?= base_url('pengumuman'); ?>"
                   class="btn btn-outline-primary">
                    Lihat semua pengumuman
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- BERITA DAN KEGIATAN -->
<section id="section-berita" class="py-5 bg-white">
    <div class="container py-4">

        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase tracking-wider small bg-primary bg-opacity-10 px-3 py-1 rounded-pill">
                Kegiatan Kampus
            </span>

            <h2 class="fw-bold text-dark mt-2">Berita & Kegiatan</h2>

            <div class="mx-auto bg-primary mt-2"
                 style="height: 4px; width: 60px; border-radius: 2px;">
            </div>
        </div>

        <?php if (empty($berita)) : ?>

            <p class="text-center text-muted">
                Belum ada berita yang diterbitkan.
            </p>

        <?php else : ?>

            <div class="row g-4">

                <?php foreach ($berita as $b) : ?>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">

                            <?php if (!empty($b['gambar'])) : ?>
                                <img src="<?= base_url($b['gambar']); ?>"
                                     class="card-img-top"
                                     alt="<?= esc($b['judul']); ?>"
                                     style="height:180px;object-fit:cover">
                            <?php endif; ?>

                            <div class="card-body">

                                <small class="text-muted">
                                    <?= date('d M Y', strtotime($b['tanggal_publikasi'] ?? $b['created_at'] ?? 'now')); ?>
                                </small>

                                <h5 class="card-title mt-1">
                                    <?= esc($b['judul']); ?>
                                </h5>

                                <p class="card-text">
                                    <?= esc(mb_strimwidth(strip_tags($b['isi'] ?? ''), 0, 120, '...')); ?>
                                </p>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

            <div class="text-center mt-4">
                <a href="<?= base_url('berita'); ?>"
                   class="btn btn-outline-primary">
                    Lihat semua berita
                </a>
            </div>

        <?php endif; ?>

    </div>
</section>

<!-- MODAL KIRIM SARAN -->
<div class="modal fade" id="modalSaran" tabindex="-1"
     aria-labelledby="modalSaranLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

            <div class="modal-header text-white px-4 py-3"
                 style="background: linear-gradient(135deg, #0d1b2a 0%, #1b263b 100%);">

                <h5 class="modal-title fw-bold fs-5" id="modalSaranLabel">
                    <i class="fas fa-comment-dots text-warning me-2"></i>
                    Kotak Saran & Laporan Dokumen
                </h5>

                <button type="button"
                        class="btn-close btn-close-white shadow-none"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body p-4 bg-light">

                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-success alert-dismissible fade show small rounded-3 shadow-sm border-0">
                        <i class="fas fa-check-circle me-1"></i>
                        <?= esc(session()->getFlashdata('success')); ?>

                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show small rounded-3 shadow-sm border-0">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        <?= esc(session()->getFlashdata('error')); ?>

                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('saran/kirim'); ?>" method="post">

                    <?= csrf_field(); ?>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold text-dark">
                            Nama Pengirim <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama_pengirim"
                               class="form-control border-0 shadow-sm rounded-3 py-2"
                               placeholder="Masukkan nama lengkap kamu"
                               value="<?= esc(old('nama_pengirim') ?? ''); ?>"
                               maxlength="100"
                               required>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold text-dark">
                            Alamat Email Aktif <span class="text-danger">*</span>
                        </label>

                        <div class="input-group shadow-sm rounded-3 overflow-hidden">
                            <span class="input-group-text bg-white border-0 text-muted ps-3">
                                <i class="fas fa-envelope"></i>
                            </span>

                            <input type="email"
                                   name="email_pengirim"
                                   class="form-control border-0 py-2 bg-white"
                                   placeholder="contoh@gmail.com"
                                   value="<?= esc(old('email_pengirim') ?? ''); ?>"
                                   maxlength="100"
                                   required>
                        </div>

                        <div class="form-text text-muted" style="font-size: 11px;">
                            Digunakan admin untuk mengirim balasan.
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold text-dark">
                            Subjek <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="subjek"
                               class="form-control border-0 shadow-sm rounded-3 py-2"
                               placeholder="Masukkan subjek saran atau laporan"
                               value="<?= esc(old('subjek') ?? ''); ?>"
                               maxlength="200"
                               required>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="form-label small fw-bold text-dark">
                            Saran atau Laporan Dokumen <span class="text-danger">*</span>
                        </label>

                        <textarea name="isi_saran"
                                  class="form-control border-0 shadow-sm rounded-3 p-3 bg-white"
                                  rows="4"
                                  placeholder="Tuliskan masukan, pertanyaan, atau kendala dokumen di sini..."
                                  required><?= esc(old('isi_saran') ?? ''); ?></textarea>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit"
                                class="btn btn-primary fw-bold py-3 rounded-pill shadow-sm"
                                style="background: linear-gradient(135deg, #0d1b2a 0%, #1b263b 100%); border: none;">

                            <i class="fas fa-paper-plane me-2 text-warning"></i>
                            Kirim Saran Sekarang

                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>