<?php
require_once __DIR__ . '/Controller.php';

class CrudController extends Controller
{
    public function index()
    {
        if ($_SESSION['role'] !== 'admin') {
            header("Location: /umkm/beranda");
            exit();
        }

        $editItem = null;
        if (isset($_GET['edit'])) {
            $stmt = $this->pdo->prepare("SELECT * FROM umkm WHERE id = ?");
            $stmt->execute([$_GET['edit']]);
            $editItem = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        $stmtAll = $this->pdo->query("SELECT * FROM umkm ORDER BY id DESC");
        $semua_umkm = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/crud.php';
    }

    public function store()
    {
        if ($_SESSION['role'] !== 'admin') exit('Akses Ditolak');

        $id          = isset($_POST['id']) ? $_POST['id'] : '';
        $nama        = isset($_POST['nama']) ? trim($_POST['nama']) : '';
        $kategori    = isset($_POST['kategori']) ? $_POST['kategori'] : '';
        $lokasi      = isset($_POST['lokasi']) ? trim($_POST['lokasi']) : ''; 
        $wa          = isset($_POST['wa']) ? trim($_POST['wa']) : '';
        $viral       = isset($_POST['viral']) ? 1 : 0; 
        $pengunjung  = isset($_POST['pengunjung']) ? trim($_POST['pengunjung']) : '';
        $deskripsi   = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
        $lat         = (isset($_POST['lat']) && $_POST['lat'] !== '') ? $_POST['lat'] : null;
        $lng         = (isset($_POST['lng']) && $_POST['lng'] !== '') ? $_POST['lng'] : null;

        // Ambil path gambar lama sebagai default (jika ini proses Edit dan Admin tidak upload gambar baru)
        $gambar = isset($_POST['gambar_lama']) ? $_POST['gambar_lama'] : '';

        // --- LOGIKA UPLOAD GAMBAR BARU ---
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file_tmp  = $_FILES['gambar']['tmp_name'];
            $file_name = $_FILES['gambar']['name'];
            $file_size = $_FILES['gambar']['size'];
            $file_type = mime_content_type($file_tmp); // Cek tipe file asli

            // 1. Validasi Ukuran (Maksimal 100 KB = 102400 Bytes)
            if ($file_size > 102400) {
                echo "<script>alert('Gagal: Ukuran gambar maksimal 100 KB!'); window.history.back();</script>";
                return;
            }

            // 2. Validasi Format (Hanya Gambar)
            $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($file_type, $allowed_types)) {
                echo "<script>alert('Gagal: Format file harus berupa JPG atau PNG!'); window.history.back();</script>";
                return;
            }

            // 3. Buat direktori jika belum ada
            $target_dir = __DIR__ . '/../../assets/uploads/';
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

            // 4. Buat nama unik dan pindahkan file
            $new_file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($file_name));
            $target_file = $target_dir . $new_file_name;

            if (move_uploaded_file($file_tmp, $target_file)) {
                // Jika sukses, ubah variabel $gambar menjadi path URL folder
                $gambar = '/umkm/assets/uploads/' . $new_file_name;
            } else {
                echo "<script>alert('Gagal memindahkan file gambar ke server.'); window.history.back();</script>";
                return;
            }
        }

        // Validasi field utama
        if (empty($nama) || empty($lokasi) || empty($lat) || empty($lng)) {
            echo "<script>alert('Error: Nama, Alamat, dan Koordinat Map wajib diisi!'); window.history.back();</script>";
            return;
        }

        // Simpan ke Database
        try {
            if (empty($id)) {
                $sql = "INSERT INTO umkm (nama, kategori, lokasi, wa, gambar, viral, pengunjung, deskripsi, lat, lng) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$nama, $kategori, $lokasi, $wa, $gambar, $viral, $pengunjung, $deskripsi, $lat, $lng]);
                $pesan = "Data UMKM baru berhasil ditambahkan!";
            } else {
                $sql = "UPDATE umkm SET nama = ?, kategori = ?, lokasi = ?, wa = ?, gambar = ?, viral = ?, pengunjung = ?, deskripsi = ?, lat = ?, lng =? WHERE id = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([$nama, $kategori, $lokasi, $wa, $gambar, $viral, $pengunjung, $deskripsi, $lat, $lng, $id]);
                $pesan = "Data UMKM berhasil diperbarui!";
            }
            echo "<script>alert('$pesan'); window.location.href='/umkm/crud';</script>";
        } catch (PDOException $e) {
            echo "<script>alert('Gagal menyimpan: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        }
    }
}