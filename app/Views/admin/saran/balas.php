<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
    // Data saran
    $dataSaran = isset($saran) && is_array($saran)
        ? $saran
        : [];

    // Data riwayat balasan
    $dataBalasan = isset($balasan) && is_array($balasan)
        ? $balasan
        : null;

    // Status saran
    $status = $dataSaran['status'] ?? 'menunggu';

    $statusLabel = [
        'menunggu' => 'Menunggu',
        'sedang_diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai'
    ];

    $statusEmailLabel = [
        'menunggu' => 'Menunggu',
        'terkirim' => 'Terkirim',
        'gagal' => 'Gagal'
    ];
?>

<div class="container-fluid">

    <!-- ================================= -->
    <!-- JUDUL HALAMAN -->
    <!-- ================================= -->

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Balas Saran</h3>
            <p class="text-muted mb-0">
                Detail laporan dan tanggapan dari Admin LPM.
            </p>
        </div>

        <a href="<?= base_url('admin/saran'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>


    <!-- ================================= -->
    <!-- NOTIFIKASI -->
    <!-- ================================= -->

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    <?php endif; ?>


    <!-- ================================= -->
    <!-- DETAIL SARAN PENGGUNA -->
    <!-- ================================= -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-envelope-open-text me-2 text-primary"></i>
                Detail Saran Pengguna
            </h5>
        </div>

        <div class="card-body">

            <div class="row mb-3">

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Nama Pengirim</small>
                    <div class="fw-semibold">
                        <?= esc($dataSaran['nama_pengirim'] ?? '-'); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Email Pengirim</small>
                    <div class="fw-semibold">
                        <?= esc($dataSaran['email_pengirim'] ?? '-'); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Subjek</small>
                    <div class="fw-semibold">
                        <?= esc($dataSaran['subjek'] ?? '-'); ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted">Tanggal Pengiriman</small>
                    <div class="fw-semibold">
                        <?php if (!empty($dataSaran['tanggal_kirim'])) : ?>
                            <?= date(
                                'd-m-Y H:i',
                                strtotime($dataSaran['tanggal_kirim'])
                            ); ?>
                        <?php else : ?>
                            -
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <hr>

            <div class="mb-3">
                <small class="text-muted">Isi Saran / Laporan</small>

                <div class="bg-light rounded p-3 mt-2"
                     style="white-space: pre-line; min-height: 100px;">
                    <?= esc($dataSaran['isi_saran'] ?? '-'); ?>
                </div>
            </div>

            <div>
                <small class="text-muted">Status Saran</small>

                <div class="mt-1">

                    <?php if ($status === 'selesai') : ?>

                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>
                            Selesai
                        </span>

                    <?php elseif ($status === 'sedang_diproses') : ?>

                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-clock me-1"></i>
                            Sedang Diproses
                        </span>

                    <?php else : ?>

                        <span class="badge bg-secondary">
                            Menunggu
                        </span>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>


    <!-- ================================= -->
    <!-- RIWAYAT BALASAN -->
    <!-- ================================= -->

    <?php if ($dataBalasan !== null) : ?>

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-history me-2 text-primary"></i>
                    Riwayat Balasan Terakhir
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <strong>Email Tujuan:</strong>
                    <?= esc($dataBalasan['email_tujuan'] ?? '-'); ?>
                </div>

                <div class="mb-3">
                    <strong>Subjek Email:</strong>
                    <?= esc($dataBalasan['subjek_email'] ?? '-'); ?>
                </div>

                <div class="mb-3">
                    <strong>Status Email:</strong>

                    <?php
                        $statusEmail = $dataBalasan['status_email'] ?? 'menunggu';
                    ?>

                    <?php if ($statusEmail === 'terkirim') : ?>

                        <span class="badge bg-success">
                            Terkirim
                        </span>

                    <?php elseif ($statusEmail === 'gagal') : ?>

                        <span class="badge bg-danger">
                            Gagal
                        </span>

                    <?php else : ?>

                        <span class="badge bg-secondary">
                            <?= esc($statusEmailLabel[$statusEmail] ?? 'Menunggu'); ?>
                        </span>

                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <strong>Tanggal Balasan:</strong>

                    <?php if (!empty($dataBalasan['tanggal_balasan'])) : ?>
                        <?= date(
                            'd-m-Y H:i',
                            strtotime($dataBalasan['tanggal_balasan'])
                        ); ?>
                    <?php else : ?>
                        -
                    <?php endif; ?>
                </div>

                <hr>

                <strong>Isi Balasan:</strong>

                <div class="bg-light rounded p-3 mt-2"
                     style="white-space: pre-line;">
                    <?= esc($dataBalasan['isi_balasan'] ?? '-'); ?>
                </div>

            </div>
        </div>

    <?php endif; ?>


    <!-- ================================= -->
    <!-- FORMULIR BALASAN ADMIN -->
    <!-- ================================= -->

    <div class="card shadow-sm border-0 mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-reply me-2 text-primary"></i>
                Formulir Balasan Admin
            </h5>
        </div>

        <div class="card-body">

            <?php if ($status === 'selesai') : ?>

                <div class="alert alert-success mb-0">
                    <i class="fas fa-check-circle me-2"></i>

                    Saran ini sudah selesai dan balasannya
                    telah berhasil dikirim.
                </div>

            <?php else : ?>

                <form
                    action="<?= base_url(
                        'admin/saran/balas/' . ($dataSaran['id'] ?? 0)
                    ); ?>"
                    method="post"
                >

                    <?= csrf_field(); ?>

                    <!-- EMAIL TUJUAN -->
                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Email Tujuan
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            value="<?= esc($dataSaran['email_pengirim'] ?? ''); ?>"
                            readonly
                        >

                    </div>


                    <!-- ISI BALASAN -->
                    <div class="mb-3">

                        <label for="isi_balasan"
                               class="form-label fw-semibold">
                            Isi Balasan
                        </label>

                        <textarea
                            name="isi_balasan"
                            id="isi_balasan"
                            class="form-control"
                            rows="7"
                            placeholder="Tuliskan tanggapan atau balasan terhadap saran pengguna..."
                            required
                        ><?= esc(old('isi_balasan') ?? ''); ?></textarea>

                        <small class="text-muted">
                            Balasan akan dikirim ke alamat email pengguna.
                        </small>

                    </div>


                    <!-- TOMBOL -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="<?= base_url('admin/saran'); ?>"
                           class="btn btn-secondary">
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Kirim balasan ini melalui email?');"
                        >
                            <i class="fas fa-paper-plane me-1"></i>
                            Kirim Balasan
                        </button>

                    </div>

                </form>

            <?php endif; ?>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>