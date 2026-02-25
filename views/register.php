<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta</title>
    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-container">
        <div class="register-card">
            <h2>Crear Cuenta</h2>
            <p class="subtitle">Registra tu correo para comenzar</p>

            <form action="index.php?action=do_register" method="POST">
                
                <div class="input-group">
                    <label>Nombre Completo</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i> <input type="text" name="name" placeholder="Cesar Carlos" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Correo Electrónico</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-envelope"></i> <input type="email" name="email" placeholder="malena1@gmail.com" required>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    Registrarme <i class="fa-solid fa-user-plus"></i>
                </button>
            </form>

            <p class="footer-text">
                ¿Ya tienes cuenta? <a href="index.php?action=login">Inicia sesión</a>
            </p>
        </div>
    </div>
</body>
</html>