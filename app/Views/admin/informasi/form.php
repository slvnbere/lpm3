<?php
// DATA KONTEN
$kontenData = (isset($konten) && is_array($konten))
    ? $konten
    : [];

$isEdit = !empty($kontenData);

// JUDUL HALAMAN
$titleData = '';
if (isset($title) && is_string($title)) {
    $titleData = $title;
}

$judulHalaman = $titleData !== ''
    ? $titleData
    : ($isEdit ? 'Edit Konten' : 'Tambah Konten');

// AKSI FORM
$aksiData = '';
if (isset($aksi) && is_string($aksi)) {
    $aksiData = $aksi;
}

$aksiForm = $aksiData !== ''
    ? $aksiData
    : ($isEdit
        ? 'update/' . (int) ($kontenData['id'] ?? 0)
        : 'simpan');

// NILAI INPUT
$judul = old('judul', $kontenData['judul'] ?? '');
$jenis = old('jenis', $kontenData['jenis'] ?? 'berita_informasi');
$isi = old('isi', $kontenData['isi'] ?? '');
$status = old('status', $kontenData['status'] ?? 'draft');

$tanggal = old('tanggal_publikasi', '');

if ($tanggal === '' && !empty($kontenData['tanggal_publikasi'])) {
    $tanggal = date(
        'Y-m-d\TH:i',
        strtotime($kontenData['tanggal_publikasi'])
    );
}
?>
<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= site_url('admin/informasi') ?>" class="text-decoration-none">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <h3 class="mt-3"><?= esc($judulHalaman) ?></h3>
</div>

<?php if ($error = session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc((string) $error) ?>
    </div>
<?php endif; ?>

<?php $errors = session()->getFlashdata('errors'); ?>

<?php if (is_array($errors) && !empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= esc((string) $error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="content-card">

    <form
        action="<?= site_url('admin/informasi/' . $aksiForm) ?>"
        method="post"
        enctype="multipart/form-data"
    >

        <?= csrf_field() ?>

        <!-- JUDUL -->
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Konten</label>

            <input
                type="text"
                id="judul"
                name="judul"
                class="form-control"
                maxlength="200"
                value="<?= esc((string) $judul) ?>"
                placeholder="Masukkan judul konten"
                required
            >
        </div>

        <!-- JENIS -->
        <div class="mb-3">
            <label for="jenis" class="form-label">Jenis Konten</label>

            <select id="jenis" name="jenis" class="form-select" required>
                <option value="berita_informasi"
                    <?= $jenis === 'berita_informasi' ? 'selected' : '' ?>>
                    Berita & Informasi
                </option>

                <option value="pengumuman"
                    <?= $jenis === 'pengumuman' ? 'selected' : '' ?>>
                    Pengumuman
                </option>
            </select>
        </div>

        <!-- ISI -->
        <div class="mb-3">
            <label for="isi" class="form-label">Isi Konten</label>

            <textarea
                id="isi"
                name="isi"
                class="form-control"
                rows="8"
                placeholder="Tuliskan isi berita atau pengumuman..."
                required
            ><?= esc((string) $isi) ?></textarea>
        </div>

        <!-- GAMBAR -->
        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar</label>

            <input
                type="file"
                id="gambar"
                name="gambar"
                class="form-control"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small class="text-muted">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            </small>
        </div>

        <!-- GAMBAR LAMA -->
        <?php if ($isEdit && !empty($kontenData['gambar'])): ?>
            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label>
                <br>

                <img
                    src="<?= base_url($kontenData['gambar']) ?>"
                    alt="Gambar konten"
                    style="max-width:220px; max-height:150px; object-fit:cover; border-radius:8px;"
                >
            </div>
        <?php endif; ?>

        <!-- TANGGAL -->
        <div class="mb-3">
            <label for="tanggal_publikasi" class="form-label">
                Tanggal Publikasi
            </label>

            <input
                type="datetime-local"
                id="tanggal_publikasi"
                name="tanggal_publikasi"
                class="form-control"
                value="<?= esc((string) $tanggal) ?>"
            >

            <small class="text-muted">
                Jika dikosongkan dan status diterbitkan, tanggal akan diisi otomatis.
            </small>
        </div>

        <!-- STATUS -->
        <div class="mb-4">
            <label for="status" class="form-label">Status Konten</label>

            <select id="status" name="status" class="form-select" required>
                <option value="draft"
                    <?= $status === 'draft' ? 'selected' : '' ?>>
                    Draft
                </option>

                <option value="diterbitkan"
                    <?= $status === 'diterbitkan' ? 'selected' : '' ?>>
                    Diterbitkan
                </option>
            </select>
        </div>

        <!-- TOMBOL -->
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i>
            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Konten' ?>
        </button>

        <a href="<?= site_url('admin/informasi') ?>" class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?= $this->endSection() ?>