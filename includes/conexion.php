 <?php
// conexion.php

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "despacho_contable";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar conexión
if ($conn->connect_error) {
    error_log("Error de conexión: " . $conn->connect_error); // No mostrar al usuario
    die("Error al conectar con la base de datos. Intenta más tarde.");
}
?>