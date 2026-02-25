<?php
class UserModel {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email) {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (name, email)
            VALUES (?, ?)
        ");
        return $stmt->execute([$name, $email]);
    }

    public function verifyUser($email) {
        $stmt = $this->pdo->prepare("
            UPDATE users SET is_verified = 1 WHERE email = ?
        ");
        return $stmt->execute([$email]);
    }
}
