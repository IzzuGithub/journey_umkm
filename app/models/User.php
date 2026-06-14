<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
    // PASTIKAN MENGGUNAKAN SELECT * AGAR KOLOM 'ROLE' IKUT TERAMBIL
    $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

    public function create($data) {
        $sql = "INSERT INTO users (google_id, nim, name, email, prodi, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        
        // Pengecekan aman untuk hashing password
        $hashedPassword = !empty($data['password']) ? password_hash($data['password'], PASSWORD_DEFAULT) : '';

        return $stmt->execute([
            !empty($data['google_id']) ? $data['google_id'] : null,
            $data['nim'],
            $data['name'],
            $data['email'],
            $data['prodi'],
            $hashedPassword
        ]);
    }

    public function updateGoogleId($id, $googleId) {
        $stmt = $this->pdo->prepare("UPDATE users SET google_id = ? WHERE id = ?");
        return $stmt->execute([$googleId, $id]);
    }
}
?>