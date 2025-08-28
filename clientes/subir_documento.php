 <?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

$id_cliente = isset($_GET['id_cliente']) ? (int)$_GET['id_cliente'] : 0;
$tipo = $_GET['tipo'] ?? '';
$tipos_validos = ['factura', 'declaracion', 'pago', 'reporte', 'constancia'];

if (!$id_cliente || !in_array($tipo, $tipos_validos)) {
    echo "<p>❌ Parámetros inválidos.</p>";
    echo '<a href="index.php">Volver</a>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir <?= ucfirst($tipo) ?></title>
</head>
<body>

<h2>Subir <?= ucfirst($tipo) ?> para Cliente ID <?= htmlspecialchars($id_cliente) ?></h2>

<form action="procesar_subida.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id_cliente" value="<?= $id_cliente ?>">
    <input type="hidden" name="tipo" value="<?= $tipo ?>">

    <label for="documento">Archivo:</label>
    <input type="file" name="documento" id="documento" required>

    <br><br>
    <label for="descripcion">Descripción (opcional):</label><br>
    <textarea name="descripcion" id="descripcion" rows="3"></textarea>

    <br><br>
    <button type="submit">Subir <?= ucfirst($tipo) ?></button>
</form>

<p><a href="index.php">Volver</a></p>

</body>
</html>