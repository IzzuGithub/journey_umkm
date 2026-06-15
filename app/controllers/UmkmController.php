<?php
// Menghubungkan ke lokasi model baru di dalam folder apps
require_once __DIR__ . '/../models/umkm.php'; 

class UmkmController {
    private $model;

    public function __construct() {
        $this->model = new UmkmModel();
    }

    // Koneksi database internal khusus untuk tabel ulasan
    private function getDbConnection() {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db   = 'mahasiswa'; // Sesuaikan dengan nama database Anda di phpMyAdmin
        
        $conn = new mysqli($host, $user, $pass, $db);
        if ($conn->connect_error) {
            return false;
        }
        return $conn;
    }

    // =========================================================================
    // MANAGEMENT HALAMAN UTAMA (BERANDA) - MENGELOLA RATING TERTINGGI SECARA AMAN
    // =========================================================================
    public function index() {
        // 1. Ambil data produk viral
        $umkm_viral = $this->getViralProducts();

        // 2. Ambil data ulasan untuk menyusun peringkat rating tertinggi
        $conn_beranda = $this->getDbConnection();
        $produk_berating = [];

        if ($conn_beranda) {
            $semua_mitra = $this->model->getAll();
            if (is_array($semua_mitra)) {
                foreach ($semua_mitra as $m) {
                    $m_id = intval($m['id']);
                    $rating_awal = 5.0; // Fallback nilai jika stand belum memiliki ulasan

                    $q_avg = "SELECT AVG(skor_rating) AS rata_rata FROM ulasan WHERE umkm_id = $m_id";
                    $res_avg = $conn_beranda->query($q_avg);
                    if ($res_avg) {
                        $row_avg = $res_avg->fetch_assoc();
                        if (!is_null($row_avg['rata_rata'])) {
                            $rating_awal = floatval($row_avg['rata_rata']);
                        }
                    }
                    $m['rata_rating'] = $rating_awal;
                    $produk_berating[] = $m;
                }

                // Sorting array dari rating tertinggi ke terendah
                usort($produk_berating, function($a, $b) {
                    return $b['rata_rating'] <=> $a['rata_rating'];
                });

                // Batasi hanya mengambil 3 besar untuk efisiensi ruang beranda
                $produk_berating = array_slice($produk_berating, 0, 3);
            }
            $conn_beranda->close();
        }

        // Daftarkan ke dalam variabel global agar bisa langsung di-render oleh view beranda.php
        $GLOBALS['umkm_rating_tertinggi'] = $produk_berating;
        $GLOBALS['umkm_viral'] = $umkm_viral;

        // Panggil file visual beranda
        require_once __DIR__ . '/../views/beranda.php';
    }

    // ==========================================
    // SEKARANG TERSAMBUNG KE TABEL ULASAN (DB)
    // ==========================================
    public function simpanRating() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $umkm_id = isset($_POST['umkm_id']) ? intval($_POST['umkm_id']) : 0;
            $skor_rating = isset($_POST['skor_rating']) ? intval($_POST['skor_rating']) : 5;
            $komentar = isset($_POST['komentar']) ? trim($_POST['komentar']) : '';
            $nama_user = isset($_SESSION['name']) ? $_SESSION['name'] : 'Danar Priyombodo';

