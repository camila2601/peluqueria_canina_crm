<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INICIO DE SESION </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('IMG/fondo 1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .login-container {
            background: rgba(236, 137, 98, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .login-container h2 {
            margin-bottom: 30px;
            color: #000000ff;
            font-size: 28px;
            font-weight: 600;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #000000ff;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        .input-group input:focus {
            border-color: #000000ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #828488ff;
            font-size: 18px;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .links {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-top: 20px;
        }

        .links a {
            color: #000000ff;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .links a:hover {
            color: #000000ff;
            text-decoration: underline;
        }

        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
        }

        .alert-error {
            background-color: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }

        .alert-success {
            background-color: #c6f6d5;
            color: #c53833ff;
            border: 1px solid #9ae6b4;
        }

        .logo {
            margin-bottom: 20px;
        }

        .logo i {
            font-size: 48px;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <i class="fas fa-cow"></i>
        </div>
        <h2>INICIO DE SESION </h2>

        <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_GET['error'])) {
            if ($_GET['error'] === 'usuario') {
                echo '<div class="alert alert-error">Usuario no encontrado o inactivo.</div>';
            } elseif ($_GET['error'] === 'clave') {
                echo '<div class="alert alert-error">Contraseña incorrecta. Inténtalo de nuevo.</div>';
            } else {
                echo '<div class="alert alert-error">Credenciales incorrectas. Inténtalo de nuevo.</div>';
            }
        }
        if (isset($_GET['success'])) {
            echo '<div class="alert alert-success">Registro exitoso. Ahora puedes iniciar sesión.</div>';
        }
        if (isset($_SESSION['usuario'])) {
            echo '<div class="alert alert-success">Ya estás logueado como: ' . htmlspecialchars($_SESSION['usuario']) . '<br>Rol: <em>' . htmlspecialchars($_SESSION['rol']) . '</em><br><a href="logout.php" style="color: #000; text-decoration: underline;">Cerrar Sesión</a></div>';
        }
        ?>

        <form action="validar_login.php" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="email" placeholder="Correo electrónico" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="clave" placeholder="Contraseña" required>
            </div>

            <button type="submit" class="login-btn">Iniciar Sesión</button>
        </form>

        <div class="links">
            <a href="recuperar.php">¿Olvidaste tu contraseña?</a>
            <a href="registro.php">Registrarse</a>
        </div>
    </div>
</body>
</html>
