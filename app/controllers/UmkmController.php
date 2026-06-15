<?php
// Menghubungkan ke lokasi model
require_once __DIR__ . '/../models/umkm.php'; 

class UmkmController {
    private $model;

    public function __construct() {
        $this->model = new UmkmModel();
    }

    // Koneksi database internal khusus untuk tabel ulasan (Dari Danar)
    private function getDbConnection() {
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db   = 'mahasiswa'; 
        
        $conn = new mysqli($host, $user, $pass, $db);
        if ($conn->connect_error) {
            return false;
        }
        return $conn;
    }

    public function index() {
        $umkm_viral = $this->getViralProducts();
        $conn_beranda = $this->getDbConnection();
        $produk_berating = [];

        if ($conn_beranda) {
            $semua_mitra = $this->model->getAll();
            if (is_array($semua_mitra)) {
                foreach ($semua_mitra as $m) {
                    $m_id = intval($m['id']);
                    $rating_awal = 5.0; 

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
                usort($produk_berating, function($a, $b) { return $b['rata_rating'] <=> $a['rata_rating']; });
                $produk_berating = array_slice($produk_berating, 0, 3);
            }
            $conn_beranda->close();
        }

        $GLOBALS['umkm_rating_tertinggi'] = $produk_berating;
        $GLOBALS['umkm_viral'] = $umkm_viral;
        require_once __DIR__ . '/../views/beranda.php';
    }

    public function simpanRating() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $umkm_id = isset($_POST['umkm_id']) ? intval($_POST['umkm_id']) : 0;
            $skor_rating = isset($_POST['skor_rating']) ? intval($_POST['skor_rating']) : 5;
            $komentar = isset($_POST['komentar']) ? trim($_POST['komentar']) : '';
            $nama_user = isset($_SESSION['name']) ? $_SESSION['name'] : 'User';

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

            $sql = "INSERT INTO ulasan (umkm_id, nama_user, skor_rating, komentar) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isis", $umkm_id, $nama_user, $skor_rating, $komentar);
            
            header('Content-Type: application/json');
            if ($stmt->execute()) echo json_encode(['status' => 'success', 'message' => 'Ulasan berhasil disimpan!']);
            else echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ulasan ke database.']);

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
                    $item['rating_rata_rata'] = 5.0;
                    $viral_products[] = $item;
                }
            }
        }
        return $viral_products;
    }

    public function getProductsByCategory($kategori) {
        $kategori_valid = ['kuliner', 'fashion', 'kerajinan', 'jasa'];
        if (!in_array(strtolower($kategori), $kategori_valid)) return false;
        
        $semua_data = $this->model->getAll();
        $filtered_products = [];
        if (is_array($semua_data)) {
            foreach ($semua_data as $item) {
                if (strtolower($item['kategori']) === strtolower($kategori)) {
                    $item['rating_rata_rata'] = 5.0; 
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
                    $item['rating_rata_rata'] = 5.0;
                    $results[] = $item;
                }
            }
        }
        return $results;
    }

    public function listAll() { return $this->model->getAll(); }

    public function show($id) {
        $item = $this->model->getById($id);
        if ($item && !isset($item['rating_rata_rata'])) $item['rating_rata_rata'] = 5.0;

        $ulasan_list = [];
        $conn = $this->getDbConnection();
        if ($conn) {
            $sql = "SELECT * FROM ulasan WHERE umkm_id = ? ORDER BY id DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) $ulasan_list[] = $row;
            $stmt->close();
            $conn->close();
        }
        $GLOBALS['ulasan_list'] = $ulasan_list;
        return $item;
    }

    public function store($postData) {
        $gambar_path = 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500'; // Default jika tidak ada gambar

        // LOGIKA MENYIMPAN FILE GAMBAR (UPLOAD)
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/uploads/'; // Folder target
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true); // Buat folder jika belum ada
            }

            // Memastikan nama file aman dan unik
            $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.-]/", "_", basename($_FILES['gambar']['name']));
            $targetFile = $uploadDir . $fileName;

            // Pindahkan dari tempat sementara ke folder assets
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambar_path = '/umkm/assets/uploads/' . $fileName;
            }
        }

        $data = [
            'nama' => $postData['nama'] ?? '',
            'kategori' => $postData['kategori'] ?? '',
            'lokasi' => $postData['lokasi'] ?? '',
            'lat' => $postData['lat'] ?? null,
            'lng' => $postData['lng'] ?? null,
            'pengunjung' => !empty($postData['pengunjung']) ? $postData['pengunjung'] : '-',
            'viral' => isset($postData['viral']) ? true : false,
            'gambar' => $gambar_path, // Menyimpan alamat file yang baru diupload
            'wa' => $postData['wa'] ?? '',
            'deskripsi' => $postData['deskripsi'] ?? '',
            'rating_rata_rata' => 5.0
        ];
        return $this->model->add($data);
    }

    public function edit($id, $postData) {
        // Ambil data gambar lama sebagai default
        $gambar_path = !empty($postData['gambar_lama']) ? $postData['gambar_lama'] : 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500';

        // LOGIKA MENYIMPAN GAMBAR JIKA ADMIN MENGUPLOAD FILE BARU
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9.-]/", "_", basename($_FILES['gambar']['name']));
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
                $gambar_path = '/umkm/assets/uploads/' . $fileName;
            }
        }

        $data = [
            'nama' => $postData['nama'] ?? '',
            'kategori' => $postData['kategori'] ?? '',
            'lokasi' => $postData['lokasi'] ?? '',
            'lat' => $postData['lat'] ?? null,
            'lng' => $postData['lng'] ?? null,
            'pengunjung' => !empty($postData['pengunjung']) ? $postData['pengunjung'] : '-',
            'viral' => isset($postData['viral']) ? true : false,
            'gambar' => $gambar_path, // Simpan gambar baru, atau pertahankan yang lama
            'wa' => $postData['wa'] ?? '',
            'deskripsi' => $postData['deskripsi'] ?? ''
        ];
        return $this->model->update($id, $data);
    }

    public function destroy($id) { return $this->model->delete($id); }
}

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