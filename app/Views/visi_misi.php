<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    <div class="text-center mb-5">
        <h6 class="text-primary fw-bold text-uppercase">Arah & Landasan Strategis</h6>
        <h2 class="fw-bold text-navy">Visi, Misi & Tujuan STBA JIA</h2>
        <div class="mx-auto bg-warning" style="height: 4px; width: 80px; border-radius: 2px;"></div>
    </div>

    <!-- Visi -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 bg-navy text-white text-center rounded-4">
                <span class="badge bg-warning text-dark align-self-center px-3 py-2 rounded-pill fw-bold mb-3">VISI</span>
                <p class="fs-5 lead mb-0 fw-normal">
                    "Menjadikan perguruan tinggi swasta terbaik yang bereputasi nasional dan global, serta memberikan kontribusi positif untuk kemajuan generasi penerus bangsa."
                </p>
            </div>
        </div>
    </div>

    <!-- Misi & Tujuan -->
    <div class="row justify-content-center g-4">
        <!-- Misi -->
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 p-md-5 mb-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-warning text-dark rounded-3 p-3 me-3">
                        <i class="fas fa-bullseye fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-0">MISI</h3>
                </div>
                
                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3">
                            <span class="badge bg-navy text-white me-3 mt-1 fs-6 rounded-circle" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">1</span>
                            <p class="text-muted mb-0 lh-lg">Menyelenggarakan kegiatan kemahasiswaan setiap semester.</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3">
                            <span class="badge bg-navy text-white me-3 mt-1 fs-6 rounded-circle" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">2</span>
                            <p class="text-muted mb-0 lh-lg">Memperkenalkan sekaligus meningkatkan nilai integritas dalam lembaga kemahasiswaan.</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3">
                            <span class="badge bg-navy text-white me-3 mt-1 fs-6 rounded-circle" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">3</span>
                            <p class="text-muted mb-0 lh-lg">Membangun <i>bargaining position</i> lembaga dengan fokus pada kualitas SDM dan kualitas program.</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3">
                            <span class="badge bg-navy text-white me-3 mt-1 fs-6 rounded-circle" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">4</span>
                            <p class="text-muted mb-0 lh-lg">Mengoptimalkan dan/atau menciptakan sarana media bagi mahasiswa sebagai penunjang <i>Public Relation</i> lembaga.</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3">
                            <span class="badge bg-navy text-white me-3 mt-1 fs-6 rounded-circle" style="width: 28px; height: 28px; display: flex; align-items: center; justify-content: center;">5</span>
                            <p class="text-muted mb-0 lh-lg">Membangun <i>image</i> lembaga sebagai salah satu sentral pencerdasan mahasiswa dengan <i>core</i> Bahasa dan Sastra secara umum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tujuan -->
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm p-4 p-md-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-success text-white rounded-3 p-3 me-3">
                        <i class="fas fa-flag fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-navy mb-0">TUJUAN</h3>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3 border-start border-success border-4">
                            <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>
                            <p class="text-muted mb-0 lh-lg">Menghasilkan lulusan unggul dan berdaya saing untuk memperoleh pekerjaan yang layak.</p>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="d-flex align-items-start p-3 bg-light rounded-3 border-start border-success border-4">
                            <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>
                            <p class="text-muted mb-0 lh-lg">Menghasilkan serta mengimplementasikan karya penelitian agar memberikan manfaat dan dampak nyata bagi masyarakat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>