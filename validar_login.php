<?php
session_start();
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST["email"]) || !isset($_POST["clave"])) {
    header("Location: login.php");
    exit;
}

$email = trim(strtolower($_POST["email"]));  // Limpiar y normalizar email
$clave = $_POST["clave"];

$sql = "SELECT * FROM usuarios WHERE email = ? AND estado = 'activo'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {
    $usuario = $resultado->fetch_assoc();

    // Depuración temporal
    // echo "Usuario encontrado: " . $usuario["email"] . "<br>";

    if (password_verify($clave, $usuario["contraseña"])) {
        $_SESSION["usuario"] = $usuario["email"];
        $_SESSION["id_usuario"] = $usuario["id_usuario"];
        $_SESSION["nombre_usuario"] = $usuario["nombre_usuario"];
        $_SESSION["rol"] = $usuario["rol"];
        header("Location: menu.php");
        exit;
    } else {
        // Depuración temporal
        // echo "Contraseña incorrecta para usuario: " . $usuario["email"] . "<br>";
        header("Location: login.php?error=clave");
        exit;
    }
} else {
    // Depuración temporal
    // echo "Usuario no encontrado o inactivo: " . htmlspecialchars($email) . "<br>";
    header("Location: login.php?error=usuario");
    exit;
}
?>
