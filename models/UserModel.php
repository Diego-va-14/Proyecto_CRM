<?php

require_once 'config/Database.php';

class UserModel {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // ==============================
    // BUSCAR USUARIO POR EMAIL
    // ==============================
    public function findByEmail($email) {

        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==============================
    // BUSCAR USUARIO POR ID
    // ==============================
    public function findById($id) {

        $sql = "SELECT * FROM users WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==============================
    // CREAR EMPLEADO (SOLO ADMIN)
    // ==============================
    public function createEmployee($name, $email, $password) {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $role = "EMPLOYEE";
        $mustChange = 1;

        $sql = "INSERT INTO users (name, email, password, role, must_change_password)
                VALUES (:name, :email, :password, :role, :must_change)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':must_change', $mustChange);

        return $stmt->execute();
    }

    // ==============================
    // ACTUALIZAR CONTRASEÑA
    // ==============================
    public function updatePassword($userId, $newPassword) {

        $sql = "UPDATE users 
                SET password = :password,
                    must_change_password = 0
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':password', $newPassword);
        $stmt->bindParam(':id', $userId);

        return $stmt->execute();
    }

    // ==============================
    // DESACTIVAR USUARIO
    // ==============================
    public function deactivateUser($userId) {

        $sql = "UPDATE users SET is_active = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $userId);

        return $stmt->execute();
    }

    // ==============================
    // OBTENER TODOS LOS EMPLEADOS
    // ==============================
    public function getAllEmployees() {

        $sql = "SELECT * FROM users WHERE role = 'EMPLOYEE'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}