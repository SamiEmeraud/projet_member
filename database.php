<?php
class Database {
    private $host = "localhost";
    private $dbname = "sami";
    private $username = "root";
    private $password = "";
    private $conn;

    // Méthode de connexion
    public function connexion() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->dbname};charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    // Insertion
    public function addMember($data) {
        $sql = "INSERT INTO member (lastname, firstname, email, city) VALUES (:lastname, :firstname, :email, :city)";
        $stmt = $this->connexion()->prepare($sql);
        return $stmt->execute($data);
    }

    // Sélection de tous les membres
    public function selectAllMember() {
        $sql = "SELECT * FROM member";
        $stmt = $this->connexion()->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Sélection d'un membre par ID
    public function selectMemberId($id) {
        $sql = "SELECT * FROM member WHERE id = :id";
        $stmt = $this->connexion()->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mise à jour d'un membre
    public function updateMemberId($id, $data) {
        $sql = "UPDATE member SET lastname = :lastname, firstname = :firstname, email = :email, city = :city WHERE id = :id";
        $stmt = $this->connexion()->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // Suppression d'un membre
    public function deleteMemberId($id) {
        $sql = "DELETE FROM member WHERE id = :id";
        $stmt = $this->connexion()->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}
?>