<?php
session_start();
if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit;
}
// Obtener datos de sesión
$nombre = isset($_SESSION["nombre_usuario"]) ? $_SESSION["nombre_usuario"] : "Usuario";
$rol = isset($_SESSION["rol"]) ? $_SESSION["rol"] : "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Menú Principal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
  background: linear-gradient(135deg, #ec8962 0%, #ff0000 100%);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  margin: 0;
  padding: 0;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  color: #000000ff;
}

header {
  background-color: rgba(236, 137, 98, 0.95);
  padding: 25px 40px;
  width: 100%;
  text-align: center;
  box-shadow: 0 0 15px rgba(0,0,0,0.3);
  border-bottom-left-radius: 30px;
  border-bottom-right-radius: 30px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #000000ff;
  margin-bottom: 40px;
  position: relative;
  backdrop-filter: blur(10px);
}

header h2 {
  font-size: 32px;
  color: #000000ff;
  margin-bottom: 8px;
  font-weight: 700;
  text-shadow: 1px 1px 2px #fff;
}

header h3 {
  font-size: 20px;
  color: #333;
  font-weight: 600;
  font-style: italic;
}

.menu {
  display: flex;
  justify-content: center;
  gap: 25px;
  background-color: rgba(236, 137, 98, 0.95);
  padding: 20px 40px;
  border-radius: 30px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.15);
  flex-wrap: wrap;
  margin-bottom: 40px;
  width: 90%;
  max-width: 900px;
  backdrop-filter: blur(10px);
}

.menu a, .menu button {
  background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
  color: white;
  border: none;
  padding: 14px 28px;
  font-size: 18px;
  border-radius: 30px;
  transition: background 0.4s ease, transform 0.3s ease;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  cursor: pointer;
  user-select: none;
  text-decoration: none;
  text-align: center;
}

.menu a:hover, .menu button:hover {
  background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
  transform: scale(1.1);
  box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
  color: white;
}

.btn-logout {
  position: absolute;
  top: 20px;
  right: 20px;
  padding: 10px 20px;
  font-size: 14px;
  background: linear-gradient(135deg, #5b0af0ff 0%, #ff0000ff 100%);
  color: white;
  border: none;
  border-radius: 30px;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  user-select: none;
  transition: background 0.3s ease;
}

.btn-logout:hover {
  background: linear-gradient(135deg, #050505ff 0%, #f50c0cff 100%);
  box-shadow: 0 6px 15px rgba(255, 0, 0, 0.3);
}

  </style>
</head>
<body>

<header>
  <h2>Bienvenido, <?php echo $nombre; ?></h2>
  <h3>Rol: <?php echo $rol; ?></h3>
  <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
</header>

<div class="menu">
  <?php if ($rol === "administrador"): ?>
    <a href="CLIENTES/registrar.php"><i class="fas fa-user"></i> Clientes</a>
    <a href="CLIENTES/MASCOTAS/registrar.php"><i class="fas fa-dog"></i> Mascotas</a>
    <a href="VENTAS/registrar_venta.php"><i class="fas fa-shopping-cart"></i> Ventas</a>
    <a href="VENTAS/USUARIOS/crud_usuarios.php"><i class="fas fa-users-cog"></i> Usuarios</a>
    <a href="VENTAS/servicios.php"><i class="fas fa-concierge-bell"></i> Servicios</a>
    <a href="VENTAS/productos.php"><i class="fas fa-shopping-bag"></i> Productos</a>
    <a href="VENTAS/stock.php"><i class="fas fa-boxes"></i> Stock</a>
  <?php elseif ($rol === "vendedor"): ?>
    <button data-id="clientes"><i class="fas fa-user"></i> Clientes</button>
    <button data-id="mascotas"><i class="fas fa-dog"></i> Mascotas</button>
    <button data-id="ventas"><i class="fas fa-shopping-cart"></i> Ventas</button>
  <?php endif; ?>
</div>

<!-- Para el rol vendedor mantenemos la funcionalidad actual -->
<?php if ($rol === "vendedor"): ?>

  <!-- Módulo 1: Clientes -->
  <div id="clientes" class="formulario" style="display:none;">
    <h3>Módulo de Clientes</h3>
    <?php include("CLIENTES/registrar.php"); ?>
    <a class="btn" href="CLIENTES/listar.php">Gestión de Clientes</a>
    <a class="btn" href="CLIENTES/reporte.php">Reporte por Nacionalidad</a>
  </div>

  <!-- Módulo 2: Mascotas -->
  <div id="mascotas" class="formulario" style="display:none;">
    <h3>Módulo de Mascotas</h3>
    <?php include("CLIENTES/MASCOTAS/registrar.php"); ?>
  </div>

  <!-- Módulo 4: Ventas -->
  <div id="ventas" class="formulario" style="display:none;">
    <h3>Registrar Venta</h3>
    <?php include("VENTAS/registrar_venta.php"); ?>
  </div>

  <script>
    function mostrar(id) {
      const secciones = document.querySelectorAll('.formulario');
      secciones.forEach(sec => sec.style.display = 'none');
      const activo = document.getElementById(id);
      if (activo) {
        activo.style.display = 'block';
      }
    }

    document.addEventListener("DOMContentLoaded", () => {
      document.querySelectorAll(".menu button").forEach(btn => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-id");
          if (id) {
            mostrar(id);
          }
        });
      });
    });
  </script>
<?php endif; ?>

</body>
</html>
