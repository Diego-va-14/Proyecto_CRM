<?php

require_once 'models/UserModel.php';
require_once 'models/OTPModel.php';
require_once 'models/AuditModel.php';

class AuthController {

    private $userModel;
    private $otpModel;
    private $auditModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->otpModel = new OTPModel();
        $this->auditModel = new AuditModel();
    }

    // ==============================
    // MOSTRAR LOGIN
    // ==============================
    public function showLogin() {
        require_once 'views/login.php';
    }

    // ==============================
    // PROCESAR LOGIN
    // ==============================
    public function doLogin() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit();
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {

            $this->auditModel->log(
                "LOGIN_FAIL",
                null,
                $email,
                "Credenciales incorrectas"
            );

            header("Location: index.php?error=credenciales");
            exit();
        }

        if (!$user['is_active']) {
            header("Location: index.php?error=inactive");
            exit();
        }

        // Generar OTP
        $otpCode = $this->otpModel->generateOTP($user['id']);

        // Enviar correo (usar tu función de PHPMailer)
        $this->sendOTPEmail($user['email'], $otpCode);

        $_SESSION['temp_user_id'] = $user['id'];

        $this->auditModel->log(
            "OTP_SENT",
            $user['id'],
            $user['email'],
            "OTP enviado al correo"
        );

        header("Location: index.php?action=verify");
        exit();
    }

    // ==============================
    // MOSTRAR VERIFICACIÓN OTP
    // ==============================
    public function showVerify() {
        require_once 'views/verify.php';
    }

    // ==============================
    // VERIFICAR OTP
    // ==============================
    public function verifyOTP() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit();
        }

        $code = $_POST['code'];
        $userId = $_SESSION['temp_user_id'] ?? null;

        if (!$userId) {
            header("Location: index.php");
            exit();
        }

        if (!$this->otpModel->validateOTP($userId, $code)) {

            $this->auditModel->log(
                "OTP_FAIL",
                $userId,
                null,
                "Código OTP inválido"
            );

            header("Location: index.php?action=verify&error=invalid");
            exit();
        }

        $user = $this->userModel->findById($userId);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];

        unset($_SESSION['temp_user_id']);

        $this->auditModel->log(
            "LOGIN_SUCCESS",
            $user['id'],
            $user['email'],
            "Inicio de sesión exitoso"
        );

        // Si debe cambiar contraseña
        if ($user['must_change_password']) {
            header("Location: index.php?action=change_password");
            exit();
        }

        header("Location: index.php?action=dashboard");
        exit();
    }

    // ==============================
    // MOSTRAR CAMBIO DE CONTRASEÑA
    // ==============================
    public function showChangePassword() {
        require_once 'views/change_password.php';
    }

    // ==============================
    // PROCESAR CAMBIO DE CONTRASEÑA
    // ==============================
    public function changePassword() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php");
            exit();
        }

        $userId = $_SESSION['user_id'];
        $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

        $this->userModel->updatePassword($userId, $newPassword);

        $this->auditModel->log(
            "PASSWORD_CHANGED",
            $userId,
            null,
            "Cambio de contraseña obligatorio"
        );

        header("Location: index.php?action=dashboard");
        exit();
    }

    // ==============================
    // DASHBOARD
    // ==============================
    public function dashboard() {

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit();
        }

        require_once 'views/dashboard.php';
    }

    // ==============================
    // LOGOUT
    // ==============================
    public function logout() {

        $userId = $_SESSION['user_id'] ?? null;

        if ($userId) {
            $this->auditModel->log(
                "LOGOUT",
                $userId,
                null,
                "Cierre de sesión"
            );
        }

        session_destroy();
        header("Location: index.php");
        exit();
    }

    // ==============================
    // ENVÍO DE OTP POR CORREO
    // ==============================
    private function sendOTPEmail($email, $code) {

        require 'vendor/autoload.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'TU_CORREO@gmail.com';
            $mail->Password = 'TU_PASSWORD_APP';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('TU_CORREO@gmail.com', 'CRM Empresa');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Codigo OTP - CRM Empresa';
            $mail->Body = "<h3>Tu codigo de verificación es: <b>$code</b></h3>";

            $mail->send();

        } catch (Exception $e) {
            echo "Error enviando correo.";
        }
    }
}