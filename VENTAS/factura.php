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

$sql = "SELECT v.id_venta, p.nombre AS producto, c.nombre AS cliente, v.cantidad, v.fecha
        FROM venta v
        JOIN producto p ON v.id_producto = p.id_producto
        JOIN cliente c ON v.id_cliente = c.id_cliente
        ORDER BY v.fecha DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Facturas</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            font-size: 14px;
            margin: 20px;
            color: #333;
            background-color: #f4f4f9;
        }

        .contenedor {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            font-size: 24px;
            color: #000;
            margin-bottom: 20px;
            border-bottom: 2px solid #ec8962;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        th {
            background-color: #ec8962;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .btn {
            display: inline-block;
            text-align: center;
            padding: 12px 25px;
            margin: 20px 10px 0 0;
            background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .btn:hover {
            background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Historial de Facturas</h2>
        <table>
            <tr>
                <th>ID Venta</th>
                <th>Producto</th>
                <th>Cliente</th>
                <th>Cantidad</th>
                <th>Fecha de Venta</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id_venta']) ?></td>
                <td><?= htmlspecialchars($row['producto']) ?></td>
                <td><?= htmlspecialchars($row['cliente']) ?></td>
                <td><?= htmlspecialchars($row['cantidad']) ?></td>
                <td><?= htmlspecialchars($row['fecha']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <a href="registrar_venta.php" class="btn">Registrar Nueva Venta</a>
        <a href="../menu.php" class="btn">Volver al Menú</a>

        <div class="footer">
            Generado por Peluquería Canina | <?= date("d/m/Y H:i") ?>
        </div>
    </div>
</body>
</html>
