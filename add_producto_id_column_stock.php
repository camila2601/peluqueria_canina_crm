<?php
include('conexion.php');

// Verificar si la columna producto_id existe en la tabla stock
$result = $conn->query("SHOW COLUMNS FROM stock LIKE 'producto_id'");
if ($result->num_rows == 0) {
    // Agregar columna producto_id
    $sql = "ALTER TABLE stock ADD COLUMN producto_id INT NOT NULL";
    if ($conn->query($sql) === TRUE) {
        echo "Columna 'producto_id' agregada correctamente a la tabla stock.";
    } else {
        echo "Error al agregar columna producto_id: " . $conn->error;
    }
} else {
    echo "La columna 'producto_id' ya existe en la tabla stock.";
}

$conn->close();
?>
