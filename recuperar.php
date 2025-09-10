<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$enlace = '';
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Verificar si el correo existe
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        // Generar token único
        $token = uniqid();

        // Guardar token en la base de datos
        $update = $conn->prepare("UPDATE usuarios SET token = ? WHERE email = ?");
        $update->bind_param("ss", $token, $email);
        $update->execute();

        // Construir enlace local
        $enlace = "http://localhost/peluqueria_canina/restablecer.php?token=$token";
        $mensaje = "✅ Enlace generado correctamente.";
    } else {
        $mensaje = "❌ El correo no está registrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .contenedor {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            padding: 12px 20px;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: linear-gradient(135deg, #2575fc 0%, #6a11cb 100%);
        }
        .mensaje {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            color: #155724;
            background: #d4edda;
            border: 1px solid #c3e6cb;
        }
        .error {
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
        }
        .enlace-btn {
            margin-top: 20px;
            display: inline-block;
            padding: 12px 20px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .enlace-btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Recuperar Contraseña</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje <?= $enlace ? '' : 'error' ?>"><?= $mensaje ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Correo electrónico" required />
            <button type="submit">Generar enlace</button>
        </form>

        <?php if ($enlace): ?>
            <a href="<?= $enlace ?>" class="enlace-btn" target="_blank">Abrir enlace de recuperación</a>
        <?php endif; ?>
    </div>
</body>
</html>
