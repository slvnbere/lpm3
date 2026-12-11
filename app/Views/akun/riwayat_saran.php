
<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<div class="container py-5">

    <div class="mb-4">
        <a href="<?= base_url('akun-saya'); ?>"
           class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Akun Saya
        </a>

        <h3 class="fw-bold text-navy mt-3">
            <i class="fas fa-history me-2"></i>Riwayat Saran
        </h3>

        <p class="text-muted">
            Daftar saran yang pernah kamu kirim kepada LPM STBA JIA.
        </p>
    </div>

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

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <?php if (!empty($riwayat)) : ?>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Subjek</th>
                                <th>Tanggal Kirim</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = 1; ?>

                            <?php foreach ($riwayat as $item) : ?>

                                <?php
                                    $status = $item['status'] ?? 'menunggu';

                                    $badge = [
                                        'menunggu' => 'warning',
                                        'sedang_diproses' => 'primary',
                                        'selesai' => 'success',
                                    ];

                                    $label = [
                                        'menunggu' => 'Menunggu',
                                        'sedang_diproses' => 'Sedang Diproses',
                                        'selesai' => 'Selesai',
                                    ];
                                ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <span class="fw-semibold text-navy">
                                            <?= esc($item['subjek']); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= !empty($item['tanggal_kirim'])
                                            ? date('d-m-Y H:i', strtotime($item['tanggal_kirim']))
                                            : '-'; ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= $badge[$status] ?? 'secondary'; ?>">
                                            <?= $label[$status] ?? esc($status); ?>
                                        </span>
                                    </td>

                                    <td>
                                        <a href="<?= base_url('akun-saya/riwayat-saran/' . $item['id']); ?>"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>
                                            Detail
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

            <?php else : ?>

                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>

                    <h5 class="fw-bold text-navy">
                        Belum Ada Riwayat Saran
                    </h5>

                    <p class="text-muted mb-0">
                        Kamu belum pernah mengirimkan saran kepada LPM STBA JIA.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>