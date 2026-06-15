<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Cari user berdasarkan Email (Untuk Login Manual / Verifikasi Google Email)
     */
    public function findByEmail($email) {
        // PASTIKAN MENGGUNAKAN SELECT * AGAR KOLOM 'ROLE' IKUT TERAMBIL
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * TAMBAHAN JALUR GOOGLE: Cari user berdasarkan Google ID
     * Bermanfaat agar proses login Google berjalan mulus tanpa error method kosong
     */
    public function findByGoogleId($googleId) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE google_id = ?");
        $stmt->execute([$googleId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Membuat User Baru (Sign Up / Registrasi)
     */
    public function create($data) {
        // Perbaikan: Tambahkan kolom 'role' ke dalam SQL agar tidak memicu error Constraint MySQL
        $sql = "INSERT INTO users (google_id, nim, name, email, prodi, password, role) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        
        // Pengecekan aman untuk hashing password
        $hashedPassword = !empty($data['password']) ? password_hash($data['password'], PASSWORD_DEFAULT) : '';

        // Tentukan role otomatis menjadi 'user' jika tidak didefinisikan dari form
        $role = !empty($data['role']) ? $data['role'] : 'user';

        return $stmt->execute([
            !empty($data['google_id']) ? $data['google_id'] : null,
            $data['nim'],
            $data['name'],
            $data['email'],
            $data['prodi'],
            $hashedPassword,
            $role // Masukkan variabel role ke query
        ]);
    }

    /**
     * Hubungkan akun lokal yang sudah ada dengan Google ID
     */
    public function updateGoogleId($id, $googleId) {
        $stmt = $this->pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?");
        return $stmt->execute([$googleId, $id]);
    }
}
?>