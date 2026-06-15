<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Program Studi - Sistem Akademik</title>
    <link href="/mahasiswa/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/mahasiswa/assets/css/custom.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-modern">
        <div class="container">
            <a class="navbar-brand" href="/mahasiswa/">
                <div class="logo-container">
                    <img src="/mahasiswa/assets/images/logo-unnes.png" alt="Logo UNNES" class="logo-unnes">
                    <div class="logo-text">Sistem <span>Akademik</span></div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/mahasiswa/">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/mahasiswa/mahasiswa">Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/mahasiswa/prodi">Program Studi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h2 class="mb-1">Daftar Program Studi</h2>
                    <p class="text-muted mb-0">Kelola seluruh data program studi</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="/mahasiswa/prodi/tambah" class="btn btn-success-modern btn-modern">
                        <span class="fw-semibold">Tambah Prodi</span>
                    </a>
                </div>
            </div>
        </div>

        <?php if (!empty($data)): ?>
        <!-- Table Container -->
        <div class="row">
            <div class="col-lg-8 col-xl-6">
                <div class="card-modern">
                    <div class="table-responsive">
                        <table class="table table-modern mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th style="width: 70px; background-color: #4F46E5; color: white;">No</th>
                                    <th class="text-start" style="background-color: #4F46E5; color: white;">Nama Program Studi</th>
                                    <th style="width: 180px; background-color: #4F46E5; color: white;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data as $i => $prodi): ?>
                                <tr>
                                    <td class="text-center fw-semibold"><?= $i + 1; ?></td>
                                    <td class="fw-medium"><?= htmlspecialchars($prodi['nama_prodi']); ?></td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="/mahasiswa/prodi/edit/<?= urlencode($prodi['id_prodi']); ?>" 
                                               class="btn btn-warning-modern btn-modern btn-sm">
                                                Edit
                                            </a>
                                            <a href="/mahasiswa/prodi/hapus/<?= urlencode($prodi['id_prodi']); ?>" 
                                               class="btn btn-danger-modern btn-modern btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Info Card -->
            <div class="col-lg-4 col-xl-6 mt-4 mt-lg-0">
                <div class="card-modern">
                    <div class="card-body-modern">
                        <h5 class="fw-bold mb-3">Informasi</h5>
                        <p class="text-muted mb-3">Program Studi digunakan untuk mengorganisir data mahasiswa berdasarkan jurusan.</p>
                    </div>
                </div>
            </div>
        </div>
        
        
        <?php else: ?>
        <!-- Empty State -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-modern">
                    <div class="card-body-modern">
                        <div class="empty-state text-center py-5">
                            <h3>Belum Ada Data Program Studi</h3>
                            <p class="mb-4">Tambahkan program studi untuk mengorganisir data mahasiswa</p>
                            <a href="/mahasiswa/prodi/tambah" class="btn btn-success-modern btn-modern">
                                Tambah Program Studi Pertama
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background: var(--white); border-top: 1px solid var(--border-color);">
        <div class="container">
            <p class="text-muted mb-0">&copy; 2025 Sistem Informasi Akademik</p>
        </div>
    </footer>

    <script src="/mahasiswa/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>