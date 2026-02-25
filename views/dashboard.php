<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo">AuthSystem</div>
        <div class="nav-links">
            <a href="#">Panel</a>
            <a href="index.php?action=audit">Auditoría</a>
            <a href="index.php?action=logout" class="logout">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container">

        <div class="welcome">
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuario'); ?></h1>
            <p><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Correo no disponible'); ?></p>
        </div>

        <div class="stats">
            <div class="card">
                <h3>Inicios de sesión</h3>
                <span>12</span>
            </div>

            <div class="card">
                <h3>Último acceso</h3>
                <span>18/02/2026</span>
            </div>

            <div class="card">
                <h3>Estado</h3>
                <span class="verified">Verificado</span>
            </div>
        </div>

        <div class="activity">
            <h2>Actividad reciente</h2>
            <div class="activity-item">
                <span class="badge login">LOGIN</span>
                <p>Inicio de sesión exitoso</p>
                <small>Hace 5 minutos</small>
            </div>

            <div class="activity-item">
                <span class="badge otp">OTP_VERIFIED</span>
                <p>Verificación completada</p>
                <small>Hace 10 minutos</small>
            </div>
        </div>

    </div>

</body>
</html>