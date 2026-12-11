<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
$dataStaf = $staf ?? [];

$idStaf = $dataStaf['id_staf']
    ?? $dataStaf['id']
    ?? 0;
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Edit Data Staf</h3>
    <p class="text-secondary mb-0">
        Ubah informasi staf LPM.
    </p>
</div>

<div class="panel p-3 p-md-4">

    <form action="<?= base_url('admin/staf/update/' . $idStaf); ?>"
          method="post">

        <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="nama_staf" class="form-label fw-semibold">
                Nama Staf
            </label>

            <input type="text"
                   name="nama_staf"
                   id="nama_staf"
                   class="form-control"
                   value="<?= esc(old('nama_staf') ?? ($dataStaf['nama_staf'] ?? '')); ?>"
                   placeholder="Masukkan nama staf"
                   required>
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label fw-semibold">
                Jabatan
            </label>

            <input type="text"
                   name="jabatan"
                   id="jabatan"
                   class="form-control"
                   value="<?= esc(old('jabatan') ?? ($dataStaf['jabatan'] ?? '')); ?>"
                   placeholder="Masukkan jabatan staf"
                   required>
        </div>

        <div class="mb-4">
            <label for="urutan" class="form-label fw-semibold">
                Urutan Tampilan
            </label>

            <input type="number"
                   name="urutan"
                   id="urutan"
                   class="form-control"
                   value="<?= esc(old('urutan') ?? ($dataStaf['urutan'] ?? '1')); ?>"
                   min="1"
                   required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                Update
            </button>

            <a href="<?= base_url('admin/staf'); ?>"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

<?= $this->endSection(); ?>
