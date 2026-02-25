<?php
// config.php
session_start();
date_default_timezone_set('America/Lima');

define('BASE_URL', 'http://localhost/mvcalex/');

// 🔥 CONEXIÓN A BASE DE DATOS
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=otp_usuarios;charset=utf8mb4",
        "root",   // tu usuario
        ""        // tu contraseña
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Helpers
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
