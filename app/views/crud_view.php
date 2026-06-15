<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Manajemen CRUD UMKM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Panel Kelola Lapak UMKM</h2>
            <a href="/umkm/admin" class="btn btn-secondary btn-sm fw-bold"><i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda Admin</a>
        </div>

        <?php if(isset($msg) && $msg): ?>
            <div class="alert alert-success shadow-sm"><?php echo $msg; ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 p-4">
                    <h5 class="fw-bold mb-3"><?php echo (isset($editItem) && $editItem) ? 'Edit Lapak Lama' : 'Tambah Lapak Baru'; ?></h5>
                    
                    <form action="/umkm/crud" method="POST">
                        <input type="hidden" name="id" value="<?php echo (isset($editItem) && $editItem) ? $editItem['id'] : ''; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small">Nama UMKM</label>
                            <input type="text" name="nama" class="form-control" required value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['nama']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="kuliner" <?php echo (isset($editItem) && $editItem && $editItem['kategori']=='kuliner') ? 'selected' : ''; ?>>Kuliner</option>
                                <option value="fashion" <?php echo (isset($editItem) && $editItem && $editItem['kategori']=='fashion') ? 'selected' : ''; ?>>Fashion</option>
                                <option value="kerajinan" <?php echo (isset($editItem) && $editItem && $editItem['kategori']=='kerajinan') ? 'selected' : ''; ?>>Kerajinan</option>
                                <option value="jasa" <?php echo (isset($editItem) && $editItem && $editItem['kategori']=='jasa') ? 'selected' : ''; ?>>Jasa</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Lokasi Alamat</label>
                            <input type="text" name="lokasi" class="form-control" required value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['lokasi']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">No. WhatsApp</label>
                            <input type="number" name="wa" class="form-control" required value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['wa']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Url Gambar Sampul</label>
                            <input type="url" name="gambar" class="form-control" value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['gambar']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check text-muted">
                                <input class="form-check-input" type="checkbox" name="viral" id="vrl" <?php echo (isset($editItem) && $editItem && isset($editItem['viral']) && $editItem['viral']) ? 'checked' : ''; ?>>
                                <label class="form-check-label small" for="vrl">Tandai sebagai lapak viral</label>
                            </div>
                        </div>
                        
                        <div class="mb-3 <?php echo (isset($editItem) && $editItem && isset($editItem['viral']) && $editItem['viral']) ? '' : 'd-none'; ?>" id="pengunjung-box">
                            <label class="form-label small">Metrik Pengunjung</label>
                            <input type="text" name="pengunjung" class="form-control" value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['pengunjung']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Deskripsi Produk</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required><?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['deskripsi']) : ''; ?></textarea>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" name="save" class="btn btn-primary btn-sm fw-bold">
                                <?php echo (isset($editItem) && $editItem) ? 'Simpan Perubahan' : 'Simpan Data'; ?>
                            </button>
                            <?php if(isset($editItem) && $editItem): ?>
                                <a href="/umkm/crud" class="btn btn-light btn-sm">Batal Edit</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 p-4 table-responsive">
                    <h5 class="fw-bold mb-3">Daftar Seluruh Lapak</h5>
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Nama Toko</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($semua_umkm) && !empty($semua_umkm)): ?>
                                <?php foreach ($semua_umkm as $row): ?>
                                <tr>
                                    <td class="fw-bold">
                                        <?php echo htmlspecialchars($row['nama']); ?> 
                                        <?php echo (isset($row['viral']) && $row['viral']) ? '🔥' : ''; ?>
                                    </td>
                                    <td class="text-capitalize"><?php echo htmlspecialchars($row['kategori']); ?></td>
                                    <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="/umkm/crud?edit=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                                            <a href="/umkm/crud?delete=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus lapak ini?')" class="btn btn-danger">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data lapak UMKM di database.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('vrl').addEventListener('change', function() {
            document.getElementById('pengunjung-box').classList.toggle('d-none', !this.checked);
        });
    </script>
</body>
</html>