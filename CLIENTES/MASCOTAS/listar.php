<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION["rol"] !== "administrador" && $_SESSION["rol"] !== "vendedor") {
    header("Location: ../acceso_denegado.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$sql = "SELECT * FROM mascota";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Mascotas</title>
    <!-- CSS moderno aquí -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .contenedor {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        .acciones a {
            margin-right: 10px;
            text-decoration: none;
            color: #007bff;
        }
        .acciones a:hover {
            text-decoration: underline;
        }
        .btn {
            display: inline-block;
            text-align: center;
            padding: 10px 20px;
            margin: 10px 0;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Mascotas</h2>
        <table>
            <tr>
                <th>Nombre</th><th>Tipo</th><th>Raza</th><th>Edad</th><th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['tipo'] ?></td>
                <td><?= $row['raza'] ?></td>
                <td><?= $row['edad'] ?></td>
                <td class="acciones">
                    <?php if ($_SESSION["rol"] === "administrador"): ?>
                        <a href="editar.php?id=<?= $row['id_mascota'] ?>">Editar</a>
                        <a href="eliminar.php?id=<?= $row['id_mascota'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a class="btn" href="registrar.php">Registrar nueva mascota</a>
        <a class="btn" href="../menu.php" style="margin-top:10px;">Volver al menú</a>
    </div>
</body>
</html>
