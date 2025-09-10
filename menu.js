function mostrar(id) {
  console.log("mostrar() llamada con id:", id);
  const secciones = document.querySelectorAll('.formulario');
  secciones.forEach(sec => sec.style.display = 'none');
  const activo = document.getElementById(id);
  if (activo) {
    activo.style.display = 'block';
  }
}

// Exponer la función globalmente
window.mostrar = mostrar;
