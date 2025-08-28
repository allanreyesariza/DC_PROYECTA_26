 <?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../includes/conexion.php';
include '../includes/permisos.php';
verificar_rol(['admin', 'contador']); // roles que solo pueden activar 

// Validar parámetro id
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Verificar que el cliente existe y está inactivo
    $stmt = $conn->prepare("SELECT id FROM clientes WHERE id = ? AND activo = 0");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        // Reactivar cliente
        $stmt = $conn->prepare("UPDATE clientes SET activo = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header('Location: inactivos.php?mensaje=Cliente reactivado correctamente');
            exit();
        } else {
            header('Location: inactivos.php?error=Error al reactivar cliente');
            exit();
        }
    } else {
        header('Location: inactivos.php?error=Cliente no encontrado o ya está activo');
        exit();
    }
} else {
    header('Location: inactivos.php?error=ID inválido');
    exit();
}