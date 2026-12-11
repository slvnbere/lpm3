<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>

<?php
/**
 * Semua data pada halaman ini berasal dari tabel staf_lpm.
 *
 * Data dibedakan berdasarkan isi kolom jabatan:
 * - Jabatan pengurus LPM ditampilkan pada bagian Struktur Organisasi LPM.
 * - Jabatan dosen dan unit karyawan ditampilkan pada bagian personel STBA JIA.
 */

$semuaStaf = $staf ?? [];

$kategoriPersonel = [
    'English Native Speaker',
    'Japan Native Speaker',
    'Dosen Tetap',
    'Dosen Tidak Tetap',
    'Perpustakaan',
    'Bagian Keuangan',
    'Bagian Akademik',
    'Front Office',
    'JIA Business Center',
    'Media Production',
    'Keamanan',
    'Kebersihan',
    'Teknisi & Pemeliharaan',
];

$stafLpm = [];
$personel = [];

foreach ($semuaStaf as $item) {
    $jabatan = trim($item['jabatan'] ?? '');

    if (in_array($jabatan, $kategoriPersonel, true)) {
        $personel[$jabatan][] = $item;
    } else {
        $stafLpm[] = $item;
    }
}

$kelompokKaryawan = [
    'Perpustakaan' => 'Pustakawan',
    'Bagian Keuangan' => 'Keuangan',
    'Bagian Akademik' => 'Akademik',
    'Front Office' => 'Front Office',
    'JIA Business Center' => 'JIA Business Center',
    'Media Production' => 'Tim Media Production',
    'Keamanan' => 'Security',
    'Kebersihan' => 'Cleaning Service',
    'Teknisi & Pemeliharaan' => 'Technical Service',
];
?>

<div class="container py-5">

    <!-- HEADER HALAMAN -->
    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase tracking-wide">Sumber Daya Manusia</h6>
        <h2 class="fw-bold text-navy">Struktur Organisasi & Personel STBA JIA</h2>
        <div class="mx-auto bg-warning mt-2" style="height: 4px; width: 80px; border-radius: 2px;"></div>
    </div>

<?php if (!empty($stafLpm)): ?>
    <!-- ========================================================= -->
    <!-- 1. STRUKTUR ORGANISASI LPM                                -->
    <!-- ========================================================= -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="card-header bg-navy text-white p-4 border-0 d-flex align-items-center">
            <div class="bg-warning text-dark rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-sitemap fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0 text-white">Struktur Organisasi LPM STBA JIA</h4>
                <p class="text-white-50 small mb-0">Pengurus & Tim Penjaminan Mutu Internal</p>
            </div>
        </div>

        <div class="card-body p-4 bg-light">
            <?php if (!empty($stafLpm)): ?>
                <div class="row justify-content-center g-4">
                    <?php foreach ($stafLpm as $s): ?>
                        <div class="col-md-4 col-sm-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100 text-center p-4 bg-white">
                                <div class="mx-auto bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-tie fs-3"></i>
                                </div>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-2 mx-auto fw-semibold">
                                    <?= esc($s['jabatan']); ?>
                                </span>
                                <h5 class="fw-bold text-navy mb-0"><?= esc($s['nama_staf']); ?></h5>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-info-circle fs-3 mb-2 d-block"></i>
                    <p class="mb-0">Data struktur organisasi LPM belum ditambahkan oleh Administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>


