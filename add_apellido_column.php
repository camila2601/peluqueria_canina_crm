<?php
include('conexion.php');

// SQL to add the 'apellido' column to the 'cliente' table
$sql = "ALTER TABLE cliente ADD COLUMN apellido VARCHAR(255) NOT NULL AFTER nombre";

if ($conn->query($sql) === TRUE) {
    echo "✅ Columna 'apellido' agregada exitosamente a la tabla 'cliente'.";
} else {
    echo "❌ Error al agregar la columna: " . $conn->error;
}

$conn->close();
?>
SI