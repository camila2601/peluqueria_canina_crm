<?php
include 'conexion.php';

$mensaje = '';
$tipo = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST["token"];
    $nueva = $_POST["nueva_contrasena"];
    $confirmar = $_POST["confirmar_contrasena"];

    // Validar que ambas contraseñas coincidan
    if ($nueva !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipo = "error";
    } else {
        // Verificar si el token existe y no ha expirado
        $sql = "SELECT usuario_id, expiracion FROM recuperacion WHERE token = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $row = $resultado->fetch_assoc();
            $expiracion = strtotime($row['expiracion']);
            $ahora = time();

            if ($ahora <= $expiracion) {
                $usuario_id = $row['usuario_id'];
                $hash = password_hash($nueva, PASSWORD_DEFAULT);

                // Actualizar contraseña en la tabla usuarios
                $sql_update = "UPDATE usuarios SET contrasenia = ? WHERE id_usuario = ?";
                $stmt_update = $conn->prepare($sql_update);
                $stmt_update->bind_param("si", $hash, $usuario_id);
                $stmt_update->execute();

                // Eliminar el token para que no se reutilice
                $sql_delete = "DELETE FROM recuperacion WHERE token = ?";
                $stmt_delete = $conn->prepare($sql_delete);
                $stmt_delete->bind_param("s", $token);
                $stmt_delete->execute();

                $mensaje = "¡Contraseña actualizada correctamente!";
                $tipo = "exito";
            } else {
                $mensaje = "El token ha expirado. Solicita uno nuevo.";
                $tipo = "error";
            }
        } else {
            $mensaje = "Token inválido.";
            $tipo = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Actualización de contraseña</title>
    <style>
        body {
            background: linear-gradient(135deg, #fcd08e 0%, #ffce49 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .mensaje {
            background: #fff;
            padding: 40px 32px;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            max-width: 400px;
            text-align: center;
            margin: auto;
        }
        .mensaje-exito {
            color: #4F8A10;
            background: #DFF2BF;
            border: 1px solid #4F8A10;
            padding: 16px;
            border-radius: 8px;
            font-size: 18px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .mensaje-error {
            color: #d8000c;
            background: #ffd2d2;
            border: 1px solid #d8000c;
            padding: 16px;
            border-radius: 8px;
            font-size: 18px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        .volver {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 28px;
            background: #f11a1a;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        .volver:hover {
            background: #ffce49;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="mensaje">
        <?php if ($mensaje): ?>
            <div class="mensaje-<?php echo $tipo; ?>">
                <?php echo $mensaje; ?>
            </div>
            <a class="volver" href="login.php">Ir al login</a>
        <?php else: ?>
            <form action="actualizar_contrasena.php" method="POST">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                <label for="nueva">Nueva contraseña:</label>
                <input type="password" name="nueva_contrasena" required>
                <label for="confirmar">Confirmar contraseña:</label>
                <input type="password" name="confirmar_contrasena" required>
                <button type="submit">Actualizar</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
