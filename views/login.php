<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - AuthSystem</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

    <div class="caja">
        <h2>Inicio de Sesión</h2>
        <p class="subtitle">Ingresa tus credenciales para continuar</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-msg">
                ⚠️ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=do_login" method="POST" autocomplete="off">
            <label>Correo Electrónico</label>
            <input type="email" name="email" placeholder="ejemplo@gmail.com" required>

            <label>Contraseña</label>
            <input type="password" name="password" placeholder="••••••••" required>

            <button type="submit">Ingresar</button>
        </form>

        <p class="footer-text">
            ¿No tienes cuenta? <a href="index.php?action=register">Regístrate aquí</a>
        </p>
    </div>

</body>
</html>