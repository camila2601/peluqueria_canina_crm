<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_servicio = isset($_POST["nombre_servicio"]) ? trim($_POST["nombre_servicio"]) : '';
    $descripcion = isset($_POST["descripcion"]) ? trim($_POST["descripcion"]) : '';
    $precio = isset($_POST["precio"]) ? floatval($_POST["precio"]) : 0;
    $duracion_minutos = isset($_POST["duracion_minutos"]) ? intval($_POST["duracion_minutos"]) : 0;
    $activo = isset($_POST["activo"]) ? 1 : 0;

    if ($nombre_servicio !== '' && $duracion_minutos > 0) {
        $sql = "INSERT INTO servicios (nombre_servicio, descripcion, precio, duracion_minutos, activo) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdii", $nombre_servicio, $descripcion, $precio, $duracion_minutos, $activo);

        if ($stmt->execute()) {
            $mensaje = "Servicio agregado correctamente.";
        } else {
            $mensaje = "Error al agregar el servicio.";
        }
    } else {
        $mensaje = "Por favor, complete todos los campos obligatorios.";
    }
}

// Eliminar servicio
if (isset($_POST['eliminar_servicio'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id > 0) {
        $sql = "DELETE FROM servicios WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

// Obtener servicios
$sql = "SELECT * FROM servicios ORDER BY nombre_servicio";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Servicios</title>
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
    max-width: 1000px;
    margin: 50px auto;
    background: rgba(236, 137, 98, 0.95);
    padding: 30px 40px;
    border-radius: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    backdrop-filter: blur(10px);
    color: #000000ff;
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

input, textarea {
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

input:focus, textarea:focus {
    border-color: #5b0af0ff;
    outline: none;
    box-shadow: 0 0 8px rgba(91,10,240,0.5);
}

.form-row {
    display: flex;
    gap: 15px;
}

.form-row > div {
    flex: 1;
}

    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Servicios</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <div class="form-section">
            <h3>Agregar Nuevo Servicio</h3>
            <form method="POST">
                <div class="form-row">
                    <div>
                        <input type="text" name="nombre_servicio" placeholder="Nombre del servicio" required>
                    </div>
                    <div>
                        <input type="number" name="precio" placeholder="Precio" step="0.01" required>
                    </div>
                    <div>
                        <input type="number" name="duracion_minutos" placeholder="Duración (minutos)" required>
                    </div>
                </div>
                <textarea name="descripcion" placeholder="Descripción del servicio" rows="3"></textarea>
                <div>
                    <input type="checkbox" name="activo" id="activo" value="1">
                    <label for="activo">Activo</label>
                </div>
                <button type="submit" name="agregar_servicio" class="btn">Agregar Servicio</button>
            </form>
        </div>

        <h3>Servicios Disponibles</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Duración</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['nombre_servicio']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td>$<?= htmlspecialchars($row['precio']) ?></td>
                <td><?= htmlspecialchars($row['duracion_minutos']) ?> min</td>
                <td>
                    <button onclick="editarServicio(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nombre_servicio']) ?>', '<?= htmlspecialchars($row['descripcion']) ?>', <?= $row['precio'] ?>, <?= $row['duracion_minutos'] ?>, <?= $row['activo'] ?>)" class="btn">Editar</button>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" name="eliminar_servicio" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este servicio?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="../menu.php" class="btn">Volver al Menú</a>
    </div>

    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
        <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; border-radius:8px; width:500px;">
            <h3>Editar Servicio</h3>
            <form method="POST">
                <input type="hidden" name="id" id="edit_id_servicio">
                <input type="text" name="nombre_servicio" id="edit_nombre_servicio" placeholder="Nombre" required><br>
                <textarea name="descripcion" id="edit_descripcion" placeholder="Descripción" rows="3"></textarea><br>
                <input type="number" name="precio" id="edit_precio" placeholder="Precio" step="0.01" required><br>
                <input type="number" name="duracion_minutos" id="edit_duracion_minutos" placeholder="Duración (minutos)" required><br>
                <div>
                    <input type="checkbox" name="activo" id="edit_activo" value="1">
                    <label for="edit_activo">Activo</label>
                </div>
                <button type="submit" name="editar_servicio" class="btn">Actualizar</button>
                <button type="button" onclick="cerrarModal()" class="btn btn-danger">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        function editarServicio(id, nombre_servicio, descripcion, precio, duracion_minutos, activo) {
            document.getElementById('edit_id_servicio').value = id;
            document.getElementById('edit_nombre_servicio').value = nombre_servicio;
            document.getElementById('edit_descripcion').value = descripcion;
            document.getElementById('edit_precio').value = precio;
            document.getElementById('edit_duracion_minutos').value = duracion_minutos;
            document.getElementById('edit_activo').checked = activo == 1;
            document.getElementById('editModal').style.display = 'block';
        }

        function cerrarModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</body>
</html>
