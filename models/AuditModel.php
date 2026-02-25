<?php
class AuditModel {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function log($event, $user_id, $email, $details = null){
    $stmt = $this->pdo->prepare("
        INSERT INTO audit_logs 
        (event_type, user_id, email, ip_address, user_agent, details)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    // Convertir details a JSON válido
    $details_json = $details ? json_encode(["message" => $details]) : null;

    $stmt->execute([
        $event,
        $user_id,
        $email,
        $_SERVER['REMOTE_ADDR'],
        $_SERVER['HTTP_USER_AGENT'],
        $details_json
    ]);
}


    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM audit_logs ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
