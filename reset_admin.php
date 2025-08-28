 
<?php
require_once 'includes/conexion.php';
/*
// Contraseña nueva (en texto plano)
$nueva_password = '123456';

// Generar hash seguro
$hash = password_hash($nueva_password, PASSWORD_DEFAULT);

// Actualizar en la base de datos
$stmt = $conn->prepare("UPDATE usuarios SET password = ?, activo = 1 WHERE email = 'admin@correo.com'");
$stmt->bind_param("s", $hash);

if ($stmt->execute()) {
    echo "✅ Contraseña del administrador restablecida correctamente.";
} else {
    echo "❌ Error al restablecer contraseña: " . $stmt->error;
}
/