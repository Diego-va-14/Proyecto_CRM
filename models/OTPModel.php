<?php

require_once 'config/Database.php';

class OTPModel {

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // ==============================
    // GENERAR OTP
    // ==============================
    public function generateOTP($userId) {

        // Generar código de 6 dígitos
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Expira en 5 minutos
        $expiresAt = date("Y-m-d H:i:s", strtotime("+5 minutes"));

        $sql = "INSERT INTO otps (user_id, code, expires_at)
                VALUES (:user_id, :code, :expires_at)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':expires_at', $expiresAt);
        $stmt->execute();

        return $code;
    }

    // ==============================
    // VALIDAR OTP
    // ==============================
    public function validateOTP($userId, $inputCode) {

        $sql = "SELECT * FROM otps 
                WHERE user_id = :user_id 
                AND used = 0
                ORDER BY created_at DESC
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        $otp = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$otp) {
            return false;
        }

        // Verificar código
        if ($otp['code'] !== $inputCode) {
            return false;
        }

        // Verificar expiración
        if (strtotime($otp['expires_at']) < time()) {
            return false;
        }

        // Marcar como usado
        $this->markAsUsed($otp['id']);

        return true;
    }

    // ==============================
    // MARCAR OTP COMO USADO
    // ==============================
    private function markAsUsed($otpId) {

        $sql = "UPDATE otps SET used = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $otpId);
        $stmt->execute();
    }
}