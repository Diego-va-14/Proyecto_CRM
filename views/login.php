<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{
            display:flex;  
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
            linear-gradient(to right, #11076eff, #401486ff);
        }
        h2{
            font-size: 40px;
            margin-bottom: 20px;
        }
        .caja{
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        a{
            background-color: #1be447ff;
            text-decoration: none;
            display:flex;
            color:black;
            width: 22em;
            text-align: center;
            border-radius: 5px;
            margin-top: 10px;
            margin-left:auto;
            margin-right:auto;
            padding: 20px;
        }
        .regis{
            margin-left:auto;
            margin-right:auto;
            font-size:35px;
            font-family: open sans;
        }
    
    </style>
</head>
<body>
    <div class="caja">
    <h2>Inicio de Sesion</h2>
    <?php if (isset($_GET['error'])): ?>
        <p style="color:red;">Error: <?php echo htmlspecialchars($_GET['error']); ?></p>
    <?php
endif; ?>
    <form action="index.php?action=do_login" method="POST">
        <label>Gmail:</label>
        <input type="email" name="email" required>
        <br>
        <label>Contraseña:</label>
        <input type="password" name="password" required>
        <button type="submit">ingresar</button>
    </form>
    <p>No tienes cuenta? <a href="index.php?action=register"><span class="regis">Registrate aqui</span></a></p>
    </div>
    
</body>
<hr>
<footer>
    <div class="pie-pagina">
    <p>Sistema de Autenticacion con OTP y auditoria</p>
    </div>
</footer>
</html>
