<?php
// ✅ Corrección de ruta segura para incluir la conexión
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$mensaje = '';

// ✅ Procesamiento del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $email = $_POST["email"];
    $telefono = $_POST["telefono"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $pais = $_POST["pais"];
    $fecha_registro = date("Y-m-d H:i:s");

    $sql = "INSERT INTO cliente (nombre, apellido, email, telefono, direccion, ciudad, pais, fecha_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $nombre, $apellido, $email, $telefono, $direccion, $ciudad, $pais, $fecha_registro);

    if ($stmt->execute()) {
        $id_cliente = $conn->insert_id;
        // Redirigir a la página de registro de mascota con el id_cliente
        header("Location: MASCOTAS/registrar.php?cliente_id=" . $id_cliente);
        exit();
    } else {
        $mensaje = "Error al registrar cliente: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cliente</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('../IMG/fondo 1.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .contenedor {
            max-width: 500px;
            margin: 50px auto;
            background: rgba(236, 137, 98, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            text-align: center;
        }
        h2 {
            color: #000000ff;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        form input[type="text"],
        form input[type="email"] {
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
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
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .btn {
            display: inline-block;
            text-align: center;
            padding: 12px 25px;
            margin: 10px 0 0 0;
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
        .mensaje {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            color: #d8000c;
            background: #ffd2d2;
            border: 1px solid #d8000c;
            box-shadow: 0 0 10px rgba(216,0,12,0.3);
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h2>Registrar Cliente</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?= $mensaje ?></div>
        <?php endif; ?>
        <form method="POST" id="formRegistrarCliente">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="telefono" placeholder="Teléfono">
            <input type="text" name="direccion" placeholder="Dirección" required>
            <input type="text" name="ciudad" placeholder="Ciudad" required>
            <input type="text" name="pais" placeholder="País" required>
            <button type="submit">Registrar</button>
        </form>
        <a class="btn" href="listar.php">Volver a la lista</a>
    </div>

<script>
document.getElementById('formRegistrarCliente').addEventListener('submit', function(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);

    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        // Reemplazar el contenido del contenedor con la respuesta
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const nuevoContenedor = doc.querySelector('.contenedor');
        document.querySelector('.contenedor').innerHTML = nuevoContenedor.innerHTML;

        // Limpiar el formulario
        form.reset();

        // Mostrar mensaje si existe
        const mensaje = document.querySelector('.mensaje');
        if (mensaje) {
            mensaje.style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
});
</script>
</body>
</html>
