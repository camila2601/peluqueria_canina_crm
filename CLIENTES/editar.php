<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $pais = $_POST["pais"];
    $sql = "UPDATE cliente SET nombre=?, apellido=?, email=?, telefono=?, pais=? WHERE id_cliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $nombre, $apellido, $email, $telefono, $pais, $id);
    $stmt->execute();
    $mensaje = "Cliente actualizado.";
}
$cliente = $conn->query("SELECT * FROM cliente WHERE id_cliente=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Cliente</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../IMG/fondo 1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }
        .edit-container {
            background: rgba(236, 137, 98, 0.95);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
        }
        h2 {
            margin-bottom: 30px;
            color: #000000ff;
            font-size: 28px;
            font-weight: 600;
        }
        form input[type="text"],
        form input[type="email"] {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #000000ff;
            border-radius: 10px;
            font-size: 16px;
            box-sizing: border-box;
            transition: border-color 0.3s ease;
        }
        form input[type="text"]:focus,
        form input[type="email"]:focus {
            border-color: #000000ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(46,139,87,0.2);
        }
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        a {
            color: #000000ff;
            text-decoration: none;
            font-weight: 600;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="edit-container">
        <h2>Editar Cliente</h2>
        <?php if (isset($mensaje)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="nombre" value="<?= $cliente['nombre'] ?>" required>
            <input type="text" name="apellido" value="<?= $cliente['apellido'] ?>" required>
            <input type="email" name="email" value="<?= $cliente['email'] ?>" required>
            <input type="text" name="telefono" value="<?= $cliente['telefono'] ?>">
            <input type="text" name="pais" value="<?= $cliente['pais'] ?>" required>
            <button type="submit">Actualizar</button>
        </form>
        <a href="listar.php">Volver</a>
    </div>
</body>
</html>
