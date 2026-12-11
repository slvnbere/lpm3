
<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<?php
$profil = $profil ?? [];

// Mengambil foto dari database
$fotoPath = !empty($profil['foto_ketua'])
    ? $profil['foto_ketua']
    : 'ketua-lpm.jpg';

// Mengambil nama Ketua LPM
$namaKetua = $profil['nama_ketua']
    ?? 'Rahayu Aprilianti, SS., M.Pd.';

// Mengambil data sambutan
$judulSambutan = $profil['judul_sambutan']
    ?? 'Komitmen Penjaminan Mutu STBA JIA';

$isiSambutan = $profil['isi_sambutan']
    ?? 'Selamat datang di portal resmi Lembaga Penjaminan Mutu (LPM) STBA JIA.';

// Mengambil profil singkat
$profilSingkat = $profil['profil_singkat']
    ?? 'Lembaga Penjaminan Mutu STBA JIA (disingkat LPM JIA) merupakan unit kerja terstruktur di lingkungan STBA JIA yang bertugas mengawal ketaatan asas penyelenggaraan pendidikan tinggi sesuai dengan standar nasional dan kriteria kekhasan institusi.';

// Mengambil fungsi utama
$fungsiUtama = preg_split(
    '/\r\n|\r|\n/',
    trim($profil['fungsi_utama'] ?? '')
);

// Mengambil tujuan strategis
$tujuanStrategis = preg_split(
    '/\r\n|\r|\n/',
    trim($profil['tujuan_strategis'] ?? '')
);
?>

<div class="container py-5">

    <!-- SAMBUTAN PIMPINAN -->
    <div class="row align-items-center mb-5 g-4">

        <div class="col-md-4 text-center">

            <div class="p-3 bg-white rounded-4 shadow-sm border">

                <img
                    src="<?= base_url('assets/img/' . $fotoPath); ?>"
                    alt="Ketua LPM STBA JIA"
                    class="img-fluid rounded-3 mb-3 shadow-sm"
                    style="max-height: 280px; object-fit: cover;"
                    onerror="this.onerror=null;this.src='<?= base_url('assets/img/ketua-lpm.jpg'); ?>';">

                <h5 class="fw-bold mb-1 text-navy">
                    Ketua LPM
                </h5>

                <p class="text-muted small mb-0 fw-semibold">
                    <?= esc($namaKetua); ?>
                </p>

            </div>

        </div>

        <div class="col-md-8">

            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="fas fa-quote-left me-1"></i>
                Sambutan Pimpinan
            </span>

            <h2 class="fw-bold mb-3 text-navy">
                <?= esc($judulSambutan); ?>
            </h2>

            <p class="lead text-muted">
                <?= esc($isiSambutan); ?>
            </p>

        </div>

    </div>

    <hr class="my-5 border-secondary opacity-25">

    <!-- PROFIL, FUNGSI, DAN TUJUAN -->
    <div class="row g-4">

        <!-- PROFIL SINGKAT -->
        <div class="col-12">

            <div class="card border-0 shadow-sm p-4 bg-light">

                <h3 class="fw-bold text-navy mb-3">
                    <i class="fas fa-university me-2 text-warning"></i>
                    Profil LPM JIA
                </h3>

                <p class="text-muted mb-0 lh-lg">
                    <?= nl2br(esc($profilSingkat)); ?>
                </p>

            </div>

        </div>

        <!-- FUNGSI UTAMA -->
        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100 p-4">

                <h4 class="fw-bold text-navy mb-3">
                    <i class="fas fa-list-check me-2 text-warning"></i>
                    Fungsi Utama
                </h4>

                <ul class="text-muted small lh-lg mb-0 ps-3">

                    <?php if (!empty($fungsiUtama) && trim(implode('', $fungsiUtama)) !== '') : ?>

                        <?php foreach ($fungsiUtama as $fungsi) : ?>

                            <?php if (trim($fungsi) !== '') : ?>
                                <li class="mb-2">
                                    <?= esc(trim($fungsi)); ?>
                                </li>
                            <?php endif; ?>

                        <?php endforeach; ?>

                    <?php else : ?>

                        <li>Belum ada data fungsi utama.</li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

        <!-- TUJUAN STRATEGIS -->
        <div class="col-md-6">

            <div class="card border-0 shadow-sm h-100 p-4">

                <h4 class="fw-bold text-navy mb-3">
                    <i class="fas fa-bullseye me-2 text-warning"></i>
                    Tujuan Strategis
                </h4>

                <?php if (!empty($tujuanStrategis) && trim(implode('', $tujuanStrategis)) !== '') : ?>

                    <?php foreach ($tujuanStrategis as $tujuan) : ?>

                        <?php if (trim($tujuan) !== '') : ?>

                            <div class="d-flex align-items-start mb-3">

                                <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>

                                <p class="text-muted small mb-0">
                                    <?= esc(trim($tujuan)); ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    <?php endforeach; ?>

                <?php else : ?>

                    <p class="text-muted small">
                        Belum ada data tujuan strategis.
                    </p>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection(); ?>