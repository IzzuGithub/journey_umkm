<?php
class Prodi {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT * FROM tb_prodi ORDER BY nama_prodi ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id_prodi) {
        $sql = "SELECT * FROM tb_prodi WHERE id_prodi = :id_prodi";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id_prodi' => $id_prodi]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function save($nama_prodi) {
        $sql = "INSERT INTO tb_prodi (nama_prodi) VALUES (:nama_prodi)";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            return $stmt->execute([':nama_prodi' => $nama_prodi]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function update($id_prodi, $nama_prodi) {
        $sql = "UPDATE tb_prodi SET nama_prodi = :nama_prodi WHERE id_prodi = :id_prodi";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            return $stmt->execute([
                ':id_prodi' => $id_prodi,
                ':nama_prodi' => $nama_prodi
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function deleteById($id_prodi) {
        $sql = "DELETE FROM tb_prodi WHERE id_prodi = :id_prodi";
        $stmt = $this->pdo->prepare($sql);
        
        try {
            return $stmt->execute([':id_prodi' => $id_prodi]);
        } catch (PDOException $e) {
            return false;
        }
    }
}