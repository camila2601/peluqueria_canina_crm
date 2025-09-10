<?php
include("conexion.php");

// Datos del administrador
$nombre_usuario = "administrador";
$email = "admin@admin.com";
$clave = "admin123"; // Cambia esta contraseña por una segura
$rol = "administrador";
$estado = "activo";

// Hash de la contraseña
$clave_hash = password_hash($clave, PASSWORD_DEFAULT);

// Verificar si ya existe un usuario con ese email
$sql_check = "SELECT id_usuario FROM usuarios WHERE email = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $email);
$stmt_check->execute();
$result_check = $stmt_check->get_result();

if ($result_check->num_rows > 0) {
    echo "Ya existe un usuario con el email: " . $email . "<br>";
    echo "Si deseas actualizar la contraseña, ejecuta el siguiente SQL manualmente:<br>";
    echo "UPDATE usuarios SET contraseña = '" . $clave_hash . "', rol = '" . $rol . "', estado = '" . $estado . "' WHERE email = '" . $email . "';<br>";
} else {
    // Insertar el nuevo usuario administrador
    $sql = "INSERT INTO usuarios (nombre_usuario, email, contraseña, rol, estado) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $nombre_usuario, $email, $clave_hash, $rol, $estado);

    if ($stmt->execute()) {
        echo "Usuario administrador creado exitosamente.<br>";
        echo "Nombre de usuario: " . $nombre_usuario . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Contraseña: " . $clave . "<br>";
        echo "Rol: " . $rol . "<br>";
        echo "<br><strong>IMPORTANTE:</strong> Cambia la contraseña después del primer inicio de sesión.";
    } else {
        echo "Error al crear el usuario: " . $stmt->error;
    }
}

$stmt_check->close();
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
?>
