<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../../login.php");
    exit;
}
if ($_SESSION["rol"] !== "administrador") {
    header("Location: ../../acceso_denegado.php");
    exit;
}

include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];
    if ($action == 'crear') {
        $nombre_usuario = $_POST['nombre_usuario'];
        $email = $_POST['email'];
        $contraseña = password_hash($_POST['contraseña'], PASSWORD_DEFAULT);
        $rol = $_POST['rol'];
        $estado = $_POST['estado'];

        $sql = "INSERT INTO usuarios (nombre_usuario, email, contraseña, rol, estado) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $nombre_usuario, $email, $contraseña, $rol, $estado);
        if ($stmt->execute()) {
            $mensaje = "Usuario creado correctamente.";
        } else {
            $mensaje = "Error al crear usuario: " . $stmt->error;
        }
    } elseif ($action == 'editar') {
        $id_usuario = $_POST['id_usuario'];
        $nombre_usuario = $_POST['nombre_usuario'];
        $email = $_POST['email'];
        $rol = $_POST['rol'];
        $estado = $_POST['estado'];

        $sql = "UPDATE usuarios SET nombre_usuario=?, email=?, rol=?, estado=? WHERE id_usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $nombre_usuario, $email, $rol, $estado, $id_usuario);
        if ($stmt->execute()) {
            $mensaje = "Usuario actualizado correctamente.";
        } else {
            $mensaje = "Error al actualizar usuario: " . $stmt->error;
        }
    } elseif ($action == 'eliminar') {
        $id_usuario = $_POST['id_usuario'];
        $sql = "DELETE FROM usuarios WHERE id_usuario=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        if ($stmt->execute()) {
            $mensaje = "Usuario eliminado correctamente.";
        } else {
            $mensaje = "Error al eliminar usuario: " . $stmt->error;
        }
    }
}

$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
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
    max-width: 900px;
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

.acciones form {
    display: inline;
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
    cursor: pointer;
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn:hover {
    background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

.mensaje {
    margin-top: 15px;
    font-weight: bold;
    text-align: center;
    color: #000000ff;
    background: #ffd2d2;
    border: 1px solid #d8000c;
    padding: 12px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(216,0,12,0.3);
}

.formulario-usuario {
    margin-bottom: 30px;
}

.formulario-usuario label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
    color: #000000ff;
}

.formulario-usuario input,
.formulario-usuario select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 10px;
    border: 2px solid #000000ff;
    font-size: 16px;
    background: #fff;
    color: #333;
    transition: border-color 0.3s ease;
}

.formulario-usuario input:focus,
.formulario-usuario select:focus {
    border-color: #5b0af0ff;
    outline: none;
    box-shadow: 0 0 8px rgba(91,10,240,0.3);
}


    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Gestión de Usuarios</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <div class="formulario-usuario">
            <h3>Crear Usuario</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="crear">
                <label>Nombre de Usuario:</label>
                <input type="text" name="nombre_usuario" required>
                <label>Email:</label>
                <input type="email" name="email" required>
                <label>Contraseña:</label>
                <input type="password" name="contraseña" required>
                <label>Rol:</label>
                <select name="rol" required>
                    <option value="administrador">Administrador</option>
                    <option value="vendedor">Vendedor</option>
                </select>
                <label>Estado:</label>
                <select name="estado" required>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
                <button type="submit" class="btn">Crear Usuario</button>
            </form>
        </div>

        <table>
            <tr>
                <th>Nombre de Usuario</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nombre_usuario']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['rol']) ?></td>
                <td><?= htmlspecialchars($row['estado']) ?></td>
                <td class="acciones">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="action" value="eliminar">
                        <input type="hidden" name="id_usuario" value="<?= $row['id_usuario'] ?>">
                        <button type="submit" class="btn" onclick="return confirm('¿Seguro que desea eliminar este usuario?')">Eliminar</button>
                    </form>
                    <!-- Aquí se puede agregar un formulario para editar si se desea -->
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <a href="../../menu.php" class="btn">Volver al Menú</a>
    </div>
</body>
</html>
