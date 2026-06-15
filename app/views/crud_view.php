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

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 p-4">
                    <h5 class="fw-bold mb-3"><?php echo (isset($editItem) && $editItem) ? 'Edit Lapak Lama' : 'Tambah Lapak Baru'; ?></h5>
                    
                    <form action="/umkm/crud" method="POST" enctype="multipart/form-data">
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
                            <div class="input-group">
                                <input type="text" id="alamat_input" name="lokasi" class="form-control" placeholder="Ketik alamat..." required value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['lokasi']) : ''; ?>">
                                <button type="button" class="btn btn-primary" onclick="cariKoordinat()"><i class="bi bi-search"></i> Cari</button>
                            </div>
                            <input type="hidden" id="lat" name="lat" value="<?php echo (isset($editItem) && $editItem) ? $editItem['lat'] : ''; ?>">
                            <input type="hidden" id="lng" name="lng" value="<?php echo (isset($editItem) && $editItem) ? $editItem['lng'] : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">No. WhatsApp</label>
                            <input type="number" name="wa" class="form-control" required value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['wa']) : ''; ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small">Upload Gambar Sampul (Maks 100 KB)</label>
                            <input type="hidden" name="gambar_lama" value="<?php echo (isset($editItem) && $editItem) ? htmlspecialchars($editItem['gambar']) : ''; ?>">
                            
                            <input type="file" name="gambar" id="inputGambar" class="form-control form-control-sm" accept="image/png, image/jpeg, image/jpg" <?php echo (isset($editItem) && $editItem) ? '' : 'required'; ?>>
                            
                            <?php if(isset($editItem) && $editItem && !empty($editItem['gambar'])): ?>
                                <small class="text-success d-block mt-1"><i class="bi bi-check-circle"></i> Gambar sudah ada. Abaikan jika tidak ingin diubah.</small>
                            <?php endif; ?>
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
                    <table class="table table-striped align-middle text-center">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Toko</th>
                                <th>Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(isset($semua_umkm) && !empty($semua_umkm)): ?>
                                <?php foreach ($semua_umkm as $row): ?>
                                <tr>
                                    <td>
                                        <?php if(!empty($row['gambar'])): ?>
                                            <img src="<?php echo htmlspecialchars($row['gambar']); ?>" alt="Foto" width="50" height="50" class="rounded object-fit-cover">
                                        <?php else: ?>
                                            <div class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;"><i class="bi bi-image"></i></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-start">
                                        <?php echo htmlspecialchars($row['nama']); ?> 
                                        <?php echo (isset($row['viral']) && $row['viral']) ? '🔥' : ''; ?>
                                    </td>
                                    <td class="text-capitalize"><?php echo htmlspecialchars($row['kategori']); ?></td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/umkm/crud?edit=<?php echo $row['id']; ?>" class="btn btn-warning fw-bold">Edit</a>
                                            <a href="/umkm/crud?delete=<?php echo $row['id']; ?>" onclick="return confirm('Yakin hapus lapak ini?')" class="btn btn-danger fw-bold">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data lapak UMKM.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Box Pengunjung Lapak Viral
        document.getElementById('vrl').addEventListener('change', function() {
            document.getElementById('pengunjung-box').classList.toggle('d-none', !this.checked);
        });

        // VALIDASI FILE GAMBAR MAX 100 KB SISI KLIEN
        document.getElementById('inputGambar').addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const fileSize = this.files[0].size; // dalam Bytes
                if (fileSize > 102400) { // 100 KB = 102400 Bytes
                    alert("⚠️ Ukuran gambar terlalu besar! Maksimal 100 KB.\nUkuran file Anda: " + (fileSize/1024).toFixed(2) + " KB.\nSilakan kompres gambar terlebih dahulu.");
                    this.value = ''; // Reset input agar tidak bisa dikirim
                }
            }
        });

        // Fungsi Nominatim
        // Fungsi Nominatim dengan Fitur Auto-Format Display
async function cariKoordinat() {
    const alamatInput = document.getElementById('alamat_input');
    const alamat = alamatInput.value;
    
    if (!alamat) return alert("Harap isi alamat terlebih dahulu!");

    // Tembak API Nominatim (Gunakan Accept-Language id agar hasilnya bahasa Indonesia)
    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(alamat)}&limit=1`;
    
    try {
        const response = await fetch(url, {
            headers: { 'Accept-Language': 'id' } // Memaksa bahasa Indonesia
        });
        const data = await response.json();

        if (data && data.length > 0) {
            const hasil = data[0];
            
            // 1. Simpan Koordinat ke Hidden Input
            document.getElementById('lat').value = hasil.lat;
            document.getElementById('lng').value = hasil.lon;
            
            // 2. AUTO-FORMAT: Timpa ketikan admin dengan alamat resmi (display_name) dari OSM
            alamatInput.value = hasil.display_name;

            alert("🎯 Berhasil! Koordinat terkunci dan alamat telah distandarisasi secara otomatis.");
        } else {
            alert("Alamat kurang spesifik. Coba tambahkan nama kecamatan atau kota!");
        }
    } catch (error) {
        alert("Gagal terhubung dengan server OpenStreetMap.");
    }
}
    </script>
</body>
</html>