<?php endif; ?>

    <!-- ========================================================= -->
    <!-- 2. DATA DOSEN                                             -->
    <!-- ========================================================= -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
        <div class="card-header bg-navy text-white p-4 border-0 d-flex align-items-center">
            <div class="bg-warning text-dark rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-chalkboard-teacher fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0 text-white">Staf Dosen STBA JIA</h4>
                <p class="text-white-50 small mb-0">Tenaga pengajar profesional dan kompeten</p>
            </div>
        </div>

        <div class="card-body p-4">

            <!-- DOSEN NATIVE SPEAKER -->
            <?php
            $nativeSpeaker = array_merge(
                $personel['English Native Speaker'] ?? [],
                $personel['Japan Native Speaker'] ?? []
            );
            ?>

            <div class="mb-4">
                <h5 class="fw-bold text-navy mb-3 d-flex align-items-center">
                    <span class="badge bg-primary me-2"><i class="fas fa-globe-asia"></i></span>
                    Dosen Native Speaker
                </h5>

                <?php if (!empty($nativeSpeaker)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light text-navy">
                                <tr>
                                    <th style="width: 70px;" class="text-center fw-bold">No</th>
                                    <th class="fw-bold">Nama Dosen</th>
                                    <th class="fw-bold">Spesialisasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($nativeSpeaker as $no => $dosen): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no + 1; ?></td>
                                        <td class="fw-bold text-navy"><?= esc($dosen['nama_staf']); ?></td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                <?= esc($dosen['jabatan']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Data Native Speaker belum tersedia.</p>
                <?php endif; ?>
            </div>


            <!-- DOSEN TETAP -->
            <div class="mb-4">
                <h5 class="fw-bold text-navy mb-3 d-flex align-items-center">
                    <span class="badge bg-success me-2"><i class="fas fa-user-check"></i></span>
                    Dosen Tetap
                </h5>

                <?php $dosenTetap = $personel['Dosen Tetap'] ?? []; ?>

                <?php if (!empty($dosenTetap)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light text-navy">
                                <tr>
                                    <th style="width: 70px;" class="text-center fw-bold">No</th>
                                    <th class="fw-bold">Nama Dosen</th>
                                    <th style="width: 200px;" class="text-center fw-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dosenTetap as $no => $dosen): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no + 1; ?></td>
                                        <td class="fw-semibold"><?= esc($dosen['nama_staf']); ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill border border-success">
                                                <?= esc($dosen['jabatan']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Data Dosen Tetap belum tersedia.</p>
                <?php endif; ?>
            </div>


            <!-- DOSEN TIDAK TETAP -->
            <div>
                <h5 class="fw-bold text-navy mb-3 d-flex align-items-center">
                    <span class="badge bg-secondary me-2"><i class="fas fa-user-clock"></i></span>
                    Dosen Tidak Tetap
                </h5>

                <?php $dosenTidakTetap = $personel['Dosen Tidak Tetap'] ?? []; ?>

                <?php if (!empty($dosenTidakTetap)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light text-navy">
                                <tr>
                                    <th style="width: 70px;" class="text-center fw-bold">No</th>
                                    <th class="fw-bold">Nama Dosen</th>
                                    <th style="width: 200px;" class="text-center fw-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dosenTidakTetap as $no => $dosen): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no + 1; ?></td>
                                        <td class="fw-semibold"><?= esc($dosen['nama_staf']); ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill border">
                                                <?= esc($dosen['jabatan']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Data Dosen Tidak Tetap belum tersedia.</p>
                <?php endif; ?>
            </div>

        </div>
    </div>


    <!-- ========================================================= -->
    <!-- 3. DATA KARYAWAN                                          -->
    <!-- ========================================================= -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-navy text-white p-4 border-0 d-flex align-items-center">
            <div class="bg-warning text-dark rounded-circle p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                <i class="fas fa-users-cog fs-4"></i>
            </div>
            <div>
                <h4 class="fw-bold mb-0 text-white">Staf Karyawan STBA JIA</h4>
                <p class="text-white-50 small mb-0">Tenaga kependidikan dan pendukung operasional institusi</p>
            </div>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="table-light text-navy">
                        <tr>
                            <th style="width: 70px;" class="text-center fw-bold">No</th>
                            <th class="fw-bold">Nama Karyawan</th>
                            <th class="fw-bold">Unit / Divisi Kerja</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $nomorKaryawan = 1;
                        $adaKaryawan = false;
                        ?>

                        <?php foreach ($kelompokKaryawan as $jabatan => $judulKelompok): ?>
                            <?php $daftarKaryawan = $personel[$jabatan] ?? []; ?>

                            <?php if (!empty($daftarKaryawan)): ?>
                                <?php $adaKaryawan = true; ?>

                                <tr class="table-light">
                                    <td colspan="3" class="fw-bold text-navy bg-light">
                                        <?= esc($judulKelompok); ?>
                                    </td>
                                </tr>

                                <?php foreach ($daftarKaryawan as $karyawan): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $nomorKaryawan++; ?></td>
                                        <td class="fw-semibold"><?= esc($karyawan['nama_staf']); ?></td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary border border-primary px-3">
                                                <?= esc($karyawan['jabatan']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if (!$adaKaryawan): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    Data karyawan belum tersedia.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection(); ?>
