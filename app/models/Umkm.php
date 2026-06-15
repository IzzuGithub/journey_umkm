<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class UmkmModel {
    public function __construct() {
        if (!isset($_SESSION['database_umkm'])) {
            $_SESSION['database_umkm'] = [
                ['id' => 1, 'nama' => 'Es Coklat Celup "Meler"', 'kategori' => 'kuliner', 'lokasi' => 'Jl. Merdeka No. 12', 'pengunjung' => '450+ Antrean/Hari', 'viral' => true, 'gambar' => 'https://images.unsplash.com/photo-1541658016709-82535e94bc69?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Viral di TikTok! Es coklat kental premium disajikan dengan roti bakar mentega.'],
                ['id' => 2, 'nama' => 'Seblak Prasmanan "Pedas Mampus"', 'kategori' => 'kuliner', 'lokasi' => 'Dekat Alun-Alun Kota', 'pengunjung' => '800+ Porsi/Hari', 'viral' => true, 'gambar' => 'https://images.unsplash.com/photo-1596797038530-2c107229654b?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Sensasi ambil topping sendiri mulai dari Rp1.000 dengan kuah kencur gurih pedas.'],
                ['id' => 3, 'nama' => 'Tote Bag Kanvas Lukis "Kreatif Kita"', 'kategori' => 'fashion', 'lokasi' => 'Gang Melati No. 4', 'pengunjung' => 'Pre-Order Kerap Penuh', 'viral' => true, 'gambar' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Tas kain estetis buatan remaja lokal dengan lukisan tangan custom.'],
                ['id' => 4, 'nama' => 'Warung Makan Ayam Geprek Juara', 'kategori' => 'kuliner', 'lokasi' => 'Samping Kampus Utama', 'pengunjung' => '-', 'viral' => false, 'gambar' => 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Ayam geprek crispy dengan varian sambal bawang, sambal ijo, dan keju mozzarella.'],
                ['id' => 5, 'nama' => 'Hijab Premium Kayla Store', 'kategori' => 'fashion', 'lokasi' => 'Pasar Kulon Blok A', 'pengunjung' => '-', 'viral' => false, 'gambar' => 'https://images.unsplash.com/photo-1609357605129-26f69add5d6e?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Hijab segiempat dan pashmina bahan premium arabian ceruti.'],
                ['id' => 6, 'nama' => 'Rattan Craft Mandiri', 'kategori' => 'kerajinan', 'lokasi' => 'Sentra Kerajinan Bambu', 'pengunjung' => '-', 'viral' => false, 'gambar' => 'https://images.unsplash.com/photo-1532372320978-9b4d7a92b24d?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Kerajinan rotan estetik untuk dekorasi rumah, keranjang, hingga kursi santai.'],
                ['id' => 7, 'nama' => 'Servis AC & Elektronik Berkah', 'kategori' => 'jasa', 'lokasi' => 'Area Cakupan Kecamatan', 'pengunjung' => '-', 'viral' => false, 'gambar' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?q=80&w=500&auto=format&fit=crop', 'wa' => '628123456789', 'deskripsi' => 'Layanan cuci AC, perbaikan kulkas, mesin cuci panggil cepat.']
            ];
        }
    }

    public function getAll() {
        return $_SESSION['database_umkm'];
    }

    public function getById($id) {
        foreach ($_SESSION['database_umkm'] as $item) {
            if ($item['id'] == $id) return $item;
        }
        return null;
    }

    public function add($data) {
        $data['id'] = time(); 
        $_SESSION['database_umkm'][] = $data;
        return true;
    }

    public function update($id, $updatedData) {
        foreach ($_SESSION['database_umkm'] as $index => $item) {
            if ($item['id'] == $id) {
                $updatedData['id'] = $id;
                $_SESSION['database_umkm'][$index] = $updatedData;
                return true;
            }
        }
        return false;
    }

    public function delete($id) {
        foreach ($_SESSION['database_umkm'] as $index => $item) {
            if ($item['id'] == $id) {
                array_splice($_SESSION['database_umkm'], $index, 1);
                return true;
            }
        }
        return false;
    }
}