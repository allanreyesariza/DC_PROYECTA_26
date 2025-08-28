 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/verificar_sesion.php';

$usuario_id = $_SESSION['usuario_id'];
$tipo_usuario = $_SESSION['usuario_tipo'];

$nombre = $_POST['nombre'] ?? '';
$email = $_POST['email'] ?? '';
$password_actual = $_POST['password_actual'] ?? '';
$nueva_password = $_POST['nueva_password'] ?? '';
$confirmar_password = $_POST['confirmar_password'] ?? '';

try {
    // Verificar contraseña actual
    $query = "SELECT password FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $stmt->bind_result($password_hash);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($password_actual, $password_hash)) {
        throw new Exception("La contraseña actual es incorrecta.");
    }

    // Actualizar datos del usuario
    if (!empty($nueva_password)) {
        if ($nueva_password !== $confirmar_password) {
            throw new Exception("Las contraseñas no coinciden.");
        }
        $nuevo_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre = ?, email = ?, password = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $nombre, $email, $nuevo_hash, $usuario_id);
    } else {
        $sql = "UPDATE usuarios SET nombre = ?, email = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $nombre, $email, $usuario_id);
    }

    $stmt->execute();
    $stmt->close();

    // Si es cliente, actualizar info adicional
    if ($tipo_usuario === 'cliente') {
        $rfc = $_POST['rfc'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $direccion = $_POST['direccion'] ?? '';

        $sql = "UPDATE clientes SET rfc = ?, telefono_principal = ?, direccion_fiscal = ? WHERE usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $rfc, $telefono, $direccion, $usuario_id);
        $stmt->execute();
        $stmt->close();
    }

    $_SESSION['mensaje'] = "Perfil actualizado correctamente.";
    header("Location: ver.php");
    exit;

} catch (Exception $e) {
    $_SESSION['error_perfil'] = $e->getMessage();
    header("Location: editar.php");
    exit;
}