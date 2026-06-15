<form action="/umkm/crud" method="POST">
    <input type="text" name="nama" class="form-control" placeholder="Nama UMKM" required>

    <div class="mb-3">
        <label>Alamat Lengkap</label>
        <div class="input-group">
            <input type="text" id="alamat_input" name="lokasi" class="form-control" placeholder="Tulis alamat, misal: Jl. Sekaran, Gunungpati">
            <button type="button" class="btn btn-primary" onclick="cariKoordinat()">Cari</button>
        </div>
        <input type="hidden" id="lat" name="lat">
        <input type="hidden" id="lng" name="lng">
    </div>
    
    <button type="submit" name="save" class="btn btn-success">Simpan Data</button>
</form>

<script>

async function cariKoordinat() {
    const alamat = document.getElementById('alamat_input').value;
    if (!alamat) return alert("Isi alamat dulu!");

    // Menambah user-agent agar sesuai aturan Nominatim
    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(alamat)}&limit=1`;
    
    try {
        const response = await fetch(url, {
            headers: { 'Accept-Language': 'id' } // Memaksa hasil dalam bahasa Indonesia
        });
        const data = await response.json();

        if (data.length > 0) {
            // Mengambil hasil pertama yang paling akurat
            const result = data[0];
            document.getElementById('lat').value = result.lat;
            document.getElementById('lng').value = result.lon;
            
            // Memberi feedback ke admin
            alert("Lokasi ketemu! Koordinat: " + result.lat + ", " + result.lon);
        } else {
            alert("Lokasi tidak ditemukan. Coba tambahkan nama kota.");
        }
    } catch (error) {
        alert("Gagal koneksi ke server peta.");
    }
}
</script>