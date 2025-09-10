<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = $_POST["nombre_usuario"];
    $email = trim(strtolower($_POST["email"]));  // Normalizar email
    $clave = $_POST["clave"];
    $clave_confirmar = $_POST["clave_confirmar"];

    if ($clave !== $clave_confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nombre_usuario, email, contraseña, rol, estado) VALUES (?, ?, ?, 'vendedor', 'activo')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombre_usuario, $email, $hash);

        if ($stmt->execute()) {
            header("Location: login.php?success=1");
            exit();
        } else {
            $mensaje = "Error al registrar usuario: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registro de Usuario</title>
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

.registro-container {
    background: rgba(236, 137, 98, 0.99);
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 400px;
    text-align: center;
    backdrop-filter: blur(10px);
}

h2 {
    margin-bottom: 30px;
    color: #000000ff;
    font-size: 28px;
    font-weight: 700;
    text-shadow: 1px 1px 2px #fff;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 15px;
    margin-bottom: 20px;
    border: 2px solid #000000ff;
    border-radius: 10px;
    font-size: 16px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}

input:focus {
    border-color: #000000ff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #8c00ff 0%, #ff0000 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 0, 0, 0.3);
}

.mensaje {
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 10px;
    font-weight: 700;
    color: #d8000c;
    background: #ffd2d2;
    border: 1px solid #d8000c;
    box-shadow: 0 0 10px rgba(216, 0, 12, 0.3);
}

a {
    color: #fd0000;
    text-decoration: none;
    font-weight: 700;
}

a:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>
    <div class="registro-container">
        <h2>Registro de Usuario</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= $mensaje ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="text" name="nombre_usuario" placeholder="Nombre de usuario" required />
            <input type="email" name="email" placeholder="Correo electrónico" required />
            <input type="password" name="clave" placeholder="Contraseña" required />
            <input type="password" name="clave_confirmar" placeholder="Confirmar contraseña" required />
            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>
