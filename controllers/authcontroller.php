<?php
require_once 'models/UserModel.php';
require_once 'models/OTPModel.php';
require_once 'models/AuditModel.php';
require_once 'helpers/MailHelper.php';

class AuthController
{
    private $audit;

    public function __construct()
    {
        $this->audit = new AuditModel();
    }

    // ===============================
    // VISTAS
    // ===============================
    public function showLogin()
    {
        require_once 'views/login.php';
    }

    public function showRegister()
    {
        require_once 'views/register.php';
    }

    public function showVerify()
    {
        require_once 'views/verify.php';
    }

    public function showDashboard()
    {
        if (!isset($_SESSION['user_id'])) {
            redirect('index.php?action=login');
        }

        require_once 'views/dashboard.php';
    }

    // ===============================
    // REGISTRO
    // ===============================
    public function do_register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name  = trim($_POST['name']);
            $email = trim($_POST['email']);

            $userModel = new UserModel();
            $otpModel  = new OTPModel();

            // Verificar si ya existe
            if ($userModel->findByEmail($email)) {
                redirect('index.php?action=register&error=email_exists');
                return;
            }

            // Crear usuario
            $userModel->create($name, $email);
            $user = $userModel->findByEmail($email);

            // Generar OTP
            $code = $otpModel->generate($user['id']);

            // Enviar OTP por correo
            sendOTP($email, $code);

            // Guardar auditoría
            $this->audit->log('EVENT_REGISTER', $user['id'], $email, "Usuario registrado");
            $this->audit->log('EVENT_OTP_SENT', $user['id'], $email, "OTP enviado por registro");

            $_SESSION['temp_email'] = $email;

            redirect('index.php?action=verify');
        }
    }

    // ===============================
    // LOGIN
    // ===============================
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email']);

            $userModel = new UserModel();
            $otpModel  = new OTPModel();

            $user = $userModel->findByEmail($email);

            if (!$user) {
                $this->audit->log('EVENT_LOGIN_FAIL', null, $email, "Usuario no encontrado");
                redirect('index.php?action=login&error=user_not_found');
                return;
            }

            // Generar OTP
            $code = $otpModel->generate($user['id']);

            // Enviar OTP por correo
            sendOTP($email, $code);

            // Auditoría
            $this->audit->log('EVENT_LOGIN_ATTEMPT', $user['id'], $email, "Intento de login");
            $this->audit->log('EVENT_OTP_SENT', $user['id'], $email, "OTP enviado por login");

            $_SESSION['temp_email'] = $email;

            redirect('index.php?action=verify');
        }
    }

    // ===============================
    // VERIFICAR OTP
    // ===============================
    public function do_verify()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $code  = trim($_POST['code']);
            $email = $_SESSION['temp_email'] ?? null;

            if (!$email) {
                redirect('index.php?action=login');
                return;
            }

            $userModel = new UserModel();
            $otpModel  = new OTPModel();

            $user = $userModel->findByEmail($email);

            if (!$user) {
                redirect('index.php?action=login');
                return;
            }

            // Verificar código
            if ($otpModel->verify($user['id'], $code)) {

                // Activar usuario
                $userModel->verifyUser($email);

                // Iniciar sesión
                $_SESSION['user_id']    = $user['id'];
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $email;

                unset($_SESSION['temp_email']);

                $this->audit->log('EVENT_LOGIN_SUCCESS', $user['id'], $email, "Login exitoso");

                redirect('index.php?action=dashboard');

            } else {

                $this->audit->log('EVENT_VERIFY_FAIL', $user['id'], $email, "OTP incorrecto");

                redirect('index.php?action=verify&error=invalid_code');
            }
        }
    }

    // ===============================
    // LOGOUT
    // ===============================
    public function logout()
    {
        if (isset($_SESSION['user_id'])) {
            $this->audit->log(
                'EVENT_LOGOUT',
                $_SESSION['user_id'],
                $_SESSION['user_name'],
                "Cierre de sesión"
            );
        }

        session_destroy();
        redirect('index.php?action=login');
    }
}
