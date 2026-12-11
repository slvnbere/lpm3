<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
$daftarStaf = $staf ?? [];
?>

<!-- Judul Halaman -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Data Staf LPM</h3>
        <p class="text-secondary mb-0">
            Kelola data staf Lembaga Penjaminan Mutu.
        </p>
    </div>

    <a href="<?= base_url('admin/staf/tambah'); ?>"
       class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        Tambah Staf
    </a>
</div>

<!-- Pesan Notifikasi -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')); ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')); ?>
    </div>
<?php endif; ?>

<!-- Tabel Data Staf -->
<div class="panel p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Staf</h5>
        <span class="badge bg-primary">
            <?= count($daftarStaf); ?> Staf
        </span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th width="60">No.</th>
                    <th>Nama Staf</th>
                    <th>Jabatan</th>
                    <th>Urutan</th>
                    <th width="170">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($daftarStaf)) : ?>

                    <?php foreach ($daftarStaf as $index => $item) : ?>
                        <?php
                        $idStaf = $item['id_staf']
                            ?? $item['id']
                            ?? 0;
                        ?>

                        <tr>
                            <td><?= $index + 1; ?></td>

                            <td class="fw-semibold">
                                <?= esc($item['nama_staf'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= esc($item['jabatan'] ?? '-'); ?>
                            </td>

                            <td>
                                <?= esc($item['urutan'] ?? '-'); ?>
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="<?= base_url('admin/staf/edit/' . $idStaf); ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-pen"></i>
                                        Edit
                                    </a>

                                    <form action="<?= base_url('admin/staf/delete/' . $idStaf); ?>"
                                          method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus data staf ini?');">

                                        <?= csrf_field(); ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="5">
                            <div class="empty">
                                <i class="fas fa-users"></i>
                                Belum ada data staf.
                            </div>
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection(); ?>
