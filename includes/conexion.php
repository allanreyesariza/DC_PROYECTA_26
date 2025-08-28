 <?php
// conexion.php

$servername = "sql300.infinityfree.com";
$username   = "if0_38889616";
$password   = "N0d3M5zpwENb2E"; // ← considera mover a config.php
$database   = "if0_38889616_despacho_contable";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error); // No mostrar al usuario
    die("Error al conectar con la base de datos. Intenta más tarde.");
}
?>