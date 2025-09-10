<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: acceso_denegado.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Denegado</title>
    <style>
        body {
            background: linear-gradient(135deg, #fcd08e 0%, #ffce49 100%);
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        .contenedor {
            background: #fff;
            padding: 40px 32px;
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.12);
            max-width: 400px;
            margin: 40px auto;
            text-align: center;
        }
        h2 {
            color: #f11a1a;
            margin-bottom: 24px;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: #f11a1a;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 18px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #ffce49;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Acceso Denegado</h2>
        <p>No tienes permisos para acceder a esta sección.</p>
        <a class="btn" href="login.php">Volver al login</a>
    </div>
</body>
</html>