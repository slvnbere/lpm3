<?= $this->extend('layout/template_publik'); ?>

<?= $this->section('content'); ?>
<div class="container py-5">
    <!-- Section Sambutan Pimpinan -->
    <div class="row align-items-center mb-5 g-4">
        <div class="col-md-4 text-center">
            <div class="p-3 bg-white rounded-4 shadow-sm border">
                <!-- Foto Ketua LPM -->
                <img src="<?= base_url('assets/img/ketua-lpm.jpg'); ?>" alt="Ketua LPM STBA JIA" class="img-fluid rounded-3 mb-3 shadow-sm" style="max-height: 280px; object-fit: cover;">
                <h5 class="fw-bold mb-1 text-navy">Ketua LPM</h5>
                <p class="text-muted small mb-0 fw-semibold">Rahayu Aprilianti, SS., M.Pd.</p>
            </div>
        </div>
        <div class="col-md-8">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">
                <i class="fas fa-quote-left me-1"></i> Sambutan Pimpinan
            </span>
            <h2 class="fw-bold mb-3 text-navy">Komitmen Penjaminan Mutu STBA JIA</h2>
            <p class="lead text-muted">
                Selamat datang di portal resmi Lembaga Penjaminan Mutu (LPM) STBA JIA. 
            </p>
            <p class="text-muted lh-lg">
                LPM JIA mempunyai tanggung jawab penuh untuk menyusun sistem manajemen mutu, menjamin pelaksanaan sistem manajemen mutu, melakukan evaluasi, serta terus-menerus meningkatkan dan mengembangkan sistem penjaminan mutu secara berkelanjutan. Upaya ini dilaksanakan secara menyeluruh baik pada tingkat Sekolah Tinggi, program studi, hingga peningkatan kapasitas sumber daya dosen.
            </p>
        </div>
    </div>

    <hr class="my-5 border-secondary opacity-25">

    <!-- Section Profil, Fungsi, & Tujuan -->
    <div class="row g-4">
        <!-- Profil Singkat -->
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 bg-light">
                <h3 class="fw-bold text-navy mb-3"><i class="fas fa-university me-2 text-warning"></i>Profil LPM JIA</h3>
                <p class="text-muted mb-0 lh-lg">
                    Lembaga Penjaminan Mutu STBA JIA (disingkat LPM JIA) merupakan unit kerja terstruktur di lingkungan STBA JIA yang bertugas mengawal ketaatan asas penyelenggaraan pendidikan tinggi sesuai dengan standar nasional dan kriteria kekhasan institusi.
                </p>
            </div>
        </div>

        <!-- Fungsi LPM -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 p-4">
                <h4 class="fw-bold text-navy mb-3"><i class="fas fa-list-check me-2 text-warning"></i>Fungsi Utama</h4>
                <ul class="text-muted small lh-lg mb-0 ps-3">
                    <li class="mb-2">Mengkoordinir sosialisasi pelaksanaan AIPT dan mengkoordinir pelaksanaan persiapan AIPT.</li>
                    <li class="mb-2">Menyetujui dokumen akan kecukupannya sebelum diterbitkan.</li>
                    <li class="mb-2">Mempersiapkan dan memastikan pelaksanaan program Audit Mutu Internal (AMI).</li>
                    <li class="mb-2">Mengkoordinasikan tim dalam kegiatan penetapan kebijakan, manual, standar, dan formulir SPMI (dokumen SPMI) dengan menjadikan visi, misi, dan tujuan STBA JIA sebagai dasar SPMI.</li>
                    <li>Melakukan pembuatan instrumen yang mengelaborasi unit terkait internal maupun eksternal, merujuk kebijakan nasional, Sekolah Tinggi, *benchmarking*, serta rumusan item khas STBA JIA.</li>
                </ul>
            </div>
        </div>

        <!-- Tujuan LPM -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 p-4">
                <h4 class="fw-bold text-navy mb-3"><i class="fas fa-bullseye me-2 text-warning"></i>Tujuan Strategis</h4>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>
                    <p class="text-muted small mb-0">Menjamin terlaksananya Sistem Penjaminan Mutu Internal (SPMI) dan Evaluasi Mutu Internal (EMI) secara konsisten.</p>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>
                    <p class="text-muted small mb-0">Menjamin tercapainya Akreditasi Program Studi (Diploma Tiga dan Strata 1) serta memperoleh Akreditasi Institusi Perguruan Tinggi (AIPT).</p>
                </div>
                <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle text-success fs-5 me-3 mt-1"></i>
                    <p class="text-muted small mb-0">Menjamin perolehan Jurnal Artikel Ilmiah yang terakreditasi di lingkungan STBA JIA.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>