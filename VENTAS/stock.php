<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}
if ($_SESSION["rol"] !== "administrador") {
    header("Location: ../acceso_denegado.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar'])) {
    $id_stock = $_POST['id_stock'];
    $cantidad = $_POST['cantidad'];

    $sql = "UPDATE stock SET cantidad = ? WHERE id_stock = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $cantidad, $id_stock);
    if ($stmt->execute()) {
        $mensaje = "Stock actualizado correctamente.";
    } else {
        $mensaje = "Error al actualizar stock: " . $stmt->error;
    }
}

$sql = "SELECT s.id_stock, p.nombre, s.cantidad FROM stock s JOIN producto p ON s.id_producto = p.id_producto";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Stock</title>
    <style>
       body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #ec8962 0%, #ff0000 100%);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    color: #000000ff;
}

.contenedor {
    max-width: 800px;
    margin: 50px auto;
    background: rgba(236, 137, 98, 0.95);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
    color: #000000ff;
}

h2 {
    text-align: center;
    color: #000000ff;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px #fff;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    background: #ffffffcc;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
    color: white;
    font-weight: 700;
}

tr:hover {
    background-color: #ffe6e6;
}

.btn {
    display: inline-block;
    text-align: center;
    padding: 10px 20px;
    margin: 10px 0;
    background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 700;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn:hover {
    background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

.mensaje {
    margin-bottom: 20px;
    padding: 12px;
    border-radius: 8px;
    font-weight: 700;
    color: #000000ff;
    background: #ffd2d2;
    border: 1px solid #d8000c;
    box-shadow: 0 0 10px rgba(216,0,12,0.3);
    text-align: center;
}

    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Stock</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= $mensaje ?></div>
        <?php endif; ?>
        <table>
            <tr>
                <th>Producto</th>
                <th>Cantidad Actual</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['cantidad']) ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_stock" value="<?= $row['id_stock'] ?>">
                        <input type="number" name="cantidad" value="<?= $row['cantidad'] ?>" min="0" required style="width: 80px;">
                        <button type="submit" name="actualizar" class="btn">Actualizar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="../menu.php" class="btn">Volver al Menú</a>
    </div>
</body>
</html>
