<?php
class Mahasiswa {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT m.*, p.nama_prodi 
                FROM tb_mahasiswa m
                LEFT JOIN tb_prodi p ON m.id_prodi = p.id_prodi
                ORDER BY m.id_mahasiswa ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByNim($nim) {
        $sql = "SELECT m.*, p.nama_prodi
                FROM tb_mahasiswa m
                LEFT JOIN tb_prodi p ON m.id_prodi = p.id_prodi
                WHERE m.nim = :nim";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nim' => $nim]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($nim, $nama, $email, $hp, $alamat, $id_prodi) {
        $sql = "INSERT INTO tb_mahasiswa (nim, nama, email, hp, alamat, id_prodi) 
                VALUES (:nim, :nama, :email, :hp, :alamat, :id_prodi)";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            // Eksekusi statement dengan data yang sudah di-binding
            return $stmt->execute([
                ':nim' => $nim,
                ':nama' => $nama,
                ':email' => $email,
                ':hp' => $hp,
                ':alamat' => $alamat, 
                ':id_prodi' => ($id_prodi == '') ? null : $id_prodi // Handle jika prodi tidak dipilih
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteByNim($nim) {
        $sql = "DELETE FROM tb_mahasiswa WHERE nim = :nim";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            // Eksekusi statement dengan NIM
            return $stmt->execute([':nim' => $nim]);
        } catch (PDOException $e) {
            // error_log($e->getMessage()); // (Opsional: log error)
            return false;
        }
    }

    public function update($nim, $nama, $email, $hp, $alamat, $id_prodi) {
        $sql = "UPDATE tb_mahasiswa 
                SET nama = :nama, email = :email, hp = :hp, alamat = :alamat, id_prodi = :id_prodi 
                WHERE nim = :nim";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            // Eksekusi statement dengan data yang sudah di-binding
            return $stmt->execute([
                ':nim' => $nim,
                ':nama' => $nama,
                ':email' => $email,
                ':hp' => $hp,
                ':alamat' => $alamat,
                ':id_prodi' => ($id_prodi == '') ? null : $id_prodi // Handle jika prodi tidak dipilih
            ]);
        } catch (PDOException $e) {
            // error_log($e->getMessage()); // (Opsional: log error)
            return false;
        }
    }
}