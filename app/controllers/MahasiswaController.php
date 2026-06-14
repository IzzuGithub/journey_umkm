<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/Mahasiswa.php';
require_once __DIR__ . '/../models/Prodi.php';

class MahasiswaController extends Controller {
    private $model;
    private $prodiModel; 

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Mahasiswa($pdo);
        $this->prodiModel = new Prodi($pdo); 
    }

    // Menampilkan semua mahasiswa
    public function index() {
        $data = $this->model->getAll();
        include __DIR__ . '/../views/mahasiswa.php';
    }

    // Menampilkan detail mahasiswa berdasarkan NIM
    public function detail($nim) {
        $mahasiswa = $this->model->getByNim($nim);

        if (!$mahasiswa) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }

        include __DIR__ . '/../views/mahasiswa-detail.php';
    }

    
    public function create() {
        
        $prodiList = $this->prodiModel->getAll();
        include __DIR__ . '/../views/tambah-mahasiswa.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $nim = $_POST['nim'] ?? null;
            $nama = $_POST['nama'] ?? null;
            $email = $_POST['email'] ?? null;
            $hp = $_POST['hp'] ?? null;
            $alamat = $_POST['alamat'] ?? null;
            $id_prodi = $_POST['id_prodi'] ?? null; 

            if (empty($nim) || empty($nama)) {
                header('Location: /mahasiswa/mahasiswa/tambah');
                exit;
            }

            
            $success = $this->model->save($nim, $nama, $email, $hp, $alamat, $id_prodi);

            header('Location: /mahasiswa/mahasiswa');
            exit;

        } else {
            header('Location: /mahasiswa/mahasiswa');
            exit;
        }
    }

    
    public function delete($nim) {
        if (empty($nim)) {
            header('Location: /mahasiswa/mahasiswa');
            exit;
        }
        $this->model->deleteByNim($nim);
        header('Location: /mahasiswa/mahasiswa');
        exit;
    }

    public function edit($nim) {
        $mahasiswa = $this->model->getByNim($nim);

        if (!$mahasiswa) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }

        
        $prodiList = $this->prodiModel->getAll();
        include __DIR__ . '/../views/mahasiswa-edit.php';
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $nim = $_POST['nim'] ?? null; 
            $nama = $_POST['nama'] ?? null;
            $email = $_POST['email'] ?? null;
            $hp = $_POST['hp'] ?? null;
            $alamat = $_POST['alamat'] ?? null;
            $id_prodi = $_POST['id_prodi'] ?? null; 

            if (empty($nim) || empty($nama)) {
                header('Location: /mahasiswa/mahasiswa');
                exit;
            }

            
            $success = $this->model->update($nim, $nama, $email, $hp, $alamat, $id_prodi);

            header('Location: /mahasiswa/mahasiswa');
            exit;

        } else {
            header('Location: /mahasiswa/mahasiswa');
            exit;
        }
    }
}