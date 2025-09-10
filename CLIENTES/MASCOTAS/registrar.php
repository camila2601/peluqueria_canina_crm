<?php
include($_SERVER['DOCUMENT_ROOT'].'/peluqueria_canina/conexion.php');

$mensaje = '';
$cliente_id_seleccionado = null;

// Obtener cliente_id desde GET si está presente
if (isset($_GET['cliente_id'])) {
    $cliente_id_seleccionado = intval($_GET['cliente_id']);
    $mensaje = "Cliente registrado exitosamente. Ahora puede registrar su mascota.";
}

// ✅ Procesamiento del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $especie = $_POST["especie"];
    $raza = $_POST["raza"];
    $edad = $_POST["edad"];
    $observaciones = $_POST["observaciones"];
    $cliente_id = $_POST["cliente_id"];

    $sql = "INSERT INTO mascotas (nombre, especie, raza, edad, observaciones, cliente_id)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssisi", $nombre, $especie, $raza, $edad, $observaciones, $cliente_id);
    if ($stmt->execute()) {
        $mensaje = "<div class='mensaje' style='color: green;'>Mascota registrada correctamente.</div>";

        // Obtener el id de la mascota recién insertada
        $id_mascota = $conn->insert_id;

        // En lugar de redirigir automáticamente, mostramos un enlace para que el usuario decida
        $mostrar_enlace_venta = true;

    } else {
        $mensaje = "<div class='mensaje' style='color: red;'>Error: " . $stmt->error . "</div>";
        $mostrar_enlace_venta = false;
    }
} else {
    $mostrar_enlace_venta = false;
}
?>

<!-- 🎨 CSS profesional -->
<style>
.formulario-mascota {
  background-color: rgba(236, 137, 98, 0.95);
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 0 15px rgba(0,0,0,0.25);
  max-width: 600px;
  margin: 30px auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #000000ff;
  backdrop-filter: blur(10px);
}

.formulario-mascota h3 {
  text-align: center;
  color: #000000ff;
  margin-bottom: 20px;
  font-weight: 700;
  text-shadow: 1px 1px 2px #fff;
}

.formulario-mascota label {
  display: block;
  margin-top: 15px;
  font-weight: 600;
  color: #000000ff;
}

.formulario-mascota input,
.formulario-mascota textarea,
.formulario-mascota select {
  width: 100%;
  padding: 10px;
  margin-top: 5px;
  border: 2px solid #000000ff;
  border-radius: 10px;
  font-size: 16px;
  background: #fff;
  color: #333;
  transition: border-color 0.3s ease;
}

.formulario-mascota input:focus,
.formulario-mascota textarea:focus,
.formulario-mascota select:focus {
  border-color: #5b0af0ff;
  outline: none;
  box-shadow: 0 0 8px rgba(91,10,240,0.3);
}

.formulario-mascota button {
  background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
  color: white;
  border: none;
  padding: 12px 20px;
  font-size: 16px;
  border-radius: 10px;
  margin-top: 20px;
  cursor: pointer;
  font-weight: 700;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.formulario-mascota button:hover {
  background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
  transform: translateY(-2px);
  box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

.mensaje {
  text-align: center;
  font-weight: bold;
  margin-bottom: 15px;
  color: #000000ff;
  background: #ffd2d2;
  border: 1px solid #d8000c;
  padding: 12px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(216,0,12,0.3);
}

.enlace-venta {
  display: block;
  width: fit-content;
  margin: 15px auto;
  padding: 12px 20px;
  background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
  color: white;
  text-decoration: none;
  border-radius: 10px;
  font-weight: 700;
  text-align: center;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.enlace-venta:hover {
  background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
  transform: scale(1.05);
  box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

</style>

<!-- 🐾 Formulario HTML -->
<div class="formulario-mascota">
  <h3>Registro de Mascota</h3>
  <?php if ($mensaje): ?>
    <div class="mensaje"><?= $mensaje ?></div>
  <?php endif; ?>
  <form method="POST" action="">
    <label>Nombre de la mascota:</label>
    <input type="text" name="nombre" required>

    <label>Especie:</label>
    <input type="text" name="especie" required>

    <label>Raza:</label>
    <input type="text" name="raza">

    <label>Edad:</label>
    <input type="number" name="edad" min="0">

    <label>Observaciones:</label>
    <textarea name="observaciones" rows="3"></textarea>

    <label>Dueño (cliente):</label>
    <select name="cliente_id" required>
      <option value="">Seleccione un cliente</option>
      <?php
      $consulta = mysqli_query($conn, "SELECT id_cliente, nombre FROM cliente");
      while ($cliente = mysqli_fetch_assoc($consulta)) {
          $selected = ($cliente['id_cliente'] == $cliente_id_seleccionado) ? "selected" : "";
          echo "<option value='{$cliente['id_cliente']}' $selected>{$cliente['nombre']}</option>";
      }
      ?>
    </select>

    <button type="submit">Registrar Mascota</button>
  </form>

  <?php if ($mostrar_enlace_venta): ?>
    <a class="enlace-venta" href="../../VENTAS/registrar_venta.php?mascota_id=<?= $id_mascota ?>&cliente_id=<?= $cliente_id ?>">Registrar Venta para esta Mascota</a>
  <?php endif; ?>

  <a class="enlace-venta" href="../../menu.php">Volver al Menú Principal</a>
</div>
