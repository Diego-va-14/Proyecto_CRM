<?php

require_once 'config/Database.php';

class AuditModel {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // ==============================
    // REGISTRAR EVENTO EN AUDITORÍA
    // ==============================
    public function log($eventType, $userId = null, $email = null, $details = null) {

        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

        $sql = "INSERT INTO audit_logs 
                (event_type, user_id, email, ip_address, user_agent, details)
                VALUES 
                (:event_type, :user_id, :email, :ip_address, :user_agent, :details)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':event_type', $eventType);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':ip_address', $ipAddress);
        $stmt->bindParam(':user_agent', $userAgent);
        $stmt->bindParam(':details', $details);

        return $stmt->execute();
    }

    // ==============================
    // OBTENER TODOS LOS REGISTROS
    // ==============================
    public function getAllLogs() {

        $sql = "SELECT audit_logs.*, users.name 
                FROM audit_logs
                LEFT JOIN users ON audit_logs.user_id = users.id
                ORDER BY audit_logs.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==============================
    // OBTENER LOGS POR USUARIO
    // ==============================
    public function getLogsByUser($userId) {

        $sql = "SELECT * FROM audit_logs 
                WHERE user_id = :user_id
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}