 <?php
session_start();
require_once '../includes/verificar_sesion.php';
require_once '../includes/permisos.php';
verificar_rol(['admin', 'contador', 'auxiliar']);

require_once '../includes/conexion.php';
require_once '../includes/header.php';
?>

<h2>Lista de Clientes</h2>

<!-- Formulario de búsqueda -->
<form method="GET" action="">
    <label for="buscar">Buscar cliente:</label>
    <input type="text" name="buscar" id="buscar" placeholder="Nombre o RFC" 
           value="<?= htmlspecialchars($_GET['buscar'] ?? '') ?>">
    <input type="submit" value="Buscar">
</form>

<?php
// Parámetros de paginación
$porPagina = 10; // número de clientes por página
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;
$offset = ($pagina - 1) * $porPagina;

// Variables base
$buscar = $_GET['buscar'] ?? "";
$totalClientes = ['total' => 0];
$result = null;

if (!empty($buscar)) {
    $buscarLike = "%" . $buscar . "%";

    // Contador con filtro
    $stmtTotal = $conn->prepare("SELECT COUNT(*) AS total FROM clientes WHERE activo = 1 AND (nombre_legal LIKE ? OR rfc LIKE ?)");
    $stmtTotal->bind_param("ss", $buscarLike, $buscarLike);
    $stmtTotal->execute();
    $totalClientes = $stmtTotal->get_result()->fetch_assoc();

    // Consulta con límite y desplazamiento
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE activo = 1 AND (nombre_legal LIKE ? OR rfc LIKE ?) LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $buscarLike, $buscarLike, $porPagina, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    // Contador general
    $totalClientes = $conn->query("SELECT COUNT(*) AS total FROM clientes WHERE activo = 1")->fetch_assoc();

    // Consulta con límite y desplazamiento
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE activo = 1 LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $porPagina, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
}

echo "<p>Total de clientes activos: <strong>{$totalClientes['total']}</strong></p>";
?>

<a href='inactivos.php'>Ver clientes inactivos</a> |
<a href='agregar.php'>Agregar nuevo cliente</a>

<!-- Estilos básicos sin frameworks -->
<style>
    table.clientes {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    table.clientes th, table.clientes td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: left;
    }
    table.clientes th {
        background-color: #f0f0f0;
    }
    table.clientes tr:nth-child(even) {
        background-color: #fafafa;
    }
    .acciones a {
        margin-right: 8px;
        text-decoration: none;
        color: #0066cc;
    }
    .acciones a:hover {
        text-decoration: underline;
    }
    .paginacion {
        margin-top: 15px;
        text-align: center;
    }
    .paginacion a, .paginacion span {
        display: inline-block;
        padding: 6px 10px;
        margin: 0 3px;
        border: 1px solid #ccc;
        border-radius: 4px;
        text-decoration: none;
        color: #333;
    }
    .paginacion a:hover {
        background-color: #eee;
    }
    .paginacion .actual {
        background-color: #0066cc;
        color: white;
        font-weight: bold;
    }
</style>

<table class="clientes">
    <tr>
        <th>Nombre</th>
        <th>RFC</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id_cliente = $row['id'];

        echo "<tr>
            <td>{$row['nombre_legal']}</td>
            <td>{$row['rfc']}</td>
            <td>{$row['email_facturacion']}</td>
            <td>{$row['telefono_principal']}</td>
            <td class='acciones'>
                <a href='subir_documento.php?id_cliente={$id_cliente}&tipo=declaracion'>Subir Declaración</a>
                <a href='subir_documento.php?id_cliente={$id_cliente}&tipo=factura'>Subir Factura</a>
                <a href='editar.php?id={$id_cliente}'>Editar</a>
                <a href='eliminar.php?id={$id_cliente}' onclick=\"return confirm('¿Seguro que deseas eliminar este cliente?');\">Eliminar</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No se encontraron clientes.</td></tr>";
}
?>
</table>

<?php
// Paginación
$totalPaginas = ceil($totalClientes['total'] / $porPagina);
if ($totalPaginas > 1): ?>
<div class="paginacion">
    <?php if ($pagina > 1): ?>
        <a href="?pagina=<?= $pagina - 1 ?>&buscar=<?= urlencode($buscar) ?>">&laquo; Anterior</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
        <?php if ($i == $pagina): ?>
            <span class="actual"><?= $i ?></span>
        <?php else: ?>
            <a href="?pagina=<?= $i ?>&buscar=<?= urlencode($buscar) ?>"><?= $i ?></a>
        <?php endif; ?>
    <?php endfor; ?>

    <?php if ($pagina < $totalPaginas): ?>
        <a href="?pagina=<?= $pagina + 1 ?>&buscar=<?= urlencode($buscar) ?>">Siguiente &raquo;</a>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>