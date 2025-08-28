 <?php
// Inicia la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verifica si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

// Conexión a la base de datos
if (!isset($conn)) {
    require_once 'conexion.php';
}

// Validar usuario existente y activo
try {
    $usuario_id = intval($_SESSION['usuario_id']);

    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE id = ? AND activo = 1");
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si no hay resultados, se destruye sesión y redirige
    if ($result->num_rows === 0) {
        session_destroy();
        header('Location: ../login.php?error=cuenta_inactiva');
        exit;
    }

} catch (Exception $e) {
    error_log("Error al verificar sesión: " . $e->getMessage());
    session_destroy();
    header('Location: ../login.php?error=error_sistema');
    exit;
}