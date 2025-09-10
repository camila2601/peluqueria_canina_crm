<?php
include('conexion.php');

$sql = "ALTER TABLE producto ADD COLUMN categoria VARCHAR(255) NOT NULL DEFAULT 'Otros'";

if ($conn->query($sql) === TRUE) {
    echo "Columna 'categoria' agregada correctamente a la tabla producto.";
} else {
    echo "Error al agregar columna: " . $conn->error;
}

$conn->close();
?>
