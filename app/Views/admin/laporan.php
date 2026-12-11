<?= $this->extend('admin/layout'); ?>

<?= $this->section('content'); ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Laporan Keseluruhan Website</h3>
    <p class="text-secondary mb-0">
        Rekap data dan pengelolaan website LPM STBA JIA.
    </p>
</div>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="panel p-3 p-md-4 mb-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

        <div>
            <h5 class="fw-bold mb-1">Rekapitulasi Data Website</h5>
            <p class="text-secondary mb-0">
                Data diambil langsung dari database website.
            </p>
        </div>

        <a href="<?= base_url('admin/laporan/cetak'); ?>"
           target="_blank"
           class="btn btn-primary">
            <i class="fas fa-file-pdf me-2"></i>
            Cetak Laporan PDF
        </a>

    </div>

    <hr>

    <div class="row g-3">

        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <small class="text-secondary">Total Seluruh Data</small>
                <h2 class="fw-bold mb-0">
                    <?= number_format($totalData ?? 0, 0, ',', '.'); ?>
                </h2>
                <small class="text-secondary">Data dari seluruh tabel utama</small>
            </div>
        </div>

        <div class="col-md-6">
            <div class="border rounded p-3 h-100">
                <small class="text-secondary">Jumlah Bagian Laporan</small>
                <h2 class="fw-bold mb-0">
                    <?= count($bagianLaporan ?? []); ?>
                </h2>
                <small class="text-secondary">Bagian yang berhasil dibaca</small>
            </div>
        </div>

    </div>
</div>


<div class="panel p-3 p-md-4">

    <h5 class="fw-bold mb-3">Rincian Data Website</h5>

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th width="70">No.</th>
                    <th>Bagian Laporan</th>
                    <th>Nama Tabel</th>
                    <th width="160" class="text-center">Jumlah Data</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($bagianLaporan)) : ?>

                    <?php foreach ($bagianLaporan as $i => $bagian) : ?>

                        <tr>
                            <td><?= $i + 1; ?></td>

                            <td class="fw-semibold">
                                <?= esc($bagian['judul']); ?>
                            </td>

                            <td>
                                <code><?= esc($bagian['nama_tabel']); ?></code>
                            </td>

                            <td class="text-center fw-bold">
                                <?= number_format($bagian['jumlah'], 0, ',', '.'); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else : ?>

                    <tr>
                        <td colspan="4" class="text-center text-secondary py-4">
                            Belum ada data yang dapat ditampilkan.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <div class="alert alert-info mt-3 mb-0">
        <i class="fas fa-info-circle me-2"></i>
        Laporan PDF mencakup seluruh data yang tersimpan pada tabel utama website,
        termasuk data yang belum selesai diproses.
    </div>

</div>

<?= $this->endSection(); ?>