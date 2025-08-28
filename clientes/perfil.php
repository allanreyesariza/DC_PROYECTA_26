 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/verificar_sesion.php';
include '../includes/header.php';

// Solo para admin, contador o auxiliar
$rol = $_SESSION['usuario_tipo'];
if (!in_array($rol, ['admin', 'contador', 'auxiliar'])) {
    header('Location: ../dashboard.php');
    exit;
}

try {
    $stmt = $conn->query("SELECT c.id, u.nombre, u.email, c.rfc, c.telefono_principal, 
                                 c.direccion_fiscal, c.fecha_alta
                          FROM clientes c
                          JOIN usuarios u ON c.id_usuario = u.id
                          ORDER BY c.fecha_alta DESC");
    $clientes = $stmt->fetch_all(MYSQLI_ASSOC);
} catch (Exception $e) {
    echo "<p>Error al obtener clientes: " . $e->getMessage() . "</p>";
    include '../includes/footer.php';
    exit;
}
?>


<div class="container">
    <h2>Información de Clientes</h2>

    <?php if (count($clientes) === 0): ?>
        <p>No hay clientes registrados aún.</p>
    <?php else: ?>
        <table class="tabla-clientes">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>RFC</th>
                    <th>Teléfono</th>
                    <th>Dirección Fiscal</th>
                    <th>Fecha de Alta</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                        <td><?= htmlspecialchars($cliente['email']) ?></td>
                        <td><?= htmlspecialchars($cliente['rfc']) ?></td>
                        <td><?= htmlspecialchars($cliente['telefono_principal']) ?></td>
                        <td><?= htmlspecialchars($cliente['direccion_fiscal']) ?></td>
                        <td><?= htmlspecialchars($cliente['fecha_alta']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="volver-panel">
    <a href="/panel_clientes.php" class="btn-volver">← Volver al Panel de Clientes</a>
</div>

<?php include '../includes/footer.php'; ?>