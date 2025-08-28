 <?php
session_start();
require_once '../includes/verificar_sesion.php';
require_once '../includes/permisos.php';
verificar_rol(['admin', 'contador']); // Solo estos roles pueden eliminar

require_once '../includes/conexion.php';
require_once '../includes/header.php';

$mensaje = '';

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $mensaje = "ID de cliente no especificado o inválido.";
} else {
    $id = intval($_GET['id']);

    // Verificar que el cliente exista y esté activo
    $stmt = $conn->prepare("SELECT id FROM clientes WHERE id = ? AND activo = 1 LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $mensaje = "Cliente no encontrado o ya inactivo.";
    } else {
        // Baja lógica
        $update = $conn->prepare("UPDATE clientes SET activo = 0 WHERE id = ?");
        $update->bind_param("i", $id);

        if ($update->execute()) {
            $mensaje = "Cliente eliminado exitosamente (baja lógica).";
        } else {
            $mensaje = "Error al eliminar cliente: " . $conn->error;
        }
    }
}
?>

<h2>Eliminar Cliente</h2>
<p><?= htmlspecialchars($mensaje) ?></p>
<a href="index.php">Volver a la lista</a>

<?php include '../includes/footer.php'; ?>