<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<?php
$daftarKategori = $daftarKategori ?? [];
$filterKategori = $filterKategori ?? '';
$daftarDokumen = $daftarDokumen ?? [];
$keyword = $keyword ?? '';
?>

<div class="container-fluid">

    <!-- JUDUL HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Kelola Dokumen</h4>
            <p class="text-muted mb-0">
                Kelola dokumen dan arsip Lembaga Penjaminan Mutu.
            </p>
        </div>

        <a href="<?= base_url('admin/dokumen/tambah') ?>"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Dokumen
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- FILTER DAN PENCARIAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="<?= base_url('admin/dokumen') ?>"
                  method="get"
                  class="row g-3">

                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        Cari Dokumen
                    </label>

                    <input type="text"
                           name="keyword"
                           class="form-control"
                           placeholder="Masukkan judul dokumen..."
                           value="<?= esc($keyword) ?>">
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-semibold">
                        Kategori Dokumen
                    </label>

                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        <?php foreach ($daftarKategori as $kategori) : ?>
                            <option value="<?= esc($kategori['id']) ?>"
                                <?= (string) $filterKategori === (string) $kategori['id'] ? 'selected' : '' ?>>
                                <?= esc($kategori['nama_kategori']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Cari
                    </button>

                    <a href="<?= base_url('admin/dokumen') ?>"
                       class="btn btn-secondary"
                       title="Reset filter">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                </div>

            </form>
        </div>
    </div>

    <!-- TABEL DOKUMEN -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-folder-open me-2 text-primary"></i>
                Daftar Dokumen
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="55">No.</th>
                            <th>Judul Dokumen</th>
                            <th>Kategori</th>
                            <th>Tanggal Dokumen</th>
                            <th>Status</th>
                            <th>Nama File</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarDokumen)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($daftarDokumen as $dokumen) : ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <div class="fw-semibold">
                                            <?= esc($dokumen['judul'] ?? '-') ?>
                                        </div>

                                        <?php if (!empty($dokumen['deskripsi'])) : ?>
                                            <small class="text-muted">
                                                <?= esc($dokumen['deskripsi']) ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= esc($dokumen['nama_kategori'] ?? '-') ?>
                                    </td>

                                    <td>
                                        <?= !empty($dokumen['tanggal_dokumen'])
                                            ? date('d-m-Y', strtotime($dokumen['tanggal_dokumen']))
                                            : '-' ?>
                                    </td>

                                    <td>
                                        <?php if (($dokumen['status'] ?? '') === 'tersedia') : ?>
                                            <span class="badge bg-success">
                                                Tersedia
                                            </span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary">
                                                Arsip
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= esc($dokumen['file_asli'] ?? '-') ?>
                                    </td>

                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-1">

                                            <a href="<?= base_url('admin/dokumen/unduh/' . $dokumen['id']) ?>"
                                               class="btn btn-sm btn-success"
                                               title="Unduh">
                                                <i class="fas fa-download"></i>
                                            </a>

                                            <a href="<?= base_url('admin/dokumen/edit/' . $dokumen['id']) ?>"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="<?= base_url('admin/dokumen/hapus/' . $dokumen['id']) ?>"
                                                  method="post"
                                                  onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">

                                                <?= csrf_field() ?>

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </form>

                                        </div>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-folder-open fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">
                                        Belum ada dokumen yang tersedia.
                                    </p>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
            </div>

            <div class="text-muted small mt-2">
                Total dokumen: <?= count($daftarDokumen) ?>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>