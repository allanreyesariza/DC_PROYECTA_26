 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/verificar_sesion.php';

$usuario_id = $_SESSION['usuario_id'];
$tipo_usuario = $_SESSION['usuario_tipo'];

try {
    if ($tipo_usuario === 'admin') {
        $stmt = $conn->prepare("SELECT nombre, email FROM usuarios WHERE id = ?");
    } else {
        $stmt = $conn->prepare("SELECT u.nombre, u.email, c.rfc, c.telefono_principal, c.direccion_fiscal
                                FROM usuarios u
                                JOIN clientes c ON u.id = c.usuario_id
                                WHERE u.id = ?");
    }

    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    if (!$usuario) {
        throw new Exception("Usuario no encontrado");
    }
} catch (Exception $e) {
    $_SESSION['error_perfil'] = $e->getMessage();
    header("Location: ../dashboard.php");
    exit;
}
?>

<?php include_once '../includes/header.php'; ?>

<div class="container">
    <h2>Mi Perfil</h2>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert success"><?= $_SESSION['mensaje'] ?></div>
        <?php unset($_SESSION['mensaje']); ?>
    <?php endif; ?>

    <p><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></p>

    <?php if ($tipo_usuario === 'cliente'): ?>
        <p><strong>RFC:</strong> <?= htmlspecialchars($usuario['rfc']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($usuario['telefono_principal']) ?></p>
        <p><strong>Dirección Fiscal:</strong> <?= nl2br(htmlspecialchars($usuario['direccion_fiscal'])) ?></p>
    <?php endif; ?>

    <a href="editar.php" class="btn">Editar Perfil</a>
    <a href="../dashboard.php" class="btn cancelar">Volver</a>
</div>

<?php include_once '../includes/footer.php'; ?>