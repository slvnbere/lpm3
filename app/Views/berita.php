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
        background: #3a86ff;
    }
    .news-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,.1) !important;
    }
    .news-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }
    .news-date {
        color: #7b8794;
        font-size: .85rem;
    }
</style>

<section class="page-hero">
    <div class="container">
        <span class="page-label">
            <i class="fas fa-newspaper me-1"></i> Kegiatan Kampus
        </span>
        <h1 class="display-5 fw-bold mt-3 mb-2">Berita &amp; Kegiatan</h1>
        <p class="lead text-light opacity-75 mb-0">
            Berita, informasi, dan dokumentasi kegiatan Lembaga Penjaminan Mutu STBA JIA Bekasi.
        </p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small">Kabar Kampus</span>
            <h2 class="fw-bold text-dark mt-2">Berita dan Kegiatan</h2>
            <div class="page-title-line mx-auto mt-3"></div>
        </div>

        <?php if (empty($berita)) : ?>
            <div class="text-center bg-light rounded-4 shadow-sm p-5">
                <i class="fas fa-newspaper fa-3x text-secondary mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Berita</h5>
                <p class="text-muted mb-0">Belum ada berita atau kegiatan yang diterbitkan saat ini.</p>
            </div>
        <?php else : ?>
            <div class="row g-4">
                <?php foreach ($berita as $b) : ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card news-card h-100 shadow-sm">
                            <?php if (!empty($b['gambar'])) : ?>
                                <img src="<?= base_url($b['gambar']); ?>"
                                     alt="<?= esc($b['judul'] ?? 'Gambar berita'); ?>">
                            <?php else : ?>
                                <div class="d-flex align-items-center justify-content-center bg-light text-secondary"
                                     style="height: 160px;">
                                    <i class="fas fa-newspaper fa-3x"></i>
                                </div>
                            <?php endif; ?>

                            <div class="card-body p-4">
                                <div class="news-date mb-2">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php
                                    $tanggal = $b['tanggal_publikasi'] ?? $b['created_at'] ?? null;
                                    echo $tanggal ? date('d M Y', strtotime($tanggal)) : '-';
                                    ?>
                                </div>
                                <h5 class="card-title fw-bold text-dark">
                                    <?= esc($b['judul'] ?? 'Tanpa judul'); ?>
                                </h5>
                                <p class="card-text text-secondary mb-0">
                                    <?= nl2br(esc($b['isi'] ?? '')); ?>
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