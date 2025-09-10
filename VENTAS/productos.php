<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['agregar_producto'])) {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];
        $stock_inicial = $_POST['stock_inicial'];

        $conn->begin_transaction();
        try {
            // Insertar producto
            $sql = "INSERT INTO producto (nombre, descripcion, precio, categoria) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssds", $nombre, $descripcion, $precio, $categoria);
            $stmt->execute();
            $producto_id = $conn->insert_id;

            // Insertar stock inicial
            $sql_stock = "INSERT INTO stock (id_producto, cantidad) VALUES (?, ?)";
            $stmt_stock = $conn->prepare($sql_stock);
            $stmt_stock->bind_param("ii", $producto_id, $stock_inicial);
            $stmt_stock->execute();

            $conn->commit();
            $mensaje = "Producto agregado correctamente.";
        } catch (Exception $e) {
            $conn->rollback();
            $mensaje = "Error al agregar producto: " . $e->getMessage();
        }
    } elseif (isset($_POST['editar_producto'])) {
        $id_producto = $_POST['id_producto'];
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $categoria = $_POST['categoria'];

        $sql = "UPDATE producto SET nombre = ?, descripcion = ?, precio = ?, categoria = ? WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $categoria, $id_producto);
        if ($stmt->execute()) {
            $mensaje = "Producto actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar producto: " . $stmt->error;
        }
    } elseif (isset($_POST['eliminar_producto'])) {
        $id_producto = intval($_POST['id_producto']);
        $sql = "UPDATE producto SET activo = 0 WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_producto);
        if ($stmt->execute()) {
            $mensaje = "Producto marcado como inactivo correctamente.";
        } else {
            $mensaje = "Error al marcar el producto como inactivo.";
        }
    } elseif (isset($_POST['activar_producto'])) {
        $id_producto = intval($_POST['id_producto']);
        $sql = "UPDATE producto SET activo = 1 WHERE id_producto = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_producto);
        if ($stmt->execute()) {
            $mensaje = "Producto activado correctamente.";
        } else {
            $mensaje = "Error al activar el producto.";
        }
    } elseif (isset($_POST['actualizar_stock'])) {
        $id_producto = $_POST['id_producto'];
        $nueva_cantidad = $_POST['nueva_cantidad'];

        $sql = "UPDATE stock SET cantidad = ? WHERE producto_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $nueva_cantidad, $id_producto);
        if ($stmt->execute()) {
            $mensaje = "Stock actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar stock: " . $stmt->error;
        }
    }
}

// Obtener productos activos
$sql = "SELECT p.*, s.cantidad FROM producto p LEFT JOIN stock s ON p.id_producto = s.id_producto WHERE p.activo = 1 ORDER BY p.nombre";
$result = $conn->query($sql);

// Mostrar productos inactivos
$sql_inactivos = "SELECT * FROM producto WHERE activo = 0";
$result_inactivos = $conn->query($sql_inactivos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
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
    max-width: 1200px;
    margin: 50px auto;
    background: rgba(236, 137, 98, 0.95);
    padding: 30px 40px;
    border-radius: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    color: #000000ff;
    backdrop-filter: blur(10px);
}

h2 {
    text-align: center;
    color: #000000ff;
    font-weight: 700;
    margin-bottom: 30px;
    text-shadow: 1px 1px 2px #fff;
}

.form-section {
    margin-bottom: 40px;
    padding: 25px 30px;
    background: #ffffffcc;
    border-radius: 20px;
    box-shadow: 0 0 15px rgba(0,0,0,0.2);
}

.form-section h3 {
    margin-top: 0;
    color: #000000ff;
    font-weight: 700;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin: 25px 0;
    background: #ffffffcc;
    border-radius: 20px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    overflow: hidden;
}

th, td {
    padding: 15px 20px;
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
    padding: 14px 28px;
    margin: 10px 5px 10px 0;
    background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
    color: white;
    text-decoration: none;
    border-radius: 30px;
    cursor: pointer;
    border: none;
    font-weight: 700;
    transition: background 0.3s ease, transform 0.3s ease;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    user-select: none;
}

.btn:hover {
    background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
    transform: scale(1.1);
    box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, #b02a37 0%, #dc3545 100%);
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
}

