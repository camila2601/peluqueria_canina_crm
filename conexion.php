<?php
$host = "localhost";
$usuario = "root";
$clave = "";
$base_datos = "crm_sistema";

// Crear conexión
$conn = new mysqli($host, $usuario, $clave, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
} else {
   // echo "✅ Conexión exitosa a la base de datos.";
}

// Establecer codificación
$conn->set_charset("utf8");
?>
