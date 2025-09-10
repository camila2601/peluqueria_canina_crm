<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');
$id = $_GET['id'];

// Verificar si el cliente tiene mascotas asociadas
$sql_check = "SELECT COUNT(*) as total FROM mascotas WHERE cliente_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$row = $result_check->fetch_assoc();

if ($row['total'] > 0) {
    echo "<script>alert('No se puede eliminar el cliente porque tiene mascotas asociadas.'); window.location.href='listar.php';</script>";
    exit;
}

// Intentar eliminar el cliente
$sql_delete = "DELETE FROM cliente WHERE id_cliente = ?";
$stmt_delete = $conn->prepare($sql_delete);
$stmt_delete->bind_param("i", $id);

try {
    $stmt_delete->execute();
    echo "<script>alert('Cliente eliminado correctamente.'); window.location.href='listar.php';</script>";
} catch (mysqli_sql_exception $e) {
    // Error por restricción de clave foránea
    echo "<script>alert('No se puede eliminar el cliente porque está vinculado a otras tablas (ventas, servicios, etc).'); window.location.href='listar.php';</script>";
}
exit;
?>

