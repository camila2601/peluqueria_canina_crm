<?php
// src/url_helper.php
// Función para generar URLs absolutas válidas para la aplicación

function base_url() {
    // Cambia esta URL base según tu entorno de producción o desarrollo
    return "http://localhost/peluqueria_canina/";
}

function generate_url($path) {
    // Asegura que la URL generada sea válida y absoluta
    return rtrim(base_url(), '/') . '/' . ltrim($path, '/');
}
?>
