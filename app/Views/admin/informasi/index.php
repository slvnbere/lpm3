<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Berita & Informasi</h3>
        <p class="text-muted mb-0">Kelola berita, informasi, dan pengumuman LPM.</p>
    </div>

    <a href="<?= site_url('admin/informasi/tambah') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Konten
    </a>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th width="55">No.</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Tanggal Publikasi</th>
                    <th>Status</th>
                    <th width="155">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($konten)): ?>
                    <?php $no = 1; ?>
                    <?php foreach ($konten as $item): ?>
                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <strong><?= esc($item['judul']) ?></strong>
                            </td>

                            <td>
                                <?php if ($item['jenis'] === 'pengumuman'): ?>
                                    <span class="badge bg-info">Pengumuman</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">Berita & Informasi</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= !empty($item['tanggal_publikasi'])
                                    ? date('d-m-Y H:i', strtotime($item['tanggal_publikasi']))
                                    : '-' ?>
                            </td>

                            <td>
                                <?php if ($item['status'] === 'diterbitkan'): ?>
                                    <span class="badge bg-success">Diterbitkan</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Draft</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?= site_url('admin/informasi/edit/' . $item['id']) ?>"
                                   class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="<?= site_url('admin/informasi/hapus/' . $item['id']) ?>"
                                      method="post"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus konten ini?')">

                                    <?= csrf_field() ?>

                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada berita, informasi, atau pengumuman.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>