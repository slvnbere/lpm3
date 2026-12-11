
<?= $this->extend('layout/template_publik'); ?>

<?php
// Mengambil seluruh data yang dikirim oleh Controller.
$viewData = get_defined_vars();

// Mengambil data saran dengan nilai default.
$saranData = $viewData['saran'] ?? [];

if (!is_array($saranData)) {
    $saranData = [];
}

// Mengambil data balasan admin.
$balasanData = $viewData['balasan'] ?? null;

if (!is_array($balasanData)) {
    $balasanData = null;
}

// Menentukan status saran.
$status = $saranData['status'] ?? 'menunggu';

// Warna badge status.
$badge = [
    'menunggu' => 'warning',
    'sedang_diproses' => 'primary',
    'selesai' => 'success',
];

// Nama status.
$label = [
    'menunggu' => 'Menunggu',
    'sedang_diproses' => 'Sedang Diproses',
    'selesai' => 'Selesai',
];

$statusBadge = $badge[$status] ?? 'secondary';
$statusLabel = $label[$status] ?? $status;
?>

<?= $this->section('content'); ?>

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">

        <a href="<?= base_url('akun-saya/riwayat-saran'); ?>"
           class="text-decoration-none text-muted">

            <i class="fas fa-arrow-left me-2"></i>
            Kembali ke Riwayat Saran

        </a>

        <h3 class="fw-bold text-navy mt-3">
            <i class="fas fa-file-alt me-2"></i>
            Detail Saran
        </h3>

    </div>

    <!-- DETAIL SARAN -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-2 mb-3">

                <h5 class="fw-bold text-navy mb-0">
                    Saran yang Kamu Kirim
                </h5>

                <span class="badge bg-<?= esc($statusBadge); ?>">
                    <?= esc($statusLabel); ?>
                </span>

            </div>

            <hr>

            <!-- NAMA PENGIRIM -->
            <div class="mb-3">

                <small class="text-muted">
                    Nama Pengirim
                </small>

                <p class="fw-semibold mb-0">
                    <?= esc((string) ($saranData['nama_pengirim'] ?? '-')); ?>
                </p>

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <small class="text-muted">
                    Email
                </small>

                <p class="fw-semibold mb-0">
                    <?= esc((string) ($saranData['email_pengirim'] ?? '-')); ?>
                </p>

            </div>

            <!-- SUBJEK -->
            <div class="mb-3">

                <small class="text-muted">
                    Subjek
                </small>

                <p class="fw-semibold mb-0">
                    <?= esc((string) ($saranData['subjek'] ?? '-')); ?>
                </p>

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <small class="text-muted">
                    Tanggal Pengiriman
                </small>

                <p class="fw-semibold mb-0">

                    <?php if (!empty($saranData['tanggal_kirim'])) : ?>

                        <?= date(
                            'd-m-Y H:i',
                            strtotime($saranData['tanggal_kirim'])
                        ); ?>

                    <?php else : ?>

                        -

                    <?php endif; ?>

                </p>

            </div>

            <!-- ISI SARAN -->
            <div>

                <small class="text-muted">
                    Isi Saran
                </small>

                <div class="bg-light rounded-3 p-3 mt-2">

                    <?= nl2br(esc((string) ($saranData['isi_saran'] ?? '-'))); ?>

                </div>

            </div>

        </div>

    </div>

    <!-- BALASAN ADMIN -->
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <h5 class="fw-bold text-navy mb-3">

                <i class="fas fa-reply me-2 text-warning"></i>
                Balasan dari Admin LPM

            </h5>

            <?php if (!empty($balasanData)) : ?>

                <!-- BALASAN BERHASIL -->
                <div class="alert alert-success">

                    <i class="fas fa-check-circle me-2"></i>

                    Balasan admin berhasil dikirim melalui email.

                </div>

                <!-- SUBJEK BALASAN -->
                <div class="mb-3">

                    <small class="text-muted">
                        Subjek Balasan
                    </small>

                    <p class="fw-semibold mb-0">
                        <?= esc((string) ($balasanData['subjek_email'] ?? '-')); ?>
                    </p>

                </div>

                <!-- TANGGAL BALASAN -->
                <div class="mb-3">

                    <small class="text-muted">
                        Tanggal Balasan
                    </small>

                    <p class="fw-semibold mb-0">

                        <?php if (!empty($balasanData['tanggal_balasan'])) : ?>

                            <?= date(
                                'd-m-Y H:i',
                                strtotime($balasanData['tanggal_balasan'])
                            ); ?>

                        <?php else : ?>

                            -

                        <?php endif; ?>

                    </p>

                </div>

                <!-- ISI BALASAN -->
                <div>

                    <small class="text-muted">
                        Isi Balasan
                    </small>

                    <div class="bg-light rounded-3 p-3 mt-2">

                        <?= nl2br(esc((string) ($balasanData['isi_balasan'] ?? '-'))); ?>

                    </div>

                </div>

            <?php else : ?>

                <!-- BELUM ADA BALASAN -->
                <div class="text-center py-4">

                    <i class="fas fa-envelope-open-text fa-3x
                              text-muted mb-3"></i>

                    <h6 class="fw-bold text-navy">
                        Belum Ada Balasan
                    </h6>

                    <p class="text-muted mb-0">
                        Saran kamu masih menunggu tanggapan dari pihak
                        Lembaga Penjaminan Mutu.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?= $this->endSection(); ?>