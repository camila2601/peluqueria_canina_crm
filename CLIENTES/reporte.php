<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/src/url_helper.php');

$sql = "SELECT pais, COUNT(*) AS cantidad FROM cliente GROUP BY pais";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reporte por Nacionalidad</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../IMG/fondo 1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .report-container {
            background: rgba(236, 137, 98, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 600px;
            margin: 40px auto;
            backdrop-filter: blur(10px);
        }
        h2 {
            color: #000000ff;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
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
        a {
            display: inline-block;
            margin-top: 20px;
            color: #000000ff;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #ff0000ff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="report-container">
        <h2>Reporte de Clientes por Nacionalidad</h2>
        <table>
            <tr><th>País</th><th>Cantidad</th></tr>
            <?php while($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $row['pais'] ?></td>
                <td><?= $row['cantidad'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="<?= generate_url('CLIENTES/listar.php') ?>">Volver</a>
    </div>
</body>
</html>
