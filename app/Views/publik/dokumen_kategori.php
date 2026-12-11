<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<?php
    $judulHalaman = $judulHalaman ?? 'Dokumen';
    $deskripsiHalaman = $deskripsiHalaman ?? '';
    $dokumen = $dokumen ?? [];

    $formatTanggal = static function ($tanggal) {
        if (empty($tanggal)) {
            return '-';
        }

        return date('d-m-Y', strtotime($tanggal));
    };
?>

<div class="container py-5">

    <!-- JUDUL HALAMAN -->
    <div class="mb-4">
        <h2 class="fw-bold">
            <?= esc($judulHalaman); ?>
        </h2>

        <?php if (!empty($deskripsiHalaman)): ?>
            <p class="text-muted mb-0">
                <?= esc($deskripsiHalaman); ?>
            </p>
        <?php endif; ?>
    </div>

    <hr class="mb-4">

    <!-- DAFTAR DOKUMEN -->
    <?php if (!empty($dokumen)): ?>

        <div class="row g-4">

            <?php foreach ($dokumen as $item): ?>

                <?php
                    $id = (int) ($item['id'] ?? 0);
                    $judul = $item['judul'] ?? 'Dokumen tanpa judul';
                    $deskripsi = $item['deskripsi'] ?? '';
                    $kategori = $item['nama_kategori'] ?? $judulHalaman;
                    $tanggal = $item['tanggal_dokumen'] ?? null;
                    $namaFile = $item['nama_file'] ?? '';

                    $ekstensi = strtolower(
                        pathinfo($namaFile, PATHINFO_EXTENSION)
                    );

                    $isPdf = $ekstensi === 'pdf';
                ?>

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 shadow-sm border-0">

                        <div class="card-body d-flex flex-column">

                            <!-- IKON DOKUMEN -->
                            <div class="mb-3">
                                <i class="fas fa-file-pdf text-danger fa-3x"></i>
                            </div>

                            <!-- JUDUL -->
                            <h5 class="card-title fw-bold">
                                <?= esc($judul); ?>
                            </h5>

                            <!-- DESKRIPSI -->
                            <p class="card-text text-muted">
                                <?= !empty($deskripsi)
                                    ? esc($deskripsi)
                                    : 'Tidak ada deskripsi dokumen.'; ?>
                            </p>

                            <!-- INFORMASI -->
                            <div class="mb-3">

                                <small class="d-block text-muted mb-2">
                                    <i class="fas fa-folder me-1"></i>
                                    <?= esc($kategori); ?>
                                </small>

                                <small class="d-block text-muted">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    <?= esc($formatTanggal($tanggal)); ?>
                                </small>

                            </div>

                            <div class="mt-auto">

                                <!-- TOMBOL AKSI -->
                                <div class="d-flex gap-2">

                                    <?php if ($isPdf): ?>

                                        <a
                                            href="<?= base_url('dokumen/lihat/' . $id); ?>"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="btn btn-outline-primary flex-fill"
                                        >
                                            <i class="fas fa-eye me-1"></i>
                                            Lihat PDF
                                        </a>

                                    <?php endif; ?>

                                    <a
                                        href="<?= base_url('dokumen/unduh-publik/' . $id); ?>"
                                        class="btn btn-primary flex-fill"
                                    >
                                        <i class="fas fa-download me-1"></i>
                                        Unduh
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <!-- KONDISI BELUM ADA DOKUMEN -->
        <div class="text-center py-5">

            <i class="fas fa-folder-open text-secondary fa-4x mb-3"></i>

            <h5 class="fw-bold">
                Belum Ada Dokumen
            </h5>

            <p class="text-muted">
                Dokumen untuk halaman ini belum tersedia.
                Silakan kunjungi kembali nanti.
            </p>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection(); ?>