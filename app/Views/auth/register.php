<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Username - LPM STBA JIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15); }
        .btn-primary { background-color: #0d6efd; border-radius: 0.5rem; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="col-md-5">
        
        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card p-4">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark">Daftar Username User</h3>
                <p class="text-muted small">Cukup masukkan username unik kamu untuk akses portal</p>
            </div>

            <form action="<?= base_url('auth/register-user'); ?>" method="post">
                <?= csrf_field(); ?>
                
                <div class="mb-4">
                    <label for="username" class="form-label fw-semibold">Buat Username Unik</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Contoh: andi_mahasiswa" required autocomplete="off">
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="py-2 btn btn-primary fw-bold shadow-sm">
                        <i class="fas fa-user-check me-2"></i> Simpan & Daftar
                    </button>
                </div>

                <div class="text-center">
                    <p class="text-muted small mb-0">Sudah punya username? <a href="<?= base_url('login'); ?>" class="text-decoration-none fw-bold">Login di sini</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>