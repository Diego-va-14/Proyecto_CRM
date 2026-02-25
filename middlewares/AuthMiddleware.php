<?php

class AuthMiddleware {

    // ==============================
    // VERIFICAR QUE ESTÉ LOGUEADO
    // ==============================
    public static function checkAuth() {

        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit();
        }
    }

    // ==============================
    // VERIFICAR ROL ADMIN
    // ==============================
    public static function checkAdmin() {

        self::checkAuth();

        if ($_SESSION['user_role'] !== 'ADMIN') {
            header("Location: index.php?action=dashboard");
            exit();
        }
    }

    // ==============================
    // VERIFICAR ROL EMPLOYEE
    // ==============================
    public static function checkEmployee() {

        self::checkAuth();

        if ($_SESSION['user_role'] !== 'EMPLOYEE') {
            header("Location: index.php?action=dashboard");
            exit();
        }
    }
}