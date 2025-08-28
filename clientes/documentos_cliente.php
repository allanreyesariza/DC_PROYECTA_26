 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/permisos.php';
verificar_rol(['admin', 'contador', 'auxiliar']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ ID de cliente no válido.");
}

$id_cliente = (int) $_GET['id'];

// Obtener info del cliente
$stmt = $conn->prepare("SELECT nombre_legal FROM clientes WHERE id = ?");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("❌ Cliente no encontrado.");
}
$cliente = $resultado->fetch_assoc();
$stmt->close();

// Obtener documentos del cliente
$stmt = $conn->prepare("SELECT * FROM documentos WHERE id_cliente = ? ORDER BY fecha_creacion DESC");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$documentos = $stmt->get_result();

$documentos_por_tipo = [];

while ($doc = $documentos->fetch_assoc()) {
    $documentos_por_tipo[$doc['tipo']][] = $doc;
}
$stmt->close();
?>

<?php include '../includes/header.php'; ?>

<h2>Documentos del Cliente: <?= htmlspecialchars($cliente['nombre_legal']) ?></h2>
<a href="index.php">← Volver a la lista de clientes</a>

<?php if (empty($documentos_por_tipo)): ?>
    <p>No se encontraron documentos para este cliente.</p>
<?php else: ?>
    <?php foreach ($documentos_por_tipo as $tipo => $docs): ?>
        <h3><?= ucfirst($tipo) ?></h3>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Archivo</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($docs as $doc): ?>
                <tr>
                    <td><?= htmlspecialchars($doc['nombre_archivo']) ?></td>
                    <td><?= htmlspecialchars($doc['descripcion']) ?></td>
                    <td><?= $doc['fecha_creacion'] ?></td>
                    <td>
                        <a href="<?= htmlspecialchars($doc['ruta_almacenamiento']) ?>" target="_blank">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endforeach; ?>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>