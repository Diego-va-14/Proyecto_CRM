<?php

require_once 'models/UserModel.php';
require_once 'models/AuditModel.php';
require_once 'middlewares/AuthMiddleware.php';

class EmployeeController {

    private $userModel;
    private $auditModel;

    public function __construct() {
        $this->userModel = new UserModel();
        $this->auditModel = new AuditModel();
    }

    // ==============================
    // LISTAR EMPLEADOS
    // ==============================
    public function index() {

        AuthMiddleware::checkAdmin(); // 🔒 Solo ADMIN

        $employees = $this->userModel->getAllEmployees();
        require_once 'views/employees/index.php';
    }

    // ==============================
    // MOSTRAR FORMULARIO CREAR
    // ==============================
    public function create() {

        AuthMiddleware::checkAdmin();
        require_once 'views/employees/create.php';
    }

    // ==============================
    // GUARDAR EMPLEADO
    // ==============================
    public function store() {

        AuthMiddleware::checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=employees");
            exit();
        }

        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $this->userModel->createEmployee($name, $email, $password);

        $this->auditModel->log(
            "EMPLOYEE_CREATED",
            $_SESSION['user_id'],
            $email,
            "Empleado creado por administrador"
        );

        header("Location: index.php?action=employees");
        exit();
    }

    // ==============================
    // DESACTIVAR EMPLEADO
    // ==============================
    public function deactivate() {

        AuthMiddleware::checkAdmin();

        $id = $_GET['id'];

        $this->userModel->deactivateUser($id);

        $this->auditModel->log(
            "EMPLOYEE_DEACTIVATED",
            $_SESSION['user_id'],
            null,
            "Empleado ID $id desactivado"
        );

        header("Location: index.php?action=employees");
        exit();
    }
}