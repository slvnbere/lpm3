<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<?php
$dataDokumen = $dokumen ?? [];
$sedangEdit = !empty($dataDokumen);
$idDokumen = (int) ($dataDokumen['id'] ?? 0);

$daftarKategori = $daftarKategori ?? $kategori ?? [];

$kategoriTerpilih = old('kategori_id')
    ?? ($dataDokumen['kategori_id'] ?? '');
?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">
        <?= $sedangEdit ? 'Edit Dokumen' : 'Tambah Dokumen'; ?>
    </h3>

    <p class="text-secondary mb-0">
        <?= $sedangEdit
            ? 'Ubah informasi atau file dokumen LPM.'
            : 'Masukkan informasi dan unggah dokumen LPM.'; ?>
    </p>
</div>

<!-- NOTIFIKASI ERROR -->
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= esc(session()->getFlashdata('error')); ?>
        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- NOTIFIKASI VALIDASI -->
<?php $errors = session()->getFlashdata('errors'); ?>

<?php if (!empty($errors)) : ?>
    <div class="alert alert-danger">
        <strong>Periksa kembali data berikut:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach ($errors as $error) : ?>
                <li><?= esc($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="panel p-3 p-md-4">

    <form action="<?= $sedangEdit
            ? base_url('admin/dokumen/update/' . $idDokumen)
            : base_url('admin/dokumen/simpan'); ?>"
          method="post"
          enctype="multipart/form-data">

        <?= csrf_field(); ?>

        <!-- JUDUL DOKUMEN -->
        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold">
                Judul Dokumen
            </label>

            <input type="text"
                   name="judul"
                   id="judul"
                   class="form-control"
                   value="<?= esc(old('judul') ?? ($dataDokumen['judul'] ?? '')); ?>"
                   placeholder="Masukkan judul dokumen"
                   maxlength="200"
                   required>
        </div>

        <!-- KATEGORI DOKUMEN -->
        <div class="mb-3">
            <label for="kategori_id" class="form-label fw-semibold">
                Kategori Dokumen
            </label>

            <select name="kategori_id"
                    id="kategori_id"
                    class="form-select"
                    required>

                <option value="">
                    Pilih kategori dokumen
                </option>

                <?php foreach ($daftarKategori as $itemKategori) : ?>
                    <option value="<?= (int) $itemKategori['id']; ?>"
                        <?= (string) $kategoriTerpilih === (string) $itemKategori['id']
                            ? 'selected'
                            : ''; ?>>

                        <?= esc($itemKategori['nama_kategori']); ?>

                    </option>
                <?php endforeach; ?>

            </select>

            <?php if (empty($daftarKategori)) : ?>
                <small class="text-danger">
                    Kategori belum tersedia. Periksa tabel kategori_dokumen.
                </small>
            <?php endif; ?>
        </div>

        <!-- DESKRIPSI -->
        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">
                Deskripsi
            </label>

            <textarea name="deskripsi"
                      id="deskripsi"
                      class="form-control"
                      rows="4"
                      placeholder="Masukkan deskripsi dokumen (opsional)"><?= esc(old('deskripsi') ?? ($dataDokumen['deskripsi'] ?? '')); ?></textarea>
        </div>

        <!-- TANGGAL DOKUMEN -->
        <div class="mb-3">
            <label for="tanggal_dokumen" class="form-label fw-semibold">
                Tanggal Dokumen
            </label>

            <input type="date"
                   name="tanggal_dokumen"
                   id="tanggal_dokumen"
                   class="form-control"
                   value="<?= esc(old('tanggal_dokumen') ?? ($dataDokumen['tanggal_dokumen'] ?? date('Y-m-d'))); ?>"
                   required>
        </div>

        <!-- STATUS -->
        <?php
        $statusTerpilih = old('status')
            ?? ($dataDokumen['status'] ?? 'tersedia');
        ?>

        <div class="mb-3">
            <label for="status" class="form-label fw-semibold">
                Status Dokumen
            </label>

            <select name="status"
                    id="status"
                    class="form-select"
                    required>

                <option value="tersedia"
                    <?= $statusTerpilih === 'tersedia' ? 'selected' : ''; ?>>
                    Tersedia
                </option>

                <option value="arsip"
                    <?= $statusTerpilih === 'arsip' ? 'selected' : ''; ?>>
                    Arsip
                </option>

            </select>
        </div>

        <!-- FILE DOKUMEN -->
        <div class="mb-4">
            <label for="file" class="form-label fw-semibold">
                File Dokumen
                <?= $sedangEdit ? '(Opsional jika tidak diganti)' : ''; ?>
            </label>

            <?php if ($sedangEdit && !empty($dataDokumen['file_asli'])) : ?>
                <div class="mb-2 p-3 bg-light rounded">
                    <small class="text-secondary">
                        File saat ini:
                    </small>

                    <div class="fw-semibold">
                        <i class="fas fa-file me-1"></i>
                        <?= esc($dataDokumen['file_asli']); ?>
                    </div>
                </div>
            <?php endif; ?>

            <input type="file"
                   name="file"
                   id="file"
                   class="form-control"
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip"
                   <?= $sedangEdit ? '' : 'required'; ?>>

            <small class="text-secondary">
                Format: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP.
                Maksimal 10 MB.
            </small>
        </div>

        <!-- TOMBOL -->
        <div class="d-flex gap-2 flex-wrap">

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                <?= $sedangEdit ? 'Update' : 'Simpan'; ?>
            </button>

            <a href="<?= base_url('admin/dokumen'); ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>
</div>

<?= $this->endSection(); ?>