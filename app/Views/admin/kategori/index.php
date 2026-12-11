
<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
$daftarKategori = $daftarKategori ?? [];
$kategoriEdit = $kategoriEdit ?? null;

$sedangEdit = !empty($kategoriEdit);
$idKategori = (int) ($kategoriEdit['id'] ?? 0);
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Kategori Dokumen</h3>
    <p class="text-secondary mb-0">
        Kelola kategori untuk mengelompokkan dokumen LPM.
    </p>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= esc(session()->getFlashdata('success')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- FORM TAMBAH / EDIT -->
<div class="panel p-3 p-md-4 mb-4">

    <h5 class="fw-bold mb-3">
        <?= $sedangEdit ? 'Edit Kategori' : 'Tambah Kategori'; ?>
    </h5>

    <form action="<?= $sedangEdit
        ? base_url('admin/kategori/update/' . $idKategori)
        : base_url('admin/kategori/simpan'); ?>"
        method="post">

        <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold">
                Nama Kategori
            </label>

            <input type="text"
                   name="nama_kategori"
                   id="nama_kategori"
                   class="form-control"
                   value="<?= esc(old('nama_kategori') ?? ($kategoriEdit['nama_kategori'] ?? '')); ?>"
                   placeholder="Masukkan nama kategori"
                   maxlength="150"
                   required>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                <?= $sedangEdit ? 'Update Kategori' : 'Simpan Kategori'; ?>
            </button>

            <?php if ($sedangEdit) : ?>
                <a href="<?= base_url('admin/kategori'); ?>"
                   class="btn btn-secondary">
                    Batal
                </a>
            <?php endif; ?>
        </div>

    </form>
</div>

<!-- TABEL KATEGORI -->
<div class="panel p-3 p-md-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Daftar Kategori</h5>

        <span class="badge bg-primary">
            <?= count($daftarKategori); ?> Kategori
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th width="70">No.</th>
                    <th>Nama Kategori</th>
                    <th width="160" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($daftarKategori)) : ?>

                    <?php foreach ($daftarKategori as $index => $itemKategori) : ?>
                        <tr>
                            <td><?= $index + 1; ?></td>

                            <td class="fw-semibold">
                                <?= esc($itemKategori['nama_kategori']); ?>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="<?= base_url('admin/kategori/edit/' . $itemKategori['id']); ?>"
                                       class="btn btn-sm btn-warning"
                                       title="Edit kategori">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="<?= base_url('admin/kategori/hapus/' . $itemKategori['id']); ?>"
                                          method="post"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">

                                        <?= csrf_field(); ?>

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus kategori">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="3" class="text-center text-secondary py-4">
                            Belum ada kategori dokumen.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<?= $this->endSection(); ?>