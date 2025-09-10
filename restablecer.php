<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$mensaje = '';
$token = $_GET['token'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $clave = $_POST["clave"];
    $clave_confirmar = $_POST["clave_confirmar"];

    if ($clave !== $clave_confirmar) {
        $mensaje = "❌ Las contraseñas no coinciden.";
    } else {
        // Verificar que el token exista
        $sql_verificar = "SELECT email FROM usuarios WHERE token = ?";
        $stmt_verificar = $conn->prepare($sql_verificar);
        $stmt_verificar->bind_param("s", $token);
        $stmt_verificar->execute();
        $resultado = $stmt_verificar->get_result();

        if ($resultado->num_rows === 1) {
            $fila = $resultado->fetch_assoc();
            $email = $fila['email'];
            $hash = password_hash($clave, PASSWORD_DEFAULT);

            // Actualizar contraseña y limpiar token
            $sql_actualizar = "UPDATE usuarios SET contraseña = ?, token = NULL WHERE email = ?";
            $stmt_actualizar = $conn->prepare($sql_actualizar);
            $stmt_actualizar->bind_param("ss", $hash, $email);

            if ($stmt_actualizar->execute()) {
                $mensaje = "✅ Contraseña actualizada correctamente. Ya puedes iniciar sesión.";
            } else {
                $mensaje = "❌ Error al actualizar la contraseña: " . $stmt_actualizar->error;
            }
        } else {
            $mensaje = "❌ Token inválido o expirado. Solicita un nuevo enlace.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Restablecer Contraseña</title>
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

.restablecer-container {
    background: rgba(236, 137, 98, 0.95); /* mismo tono que el login */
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

input[type="password"]:focus {
    border-color: #000000ff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.3s ease;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}

.mensaje {
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 10px;
    font-weight: 700;
    color: #000000ff;
    background: #ffe6e6;
    border: 1px solid #ffb3b3;
    box-shadow: 0 0 10px rgba(255, 0, 0, 0.2);
}

a {
    color: #000000ff;
    text-decoration: none;
    font-weight: 700;
}

a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
    <div class="restablecer-container">
        <h2>Restablecer Contraseña</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= $mensaje ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <input type="password" name="clave" placeholder="Nueva contraseña" required />
            <input type="password" name="clave_confirmar" placeholder="Confirmar contraseña" required />
            <button type="submit">Actualizar contraseña</button>
        </form>
        <p>¿Recuerdas tu contraseña? <a href="login.php">Inicia sesión</a></p>
    </div>
</body>
</html>
