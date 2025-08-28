 <?php
session_start();
require_once '../includes/conexion.php';
require_once '../includes/verificar_sesion.php';

// Mostrar errores durante desarrollo (puedes quitar estas líneas en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Obtener datos del usuario
$usuario_id = $_SESSION['usuario_id'];
$tipo_usuario = $_SESSION['usuario_tipo'];

try {
    if ($tipo_usuario === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
    } else {
        $stmt = $conn->prepare("SELECT u.*, c.rfc, c.telefono_principal, c.direccion_fiscal 
                                FROM usuarios u
                                JOIN clientes c ON u.id = c.usuario_id
                                WHERE u.id = ?");
    }

    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();

    if (!$usuario) {
        throw new Exception("Usuario no encontrado.");
    }
} catch (Exception $e) {
    $_SESSION['error_perfil'] = $e->getMessage();
    header("Location: ../dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .container {
            width: 60%;
            margin: 40px auto;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .btn {
            padding: 12px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            margin-right: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn.cancelar {
            background-color: #6c757d;
        }
        .alert {
            padding: 10px;
            color: white;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert.error {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Perfil</h1>

        <?php if (isset($_SESSION['error_perfil'])): ?>
            <div class="alert error"><?= $_SESSION['error_perfil'] ?></div>
            <?php unset($_SESSION['error_perfil']); ?>
        <?php endif; ?>

        <form action="actualizar.php" method="POST">
            <!-- Nombre -->
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
            </div>

            <!-- Email -->
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
            </div>

            <!-- Si el usuario es cliente, mostrar campos extra -->
            <?php if ($tipo_usuario === 'cliente'): ?>
                <div class="form-group">
                    <label>RFC:</label>
                    <input type="text" name="rfc" value="<?= htmlspecialchars($usuario['rfc']) ?>"
                           pattern="^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$" required>
                </div>

                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="tel" name="telefono" value="<?= htmlspecialchars($usuario['telefono_principal']) ?>"
                           pattern="[0-9]{10,15}" required>
                </div>

                <div class="form-group">
                    <label>Dirección Fiscal:</label>
                    <textarea name="direccion" rows="3"><?= htmlspecialchars($usuario['direccion_fiscal']) ?></textarea>
                </div>
            <?php endif; ?>

            <!-- Contraseña nueva -->
            <div class="form-group">
                <label>Nueva Contraseña (opcional):</label>
                <input type="password" name="nueva_password">
            </div>

            <div class="form-group">
                <label>Confirmar Nueva Contraseña:</label>
                <input type="password" name="confirmar_password">
            </div>

            <!-- Contraseña actual -->
            <div class="form-group">
                <label>Contraseña Actual (obligatoria para guardar cambios):</label>
                <input type="password" name="password_actual" required>
            </div>

            <button type="submit" class="btn">Actualizar Perfil</button>
            <a href="../dashboard.php" class="btn cancelar">Cancelar</a>
        </form>
    </div>
</body>
</html>