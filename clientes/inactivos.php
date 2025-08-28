 <?php
session_start();
require_once '../includes/verificar_sesion.php';
require_once '../includes/permisos.php';
verificar_rol(['admin', 'contador']);

require_once '../includes/conexion.php';
require_once '../includes/header.php';

// Obtener clientes inactivos
$stmt = $conn->prepare("SELECT id, nombre_legal, rfc, email_facturacion, telefono_principal FROM clientes WHERE activo = 0 ORDER BY nombre_legal ASC");
$stmt->execute();
$resultado = $stmt->get_result();
?>

<h2>Clientes Inactivos</h2>
<p>Lista de clientes desactivados.</p>

<a href="index.php">Volver a clientes activos</a>

<?php if ($resultado->num_rows > 0): ?>
<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>RFC</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $resultado->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['nombre_legal']) ?></td>
            <td><?= htmlspecialchars($row['rfc']) ?></td>
            <td><?= htmlspecialchars($row['email_facturacion']) ?></td>
            <td><?= htmlspecialchars($row['telefono_principal']) ?></td>
            <td>
                <a href="reactivar.php?id=<?= $row['id'] ?>">Reactivar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
    <p>No hay clientes inactivos.</p>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>