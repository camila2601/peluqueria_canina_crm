<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["rol"] !== "administrador" && $_SESSION["rol"] !== "vendedor") {
    header("Location: acceso_denegado.php");
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/vendor/autoload.php');
use Dompdf\Dompdf;
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
$venta_id = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_producto = $_POST["producto_id"];
    $id_cliente = $_POST["cliente_id"];
    $cantidad = intval($_POST["cantidad"]);

    // Verificar stock disponible en tabla stock
    $sql_stock = "SELECT cantidad FROM stock WHERE id_producto = ?";
    $stmt_stock = $conn->prepare($sql_stock);
    $stmt_stock->bind_param("i", $id_producto);
    $stmt_stock->execute();
    $result_stock = $stmt_stock->get_result();
    if ($result_stock->num_rows == 0) {
        $mensaje = "Producto no encontrado en stock.";
    } else {
        $row_stock = $result_stock->fetch_assoc();
        if ($row_stock['cantidad'] < $cantidad) {
            $mensaje = "Stock insuficiente.";
        } else {
            // Obtener precio del producto
            $sql_precio = "SELECT precio FROM producto WHERE id_producto = ?";
            $stmt_precio = $conn->prepare($sql_precio);
            $stmt_precio->bind_param("i", $id_producto);
            $stmt_precio->execute();
            $result_precio = $stmt_precio->get_result();
            $row_precio = $result_precio->fetch_assoc();
            $precio_unitario = $row_precio['precio'];
            $total = $precio_unitario * $cantidad;

            // Registrar venta
            $sql_venta = "INSERT INTO venta (id_producto, id_cliente, cantidad, fecha) VALUES (?, ?, ?, NOW())";
            $stmt_venta = $conn->prepare($sql_venta);
            $stmt_venta->bind_param("iii", $id_producto, $id_cliente, $cantidad);
            if ($stmt_venta->execute()) {
                $venta_id = $conn->insert_id;

                // Actualizar stock
                $sql_update_stock = "UPDATE stock SET cantidad = cantidad - ? WHERE id_producto = ?";
                $stmt_update = $conn->prepare($sql_update_stock);
                $stmt_update->bind_param("ii", $cantidad, $id_producto);
                $stmt_update->execute();

                $mensaje = "Venta registrada correctamente";

                // Generar factura PDF
                $sql_factura = "SELECT v.id_venta, p.nombre AS producto, c.nombre AS cliente, v.cantidad, v.fecha, p.precio
                                FROM venta v
                                JOIN producto p ON v.id_producto = p.id_producto
                                JOIN cliente c ON v.id_cliente = c.id_cliente
                                WHERE v.id_venta = ?";
                $stmt_factura = $conn->prepare($sql_factura);
                $stmt_factura->bind_param("i", $venta_id);
                $stmt_factura->execute();
                $result_factura = $stmt_factura->get_result();
                $factura = $result_factura->fetch_assoc();

                // Crear PDF con Dompdf
                $dompdf = new Dompdf();

                $html = "
                <h1>Factura de Venta</h1>
                <p><strong>ID Venta:</strong> {$factura['id_venta']}</p>
                <p><strong>Producto:</strong> {$factura['producto']}</p>
                <p><strong>Cliente:</strong> {$factura['cliente']}</p>
                <p><strong>Cantidad:</strong> {$factura['cantidad']}</p>
                <p><strong>Precio Unitario:</strong> $" . number_format($factura['precio'], 2) . "</p>
                <p><strong>Total:</strong> $" . number_format($factura['precio'] * $factura['cantidad'], 2) . "</p>
                <p><strong>Fecha:</strong> {$factura['fecha']}</p>
                ";

                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                // Guardar PDF en servidor
                $output = $dompdf->output();
                $pdf_path = $_SERVER['DOCUMENT_ROOT'] . "/peluqueria_canina/VENTAS/facturas/factura_{$venta_id}.pdf";
                file_put_contents($pdf_path, $output);


            } else {
                $mensaje = "Error al registrar la venta.";
            }
        }
    }
}

// Obtener productos y clientes para el formulario
$sql_productos = "SELECT p.id_producto, p.nombre, st.cantidad AS stock FROM producto p JOIN stock st ON p.id_producto = st.id_producto WHERE st.cantidad > 0";
$result_productos = $conn->query($sql_productos);

$sql_clientes = "SELECT id_cliente, nombre FROM cliente";
$result_clientes = $conn->query($sql_clientes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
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
    max-width: 600px;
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

label {
    display: block;
    margin-top: 15px;
    font-weight: 600;
    color: #000000ff;
}

select, input[type="number"] {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border-radius: 12px;
    border: 2px solid #000000ff;
    font-size: 16px;
    background: #fff;
    color: #333;
    transition: border-color 0.3s ease;
}

select:focus, input[type="number"]:focus {
    border-color: #5b0af0ff;
    outline: none;
    box-shadow: 0 0 8px rgba(91,10,240,0.3);
}

button {
    margin-top: 20px;
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
    color: white;
    border: none;
    border-radius: 30px;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    user-select: none;
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

.mensaje {
    margin-top: 15px;
    font-weight: 700;
    text-align: center;
    color: #000000ff;
    background: #ffd2d2;
    border: 1px solid #d8000c;
    padding: 12px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(216,0,12,0.3);
}

    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Registrar Venta</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <label>Producto:</label>
            <select name="producto_id" required>
                <option value="">Seleccione un producto</option>
                <?php while($producto = $result_productos->fetch_assoc()): ?>
                    <option value="<?= $producto['id_producto'] ?>">
                        <?= htmlspecialchars($producto['nombre']) ?> (Stock: <?= $producto['stock'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Cliente:</label>
            <select name="cliente_id" required>
                <option value="">Seleccione un cliente</option>
                <?php while($cliente = $result_clientes->fetch_assoc()): ?>
                    <option value="<?= $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Cantidad:</label>
            <input type="number" name="cantidad" min="1" required>

            <button type="submit">Registrar Venta</button>
        </form>
        <?php if ($mensaje && strpos($mensaje, 'Venta registrada correctamente') !== false): ?>
    <div style="margin-top:15px; text-align:center;">
        <?php
        // Mostrar enlace a la factura generada
        if (isset($venta_id)) {
            echo "<a href='facturas/factura_{$venta_id}.pdf' target='_blank'>Descargar Factura PDF</a><br><br>";
        }
        ?>
    </div>
<?php endif; ?>

<a href="../menu.php" style="display:block; margin-top:15px; text-align:center;">Volver al menú</a>
    </div>
    <?php if ($mensaje && strpos($mensaje, 'Venta registrada correctamente') !== false): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('form').reset();
    });
</script>
<?php endif; ?>
</body>
</html>
