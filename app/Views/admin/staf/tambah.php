<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Tambah Data Staf</h3>
    <p class="text-secondary mb-0">
        Masukkan informasi staf LPM.
    </p>
</div>

<div class="panel p-3 p-md-4">

    <form action="<?= base_url('admin/staf/simpan'); ?>"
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
                   value="<?= esc(old('nama_staf') ?? ''); ?>"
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
                   value="<?= esc(old('jabatan') ?? ''); ?>"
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
                   value="<?= esc(old('urutan') ?? '1'); ?>"
                   min="1"
                   required>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                Simpan
            </button>

            <a href="<?= base_url('admin/staf'); ?>"
               class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </form>
</div>

<?= $this->endSection(); ?>
