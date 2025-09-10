<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: /peluqueria_canina/login.php");
    exit;
}
if ($_SESSION["rol"] !== "administrador" && $_SESSION["rol"] !== "vendedor") {
    header("Location: /peluqueria_canina/acceso_denegado.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$sql = "SELECT *, DATE_FORMAT(fecha_registro, '%Y-%m-%d %H:%i:%s') AS fecha_formateada FROM cliente";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('/peluqueria_canina/IMG/fondo 1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .contenedor {
            max-width: 900px;
            margin: 50px auto;
            background: rgba(236, 137, 98, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        h2 {
            text-align: center;
            color: #000000ff;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
            color: white;
            font-weight: 700;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .acciones a {
            margin-right: 10px;
            text-decoration: none;
            color: #5b0af0ff;
            font-weight: 600;
        }
        .acciones a:hover {
            text-decoration: underline;
            color: #ff0000ff;
        }
        .btn {
            display: inline-block;
            text-align: center;
            padding: 12px 25px;
            margin: 10px 5px 0 0;
            background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: linear-gradient(135deg, #3a0a9eff 0%, #cc0000ff 100%);
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Clientes</h2>
        <table>
            <tr>
                <th>Nombre</th><th>Apellido</th><th>Email</th><th>Teléfono</th><th>País</th><th>Fecha Registro</th><th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['apellido']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telefono']) ?></td>
                <td><?= htmlspecialchars($row['pais']) ?></td>
                <td><?= htmlspecialchars($row['fecha_formateada']) ?></td>
                <td class="acciones">
                    <?php if ($_SESSION["rol"] === "administrador"): ?>
                        <a href="/peluqueria_canina/CLIENTES/editar.php?id=<?= $row['id_cliente'] ?>">Editar</a>
                        <a href="/peluqueria_canina/CLIENTES/eliminar.php?id=<?= $row['id_cliente'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este cliente?')">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a class="btn" href="/peluqueria_canina/CLIENTES/registrar.php">Registrar nuevo cliente</a>
        <a class="btn" href="/peluqueria_canina/CLIENTES/reporte.php" style="margin-top:10px;">Reporte por Nacionalidad</a>
        <a class="btn" href="/peluqueria_canina/CLIENTES/listar.php" style="margin-top:10px;">Volver a la lista</a>
    </div>
</body>
</html>
