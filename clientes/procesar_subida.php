 <?php
session_start();
require_once '../includes/conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit;
}

// Validar datos del formulario
$id_cliente = isset($_POST['id_cliente']) ? (int)$_POST['id_cliente'] : 0;
$tipo = $_POST['tipo'] ?? '';
$descripcion = trim($_POST['descripcion'] ?? '');

$tipos_validos = ['factura', 'declaracion', 'pago', 'reporte', 'constancia'];
$errores = [];

if (!$id_cliente || !in_array($tipo, $tipos_validos)) {
    die("⚠️ ID de cliente o tipo de documento inválido.");
}

// Validar si se ha subidoun archivo
if (!isset($_FILES['documento']) || $_FILES['documento']['error'] !== UPLOAD_ERR_OK) {
    die("⚠️ Error al subir el archivo.");
}

// Validar cliente existente
$stmt = $conn->prepare("SELECT id FROM clientes WHERE id = ? AND activo = 1");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("⚠️ Cliente no encontrado o inactivo.");
}
$stmt->close();

// Procesar archivo
$archivo = $_FILES['documento'];
$nombre_archivo = basename($archivo['name']);
$nombre_final = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9_.-]/", "_", $nombre_archivo);
$directorio_destino = "../documentos/$tipo/";

if (!file_exists($directorio_destino)) {
    mkdir($directorio_destino, 0777, true);
}

$ruta_completa = $directorio_destino . $nombre_final;

// Mover archivo
if (!move_uploaded_file($archivo['tmp_name'], $ruta_completa)) {
    die(" No se pudo mover el archivo al directorio destino.");
}

// Guardar en base de datos
$stmt = $conn->prepare("INSERT INTO documentos (id_cliente, tipo, nombre_archivo, ruta_almacenamiento, fecha_creacion, descripcion)
VALUES (?, ?, ?, ?, CURDATE(), ?)");
$stmt->bind_param("issss", $id_cliente, $tipo, $nombre_archivo, $ruta_completa, $descripcion);

if ($stmt->execute()) {
    echo "<p>✅ Documento subido correctamente.</p>";
    echo "<a href='index.php'>Volver a la lista de clientes</a>";
} else {
    echo "<p>❌ Error al guardar en la base de datos: " . $stmt->error . "</p>";
}

$stmt->close();
$conn->close();
?>