.btn-success {
    background: linear-gradient(135deg, #8c00ffff 0%, #ff0000ff 100%);
}

.btn-success:hover {
    background: linear-gradient(135deg, #ff0000ff 0%, #8c00ffff 100%);
}

.mensaje {
    margin-top: 20px;
    font-weight: 700;
    text-align: center;
    color: #000000ff;
    background: #ffd2d2;
    border: 1px solid #d8000c;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(216,0,12,0.3);
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 2px solid #000000ff;
    border-radius: 12px;
    font-size: 16px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    transition: border-color 0.3s ease;
}

input:focus, textarea:focus, select:focus {
    border-color: #5b0af0ff;
    outline: none;
    box-shadow: 0 0 8px rgba(91,10,240,0.5);
}

.form-row {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.form-row > div {
    flex: 1;
    min-width: 200px;
}

.stock-bajo {
    background-color: #fff3cd;
}

.stock-agotado {
    background-color: #f8d7da;
}

    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Productos</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <div class="form-section">
            <h3>Agregar Nuevo Producto</h3>
            <form method="POST">
                <div class="form-row">
                    <div>
                        <input type="text" name="nombre" placeholder="Nombre del producto" required>
                    </div>
                    <div>
                        <select name="categoria" required>
                            <option value="">Seleccione categoría</option>
                            <option value="Herramientas">Herramientas (Corta uñas, Tijeras, etc.)</option>
                            <option value="Jabones">Jabones (Para diferentes tipos de pelo y piel)</option>
                            <option value="Talcos">Talcos y Polvos</option>
                            <option value="Shampoos">Shampoos y Acondicionadores</option>
                            <option value="Accesorios">Accesorios (Collares, Peines, etc.)</option>
                            <option value="Medicamentos">Medicamentos y Vitaminas</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>
                    <div>
                        <input type="number" name="precio" placeholder="Precio" step="0.01" required>
                    </div>
                    <div>
                        <input type="number" name="stock_inicial" placeholder="Stock inicial" min="0" required>
                    </div>
                </div>
                <textarea name="descripcion" placeholder="Descripción del producto" rows="3"></textarea>
                <button type="submit" name="agregar_producto" class="btn btn-success">Agregar Producto</button>
            </form>
        </div>

        <h3>Productos Disponibles</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr class="<?php
                $stock = $row['cantidad'] ?? 0;
                if ($stock == 0) echo 'stock-agotado';
                elseif ($stock < 5) echo 'stock-bajo';
            ?>">
                <td><?= htmlspecialchars($row['id_producto']) ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['categoria']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td>$<?= htmlspecialchars($row['precio']) ?></td>
                <td>
                    <span id="stock_<?= $row['id_producto'] ?>"><?= $stock ?? 0 ?></span>
                </td>
                <td>
                    <button onclick="editarProducto(<?= $row['id_producto'] ?>, '<?= htmlspecialchars($row['nombre']) ?>', '<?= htmlspecialchars($row['descripcion']) ?>', <?= $row['precio'] ?>, '<?= htmlspecialchars($row['categoria']) ?>')" class="btn">Editar</button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?= $row['id_producto'] ?>">
                        <button type="submit" name="eliminar_producto" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h3>Productos Inactivos</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result_inactivos->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id_producto']) ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td><?= htmlspecialchars($row['categoria']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td>$<?= htmlspecialchars($row['precio']) ?></td>
                <td>
                    <span id="stock_<?= $row['id_producto'] ?>"><?= $stock ?? 0 ?></span>
                </td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?= $row['id_producto'] ?>">
                        <button type="submit" name="activar_producto" class="btn btn-success" onclick="return confirm('¿Estás seguro de activar este producto?')">Activar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <a href="../menu.php" class="btn">Volver al Menú</a>
    </div>

    <!-- Modal para editar producto -->
    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; border-radius:8px; width:600px;">
            <h3>Editar Producto</h3>
            <form method="POST">
                <input type="hidden" name="id_producto" id="edit_id_producto">
                <input type="text" name="nombre" id="edit_nombre" placeholder="Nombre" required><br>
                <select name="categoria" id="edit_categoria" required>
                    <option value="Herramientas">Herramientas (Corta uñas, Tijeras, etc.)</option>
                    <option value="Jabones">Jabones (Para diferentes tipos de pelo y piel)</option>
                    <option value="Talcos">Talcos y Polvos</option>
                    <option value="Shampoos">Shampoos y Acondicionadores</option>
                    <option value="Accesorios">Accesorios (Collares, Peines, etc.)</option>
                    <option value="Medicamentos">Medicamentos y Vitaminas</option>
                    <option value="Otros">Otros</option>
                </select><br>
                <textarea name="descripcion" id="edit_descripcion" placeholder="Descripción" rows="3"></textarea><br>
                <input type="number" name="precio" id="edit_precio" placeholder="Precio" step="0.01" required><br>
                <button type="submit" name="editar_producto" class="btn">Actualizar</button>
                <button type="button" onclick="cerrarModal()" class="btn btn-danger">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        function editarProducto(id, nombre, descripcion, precio, categoria) {
            document.getElementById('edit_id_producto').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_descripcion').value = descripcion;
            document.getElementById('edit_precio').value = precio;
            document.getElementById('edit_categoria').value = categoria;
            document.getElementById('editModal').style.display = 'block';
        }

        function cerrarModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</body>
</html>