            if ($umkm_id <= 0 || $skor_rating < 1 || $skor_rating > 5) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Data input tidak valid.']);
                exit();
            }

            $conn = $this->getDbConnection();
            if (!$conn) {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal.']);
                exit();
            }

            // Query INSERT langsung ke tabel ulasan Anda
            $sql = "INSERT INTO ulasan (umkm_id, nama_user, skor_rating, komentar) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isis", $umkm_id, $nama_user, $skor_rating, $komentar);
            
            header('Content-Type: application/json');
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Ulasan berhasil disimpan!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ulasan ke database.']);
            }

            $stmt->close();
            $conn->close();
            exit();
        }
    }

    public function getViralProducts() {
        $semua_data = $this->model->getAll();
        $viral_products = [];
        if (is_array($semua_data)) {
            foreach ($semua_data as $item) {
                if (isset($item['viral']) && $item['viral'] == true) {
                    if (!isset($item['rating_rata_rata'])) {
                        $item['rating_rata_rata'] = 5.0;
                    }
                    $viral_products[] = $item;
                }
            }
        }
        return $viral_products;
    }

    public function getProductsByCategory($kategori) {
        $kategori_valid = ['kuliner', 'fashion', 'kerajinan', 'jasa'];
        if (!in_array(strtolower($kategori), $kategori_valid)) {
            return false;
        }
        
        $semua_data = $this->model->getAll();
        $filtered_products = [];
        if (is_array($semua_data)) {
            foreach ($semua_data as $item) {
                if (strtolower($item['kategori']) === strtolower($kategori)) {
                    if (!isset($item['rating_rata_rata'])) {
                        $item['rating_rata_rata'] = 5.0; 
                    }
                    $filtered_products[] = $item;
                }
            }
        }
        return $filtered_products;
    }

    public function searchProducts($keyword) {
        $semua_data = $this->model->getAll();
        if (empty($keyword)) return [];

        $results = [];
        if (is_array($semua_data)) {
            foreach ($semua_data as $item) {
                if (stripos($item['nama'], $keyword) !== false) {
                    if (!isset($item['rating_rata_rata'])) {
                        $item['rating_rata_rata'] = 5.0;
                    }
                    $results[] = $item;
                }
            }
        }
        return $results;
    }

    public function listAll() {
        return $this->model->getAll();
    }

    // MODIFIKASI: Mengambil data UMKM sekaligus me-load ulasan dari database ulasan
    public function show($id) {
        $item = $this->model->getById($id);
        if ($item && !isset($item['rating_rata_rata'])) {
            $item['rating_rata_rata'] = 5.0;
        }

        // Ambil ulasan dari database secara realtime untuk dilempar ke detail_view
        $ulasan_list = [];
        $conn = $this->getDbConnection();
        if ($conn) {
            $sql = "SELECT * FROM ulasan WHERE umkm_id = ? ORDER BY id DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $ulasan_list[] = $row;
            }
            $stmt->close();
            $conn->close();
        }

        // Daftarkan variabel agar bisa dibaca langsung oleh detail_view.php
        $GLOBALS['ulasan_list'] = $ulasan_list;

        return $item;
    }

    public function store($postData) {
        $data = [
            'nama' => $postData['nama'],
            'kategori' => $postData['kategori'],
            'lokasi' => $postData['lokasi'],
            'pengunjung' => $postData['pengunjung'] ?: '-',
            'viral' => isset($postData['viral']) ? true : false,
            'gambar' => $postData['gambar'] ?: 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500',
            'wa' => $postData['wa'],
            'deskripsi' => $postData['deskripsi'],
            'rating_rata_rata' => 5.0
        ];
        return $this->model->add($data);
    }

    public function edit($id, $postData) {
        $data = [
            'nama' => $postData['nama'],
            'kategori' => $postData['kategori'],
            'lokasi' => $postData['lokasi'],
            'pengunjung' => $postData['pengunjung'] ?: '-',
            'viral' => isset($postData['viral']) ? true : false,
            'gambar' => $postData['gambar'] ?: 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500',
            'wa' => $postData['wa'],
            'deskripsi' => $postData['deskripsi']
        ];
        return $this->model->update($id, $data);
    }

    public function destroy($id) {
        return $this->model->delete($id);
    }
}

// Router AJAX Endpoint & Aksi Simpan Rating
if (isset($_GET['action'])) {
    $controller = new UmkmController();
    if ($_GET['action'] === 'search') {
        $keyword = isset($_GET['q']) ? $_GET['q'] : '';
        $hasil = $controller->searchProducts($keyword);
        header('Content-Type: application/json');
        echo json_encode($hasil);
        exit();
    }
    if ($_GET['action'] === 'simpan_rating') {
        $controller->simpanRating();
        exit();
    }
}
?>