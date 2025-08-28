 <?php
/*include 'includes/conexion.php';

$nombre = 'Nombre del usuario';
$email = 'contador@correo.com';
$password_plano = '123456';
$tipo = 'cliente'; 
$telefono = '555-000-1111';
$activo = 1;

$password_hash = password_hash($password_plano, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password, tipo, telefono, activo) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $nombre, $email, $password_hash, $tipo, $telefono, $activo);

if ($stmt->execute()) {
    echo " Usuario creado.";
} else {
    echo " Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>