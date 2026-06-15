<?php
// Menghubungkan ke lokasi model baru di dalam folder apps
require_once __DIR__ . '/../models/umkm.php'; 

class UmkmController {
    private $model;

    public function __construct() {
        $this->model = new UmkmModel();
    }

    public function getViralProducts() {
        $semua_data = $this->model->getAll();
        $viral_products = [];
        foreach ($semua_data as $item) {
            if (isset($item['viral']) && $item['viral'] == true) {
                $viral_products[] = $item;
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
        foreach ($semua_data as $item) {
            if (strtolower($item['kategori']) === strtolower($kategori)) {
                $filtered_products[] = $item;
            }
        }
        return $filtered_products;
    }

    public function searchProducts($keyword) {
        $semua_data = $this->model->getAll();
        if (empty($keyword)) return [];

        $results = [];
        foreach ($semua_data as $item) {
            if (stripos($item['nama'], $keyword) !== false) {
                $results[] = $item;
            }
        }
        return $results;
    }

    public function listAll() {
        return $this->model->getAll();
    }

    public function show($id) {
        return $this->model->getById($id);
    }

    public function store($postData) {
        $data = [
            'nama' => $postData['nama'] ?? '',
            'kategori' => $postData['kategori'] ?? '',
            'lokasi' => $postData['lokasi'] ?? '',
            // Cek apakah pengunjung ada dan tidak kosong, jika tidak beri '-'
            'pengunjung' => !empty($postData['pengunjung']) ? $postData['pengunjung'] : '-',
            'viral' => isset($postData['viral']) ? true : false,
            // Cek aman untuk gambar
            'gambar' => !empty($postData['gambar']) ? $postData['gambar'] : 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500',
            'wa' => $postData['wa'] ?? '',
            'deskripsi' => $postData['deskripsi'] ?? ''
        ];
        return $this->model->add($data);
    }

    public function edit($id, $postData) {
        $data = [
            'nama' => $postData['nama'] ?? '',
            'kategori' => $postData['kategori'] ?? '',
            'lokasi' => $postData['lokasi'] ?? '',
            // Cek apakah pengunjung ada dan tidak kosong, jika tidak beri '-'
            'pengunjung' => !empty($postData['pengunjung']) ? $postData['pengunjung'] : '-',
            'viral' => isset($postData['viral']) ? true : false,
            // Cek aman untuk gambar
            'gambar' => !empty($postData['gambar']) ? $postData['gambar'] : 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=500',
            'wa' => $postData['wa'] ?? '',
            'deskripsi' => $postData['deskripsi'] ?? ''
        ];
        return $this->model->update($id, $data);
    }

    public function destroy($id) {
        return $this->model->delete($id);
    }
}

// Router AJAX Endpoint
if (isset($_GET['action']) && $_GET['action'] === 'search') {
    $controller = new UmkmController();
    $keyword = isset($_GET['q']) ? $_GET['q'] : '';
    $hasil = $controller->searchProducts($keyword);
    header('Content-Type: application/json');
    echo json_encode($hasil);
    exit();
}
?>