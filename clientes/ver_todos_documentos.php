 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/permisos.php';
require_once '../includes/header.php';

verificar_rol(['admin', 'contador', 'auxiliar']);
$tipo = $_GET['tipo'] ?? '';
$id_cliente = $_GET['cliente'] ?? '';

?>

<h2>Todos los documentos subidos</h2>

<form method="GET" action="ver_todos_documentos.php" style="margin-bottom: 20px;">
    <label for="cliente">Cliente:</label>
    <select name="cliente" id="cliente">
        <option value="">-- Todos --</option>
        <?php
        $clientes = $conn->query("SELECT id, nombre_legal FROM clientes WHERE activo = 1 ORDER BY nombre_legal");
        while ($cli = $clientes->fetch_assoc()):
        ?>
            <option value="<?= $cli['id'] ?>" <?= ($cli['id'] == $id_cliente) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cli['nombre_legal']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="tipo">Tipo de documento:</label>
    <select name="tipo" id="tipo">
        <option value="">-- Todos --</option>
        <?php
        $tipos = ['factura', 'declaracion', 'pago', 'reporte', 'constancia'];
        foreach ($tipos as $t):
        ?>
            <option value="<?= $t ?>" <?= ($t == $tipo) ? 'selected' : '' ?>>
                <?= ucfirst($t) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filtrar</button>
</form>


<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>Cliente</th>
            <th>RFC</th>
            <th>Tipo</th>
            <th>Nombre del archivo</th>
            <th>Descripción</th>
            <th>Fecha</th>
            <th>Ver</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $where = [];
$params = [];
$types = '';

if (!empty($id_cliente)) {
    $where[] = 'd.id_cliente = ?';
    $params[] = $id_cliente;
    $types .= 'i';
}

if (!empty($tipo)) {
    $where[] = 'd.tipo = ?';
    $params[] = $tipo;
    $types .= 's';
}

$sql = "SELECT d.*, c.nombre_legal, c.rfc 
        FROM documentos d 
        JOIN clientes c ON d.id_cliente = c.id";

if ($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY d.fecha_creacion DESC";

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();


        if ($result->num_rows > 0):
            while ($doc = $result->fetch_assoc()):
        ?>
                <tr>
                    <td><?= htmlspecialchars($doc['nombre_legal']) ?></td>
                    <td><?= htmlspecialchars($doc['rfc']) ?></td>
                    <td><?= ucfirst($doc['tipo']) ?></td>
                    <td><?= htmlspecialchars($doc['nombre_archivo']) ?></td>
                    <td><?= htmlspecialchars($doc['descripcion']) ?></td>
                    <td><?= htmlspecialchars($doc['fecha_creacion']) ?></td>
                    <td><a href="<?= htmlspecialchars($doc['ruta_almacenamiento']) ?>" target="_blank">📄 Abrir</a></td>
                </tr>
        <?php
            endwhile;
        else:
            echo '<tr><td colspan="7">No hay documentos registrados.</td></tr>';
        endif;
        ?>
    </tbody>
</table>

<p><a href="../dashboard.php">← Volver al dashboard</a></p>

<?php include '../includes/footer.php'; ?>