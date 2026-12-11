
<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<?php
// Nilai default agar tidak muncul undefined variable.
$usernameTampil = (string) ($username ?? session()->get('username') ?? '');

$jumlahSaran = (int) ($jumlahSaran ?? 0);
$jumlahMenunggu = (int) ($jumlahMenunggu ?? 0);
$jumlahDiproses = (int) ($jumlahDiproses ?? 0);
$jumlahSelesai = (int) ($jumlahSelesai ?? 0);
?>

<div class="container py-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h3 class="fw-bold text-navy">
            <i class="fas fa-user-circle me-2"></i>Akun Saya
        </h3>

        <p class="text-muted">
            Selamat datang di halaman akun LPM STBA JIA.
        </p>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')); ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success">
            <?= esc(session()->getFlashdata('success')); ?>
        </div>
    <?php endif; ?>

    <!-- INFORMASI AKUN -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <div class="d-flex align-items-center gap-3">

                <div class="rounded-circle bg-navy text-warning
                            d-flex align-items-center justify-content-center"
                     style="width: 65px; height: 65px; font-size: 27px;">

                    <i class="fas fa-user"></i>

                </div>

                <div>
                    <h5 class="fw-bold text-navy mb-1">
                        <?= esc($usernameTampil); ?>
                    </h5>

                    <p class="text-muted mb-0">
                        Akun Pengguna
                    </p>
                </div>

            </div>

        </div>
    </div>

    <!-- RINGKASAN SARAN -->
    <h5 class="fw-bold text-navy mb-3">
        Ringkasan Saran
    </h5>

    <div class="row g-3 mb-4">

        <!-- TOTAL SARAN -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">

                    <div class="text-muted small">
                        Total Saran
                    </div>

                    <h3 class="fw-bold text-navy mt-2">
                        <?= $jumlahSaran; ?>
                    </h3>

                    <i class="fas fa-comments text-warning"></i>

                </div>
            </div>
        </div>

        <!-- MENUNGGU -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">

                    <div class="text-muted small">
                        Menunggu
                    </div>

                    <h3 class="fw-bold text-warning mt-2">
                        <?= $jumlahMenunggu; ?>
                    </h3>

                    <i class="fas fa-clock text-warning"></i>

                </div>
            </div>
        </div>

        <!-- DIPROSES -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">

                    <div class="text-muted small">
                        Sedang Diproses
                    </div>

                    <h3 class="fw-bold text-primary mt-2">
                        <?= $jumlahDiproses; ?>
                    </h3>

                    <i class="fas fa-spinner text-primary"></i>

                </div>
            </div>
        </div>

        <!-- SELESAI -->
        <div class="col-md-3 col-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body">

                    <div class="text-muted small">
                        Selesai
                    </div>

                    <h3 class="fw-bold text-success mt-2">
                        <?= $jumlahSelesai; ?>
                    </h3>

                    <i class="fas fa-check-circle text-success"></i>

                </div>
            </div>
        </div>

    </div>

    <!-- RIWAYAT SARAN -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <h5 class="fw-bold text-navy mb-2">
                <i class="fas fa-history me-2 text-warning"></i>
                Riwayat Saran
            </h5>

            <p class="text-muted">
                Lihat saran yang pernah kamu kirim dan periksa balasan
                dari pihak Lembaga Penjaminan Mutu.
            </p>

            <a href="<?= base_url('akun-saya/riwayat-saran'); ?>"
               class="btn btn-gold">

                <i class="fas fa-list me-2"></i>
                Lihat Riwayat Saran

            </a>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>