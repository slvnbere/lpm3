<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<style>
    .page-hero {
        background: linear-gradient(135deg, #0d1b2a 0%, #1b263b 55%, #223843 100%);
        color: #fff;
        padding: 4.5rem 0;
    }
    .page-label {
        display: inline-block;
        color: #f39c12;
        background: rgba(243, 156, 18, .12);
        border: 1px solid rgba(243, 156, 18, .3);
        border-radius: 50rem;
        padding: .45rem 1rem;
        font-size: .8rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }
    .page-title-line {
        width: 60px;
        height: 4px;
        border-radius: 2px;
        background: #f39c12;
    }
    .info-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,.1) !important;
    }
    .info-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }
    .info-date {
        color: #7b8794;
        font-size: .85rem;
    }
</style>

<section class="page-hero">
    <div class="container">
        <span class="page-label">
            <i class="fas fa-bullhorn me-1"></i> Informasi Resmi
        </span>
        <h1 class="display-5 fw-bold mt-3 mb-2">Pengumuman</h1>
        <p class="lead text-light opacity-75 mb-0">
            Informasi dan pengumuman resmi Lembaga Penjaminan Mutu STBA JIA Bekasi.
        </p>
    </div>
</section>

<section class="py-5" style="background-color: #f4f6f9;">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-warning fw-bold text-uppercase small">Informasi Terbaru</span>
            <h2 class="fw-bold text-dark mt-2">Daftar Pengumuman</h2>
            <div class="page-title-line mx-auto mt-3"></div>
        </div>

        <?php if (empty($pengumuman)) : ?>
            <div class="text-center bg-white rounded-4 shadow-sm p-5">
                <i class="fas fa-bullhorn fa-3x text-secondary mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Pengumuman</h5>
                <p class="text-muted mb-0">Belum ada pengumuman yang diterbitkan saat ini.</p>
            </div>
        <?php else : ?>
            <div class="row g-4">
                <?php foreach ($pengumuman as $p) : ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card info-card h-100 shadow-sm">
                            <?php if (!empty($p['gambar'])) : ?>
                                <img src="<?= base_url($p['gambar']); ?>"
                                     alt="<?= esc($p['judul'] ?? 'Gambar pengumuman'); ?>">
                            <?php else : ?>
                                <div class="d-flex align-items-center justify-content-center bg-white text-secondary"
                                     style="height: 160px;">
                                    <i class="fas fa-bullhorn fa-3x"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body p-4">
                                <div class="info-date mb-2">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php
                                    $tanggal = $p['tanggal_publikasi'] ?? $p['created_at'] ?? null;
                                    echo $tanggal ? date('d M Y', strtotime($tanggal)) : '-';
                                    ?>
                                </div>
                                <h5 class="card-title fw-bold text-dark">
                                    <?= esc($p['judul'] ?? 'Tanpa judul'); ?>
                                </h5>
                                <p class="card-text text-secondary mb-0">
                                    <?= nl2br(esc($p['isi'] ?? '')); ?>
                                </p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection(); ?>