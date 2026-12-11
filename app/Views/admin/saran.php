<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
$dataSaran = $saran ?? [];

function labelStatusSaran($status)
{
    return match ($status) {
        'menunggu' => [
            'label' => 'Menunggu',
            'class' => 'bg-warning text-dark'
        ],
        'sedang_diproses' => [
            'label' => 'Sedang Diproses',
            'class' => 'bg-primary'
        ],
        'selesai' => [
            'label' => 'Selesai',
            'class' => 'bg-success'
        ],
        default => [
            'label' => ucfirst($status),
            'class' => 'bg-secondary'
        ]
    };
}
?>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Saran Masuk</h4>
            <p class="text-muted mb-0">
                Daftar saran, masukan, dan laporan dari pengguna website LPM.
            </p>
        </div>

        <span class="badge bg-primary px-3 py-2">
            <?= count($dataSaran); ?> Saran
        </span>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')); ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')); ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- TABEL SARAN -->
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-inbox me-2 text-primary"></i>
                Daftar Saran Pengguna
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No.</th>
                            <th>Nama Pengirim</th>
                            <th>Email</th>
                            <th>Subjek</th>
                            <th>Tanggal Kirim</th>
                            <th>Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($dataSaran)) : ?>

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada saran yang masuk.
                                    </p>
                                </td>
                            </tr>

                        <?php else : ?>

                            <?php foreach ($dataSaran as $i => $item) : ?>

                                <?php $status = labelStatusSaran($item['status']); ?>

                                <tr>
                                    <td><?= $i + 1; ?></td>

                                    <td>
                                        <div class="fw-semibold">
                                            <?= esc($item['nama_pengirim']); ?>
                                        </div>
                                    </td>

                                    <td><?= esc($item['email_pengirim']); ?></td>

                                    <td><?= esc($item['subjek']); ?></td>

                                    <td>
                                        <?= date(
                                            'd-m-Y H:i',
                                            strtotime($item['tanggal_kirim'])
                                        ); ?>
                                    </td>

                                    <td>
                                        <span class="badge <?= $status['class']; ?>">
                                            <?= esc($status['label']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <button type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailSaran<?= $item['id']; ?>">
                                            <i class="fas fa-eye me-1"></i>
                                            Detail
                                        </button>
                                    </td>
                                </tr>

                                <!-- MODAL DETAIL SARAN -->
                                <div class="modal fade"
                                     id="detailSaran<?= $item['id']; ?>"
                                     tabindex="-1"
                                     aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 shadow">

                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="fas fa-comment-dots me-2"></i>
                                                    Detail Saran
                                                </h5>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">
                                                </button>
                                            </div>

                                            <div class="modal-body">

                                                <div class="mb-3">
                                                    <label class="text-muted small">
                                                        Nama Pengirim
                                                    </label>
                                                    <div class="fw-semibold">
                                                        <?= esc($item['nama_pengirim']); ?>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">
                                                        Email Pengirim
                                                    </label>
                                                    <div>
                                                        <?= esc($item['email_pengirim']); ?>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">
                                                        Subjek
                                                    </label>
                                                    <div class="fw-semibold">
                                                        <?= esc($item['subjek']); ?>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">
                                                        Isi Saran atau Laporan
                                                    </label>

                                                    <div class="border rounded-3 p-3 bg-light"
                                                         style="white-space: pre-wrap;"><?= esc($item['isi_saran']); ?></div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-muted small">
                                                        Tanggal Pengiriman
                                                    </label>
                                                    <div>
                                                        <?= date(
                                                            'd-m-Y H:i',
                                                            strtotime($item['tanggal_kirim'])
                                                        ); ?>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="text-muted small">
                                                        Status
                                                    </label>
                                                    <div>
                                                        <span class="badge <?= $status['class']; ?>">
                                                            <?= esc($status['label']); ?>
                                                        </span>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="modal-footer">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                    Tutup
                                                </button>

                                                <?php if ($item['status'] !== 'selesai') : ?>
                                                    <a href="<?= base_url('admin/saran/balas/' . $item['id']); ?>"
                                                       class="btn btn-primary">
                                                        <i class="fas fa-reply me-1"></i>
                                                        Balas Saran
                                                    </a>
                                                <?php else : ?>
                                                    <span class="badge bg-success py-2 px-3">
                                                        <i class="fas fa-check-circle me-1"></i>
                                                        Sudah Selesai
                                                    </span>
                                                <?php endif; ?>

                                            </div>

                                        </div>
                                    </div>
                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>