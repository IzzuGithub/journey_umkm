<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../controllers/Controller.php';
require_once __DIR__ . '/../models/Prodi.php';

class ProdiController extends Controller {
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Prodi($pdo);
    }

    // Menampilkan semua prodi
    public function index() {
        $data = $this->model->getAll();
        include __DIR__ . '/../views/prodi.php';
    }

    // Menampilkan form tambah
    public function create() {
        include __DIR__ . '/../views/tambah-prodi.php';
    }

    // Menyimpan data baru
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_prodi = $_POST['nama_prodi'] ?? null;

            if (empty($nama_prodi)) {
                header('Location: /mahasiswa/prodi/tambah');
                exit;
            }

            $this->model->save($nama_prodi);
            header('Location: /mahasiswa/prodi');
            exit;
        }
        header('Location: /mahasiswa/prodi');
        exit;
    }

    // Menampilkan form edit
    public function edit($id_prodi) {
        $prodi = $this->model->getById($id_prodi);

        if (!$prodi) {
            http_response_code(404);
            include __DIR__ . '/../views/404.php';
            return;
        }

        include __DIR__ . '/../views/prodi-edit.php';
    }

    // Mengupdate data
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_prodi = $_POST['id_prodi'] ?? null;
            $nama_prodi = $_POST['nama_prodi'] ?? null;

            if (empty($id_prodi) || empty($nama_prodi)) {
                header('Location: /mahasiswa/prodi');
                exit;
            }

            $this->model->update($id_prodi, $nama_prodi);
            header('Location: /mahasiswa/prodi');
            exit;
        }
        header('Location: /mahasiswa/prodi');
        exit;
    }

    // Menghapus data
    public function delete($id_prodi) {
        if (empty($id_prodi)) {
            header('Location: /mahasiswa/prodi');
            exit;
        }
        $this->model->deleteById($id_prodi);
        header('Location: /mahasiswa/prodi');
        exit;
    }
}