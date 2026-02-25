<?php
class OTPModel {

    private $pdo;

    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function generate($user_id) {

        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        $code_hash = password_hash($code, PASSWORD_DEFAULT);

        $expires_at = date('Y-m-d H:i:s', strtotime('+5 minutes'));

        $stmt = $this->pdo->prepare("
            INSERT INTO otps (user_id, code_hash, expires_at)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$user_id, $code_hash, $expires_at]);

        return $code; // 🔥 Mostrarlo en pantalla (simulación email)
    }

    public function verify($user_id, $code) {

        $stmt = $this->pdo->prepare("
            SELECT * FROM otps
            WHERE user_id = ?
            AND used = 0
            AND expires_at > NOW()
            ORDER BY id DESC
            LIMIT 1
        ");

        $stmt->execute([$user_id]);
        $otp = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$otp) return false;

        if (password_verify($code, $otp['code_hash'])) {

            // Marcar como usado
            $update = $this->pdo->prepare("
                UPDATE otps SET used = 1 WHERE id = ?
            ");
            $update->execute([$otp['id']]);

            return true;
        }

        // Aumentar intentos
        $update = $this->pdo->prepare("
            UPDATE otps SET attempts = attempts + 1 WHERE id = ?
        ");
        $update->execute([$otp['id']]);

        return false;
    }
}
