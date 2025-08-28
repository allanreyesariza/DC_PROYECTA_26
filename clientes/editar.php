 <?php
session_start();
require_once '../includes/verificar_sesion.php';
require_once '../includes/permisos.php';
verificar_rol(['admin', 'contador']);

require_once '../includes/conexion.php';
require_once '../includes/header.php';

$mensaje = '';
$errores = [];

// Validar que venga el ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>ID de cliente no válido.</p>";
    echo '<a href="index.php">Volver</a>';
    exit;
}

$id = intval($_GET['id']);

// Obtener datos actuales del cliente
$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    echo "<p>Cliente no encontrado.</p>";
    echo '<a href="index.php">Volver</a>';
    exit;
}

$cliente = $resultado->fetch_assoc();

// actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_legal = trim($_POST['nombre_legal']);
    $rfc = strtoupper(trim($_POST['rfc']));
    $regimen = $_POST['regimen'];
    $email_facturacion = trim($_POST['email_facturacion']);
    $telefono_principal = preg_replace('/[^0-9]/', '', $_POST['telefono_principal']);
    $direccion_fiscal = trim($_POST['direccion_fiscal']);

    // Validaciones básicas
    if (empty($nombre_legal)) $errores[] = "El nombre es obligatorio.";
    if (!filter_var($email_facturacion, FILTER_VALIDATE_EMAIL)) $errores[] = "Email inválido.";
    if (!preg_match('/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/', $rfc)) $errores[] = "RFC inválido.";
    if (strlen($telefono_principal) < 10) $errores[] = "Teléfono demasiado corto.";

    if (empty($errores)) {
        $stmt = $conn->prepare("UPDATE clientes SET nombre_legal = ?, rfc = ?, regimen = ?, email_facturacion = ?, telefono_principal = ?, direccion_fiscal = ? WHERE id = ?");
        $stmt->bind_param("ssssssi", $nombre_legal, $rfc, $regimen, $email_facturacion, $telefono_principal, $direccion_fiscal, $id);

        if ($stmt->execute()) {
            $mensaje = "Cliente actualizado correctamente.";
        } else {
            $errores[] = "Error al actualizar: " . $stmt->error;
        }
    }
}
?>

<h2>Editar Cliente</h2>

<?php if (!empty($mensaje)): ?>
    <p style="color:green;"><?= $mensaje ?></p>
<?php endif; ?>

<?php if (!empty($errores)): ?>
    <ul style="color:red;">
        <?php foreach ($errores as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    <label>Nombre Legal:</label><br>
    <input type="text" name="nombre_legal" value="<?= htmlspecialchars($cliente['nombre_legal']) ?>" required><br><br>

    <label>RFC:</label><br>
    <input type="text" name="rfc" maxlength="13" value="<?= htmlspecialchars($cliente['rfc']) ?>" required><br><br>

    <label>Régimen Fiscal:</label><br>
    <select name="regimen" required>
        <option value="RESICO" <?= $cliente['regimen'] === 'RESICO' ? 'selected' : '' ?>>RESICO</option>
        <option value="GENERAL" <?= $cliente['regimen'] === 'GENERAL' ? 'selected' : '' ?>>General</option>
        <option value="OTRO" <?= $cliente['regimen'] === 'OTRO' ? 'selected' : '' ?>>Otro</option>
    </select><br><br>

    <label>Email Facturación:</label><br>
    <input type="email" name="email_facturacion" value="<?= htmlspecialchars($cliente['email_facturacion']) ?>"><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono_principal" value="<?= htmlspecialchars($cliente['telefono_principal']) ?>"><br><br>

    <label>Dirección Fiscal:</label><br>
    <textarea name="direccion_fiscal" rows="3"><?= htmlspecialchars($cliente['direccion_fiscal']) ?></textarea><br><br>

    <input type="submit" value="Actualizar Cliente">
    <a href="index.php">Cancelar</a>
</form>

<?php include '../includes/footer.php'; ?>