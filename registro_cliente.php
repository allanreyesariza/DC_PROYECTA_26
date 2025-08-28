 <?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

include 'includes/conexion.php';

// Mostrar errores solo en desarrollo
if ($_SERVER['SERVER_NAME'] === 'localhost') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

$errores = [];
$valores = [
    'nombre' => '',
    'email_facturacion' => '',
    'rfc' => '',
    'telefono' => '',
    'direccion_fiscal' => '',
    'password' => '',
    'confirm_password' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valores = [
        'nombre' => trim($_POST['nombre'] ?? ''),
        'email_facturacion' => filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL),
        'rfc' => strtoupper(trim($_POST['rfc'] ?? '')),
        'telefono' => preg_replace('/[^0-9]/', '', $_POST['telefono'] ?? ''),
        'direccion_fiscal' => trim($_POST['direccion'] ?? ''),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? ''
    ];

    // Validaciones
    if (!preg_match('/^[A-Za-zÁÉÍÓÚÑáéíóúñ\s]{15,40}$/u', $valores['nombre'])) {
        $errores['nombre'] = 'El nombre debe contener solo letras y tener entre 15 y 40 caracteres';
    }

    if (!preg_match('/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', $valores['email_facturacion'])) {
        $errores['email_facturacion'] = 'El correo debe tener un dominio válido (ej. usuario@dominio.com)';
    }

    if (!preg_match('/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/', $valores['rfc'])) {
        $errores['rfc'] = 'RFC inválido';
    }

    if (!preg_match('/^[0-9]{10,15}$/', $valores['telefono'])) {
        $errores['telefono'] = 'El teléfono debe tener entre 10 y 15 dígitos';
    }

    if (strlen($valores['password']) < 8) {
        $errores['password'] = 'La contraseña debe tener al menos 8 caracteres';
    }

    if ($valores['password'] !== $valores['confirm_password']) {
        $errores['confirm_password'] = 'Las contraseñas no coinciden';
    }

    if (empty($errores)) {
        try {
            $conn->begin_transaction();

            // Verificación duplicados
            $stmt = $conn->prepare("SELECT email_facturacion, rfc FROM clientes WHERE email_facturacion = ? OR rfc = ? LIMIT 1");
            $stmt->bind_param("ss", $valores['email_facturacion'], $valores['rfc']);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if (strtolower($row['email_facturacion']) === strtolower($valores['email_facturacion'])) {
                    $errores['email_facturacion'] = 'Este email ya está registrado';
                }
                if ($row['rfc'] === $valores['rfc']) {
                    $errores['rfc'] = 'Este RFC ya está registrado';
                }
            }
            $stmt->close();

            if (empty($errores)) {
                $password_hash = password_hash($valores['password'], PASSWORD_DEFAULT);

                $stmt = $conn->prepare("INSERT INTO clientes 
                    (nombre_legal, email_facturacion, rfc, telefono_principal, direccion_fiscal, password_hash, fecha_registro) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())");

                $stmt->bind_param("ssssss",
                    $valores['nombre'],
                    $valores['email_facturacion'],
                    $valores['rfc'],
                    $valores['telefono'],
                    $valores['direccion_fiscal'],
                    $password_hash
                );

                if ($stmt->execute()) {
                    $conn->commit();
                    $stmt->close();
                    $_SESSION['registro_exitoso'] = true;
                    header('Location: registro_exitoso.php');
                    exit;
                } else {
                    throw new Exception("Error al insertar: " . $stmt->error);
                }
            } else {
                $conn->rollback();
            }
        } catch (Exception $e) {
            $conn->rollback();
            $errores['general'] = 'Error en el registro. Intente más tarde.';
            error_log("Error en registro: " . $e->getMessage());
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente</title>
    <link rel="stylesheet" href="css/estilos.css?v=1.3">
    <style>
        .registro-container {
            max-width: 600px;
            margin: 30px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .registro-title {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .error-message {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
        }

        .btn-registro {
            width: 100%;
            padding: 12px;
            background-color: #2ecc71;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-registro:hover {
            background-color: #27ae60;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="registro-container">
        <h1 class="registro-title">Registro de Nuevo Cliente</h1>

        <?php if (!empty($errores['general'])): ?>
            <div class="alert error"><?php echo $errores['general']; ?></div>
        <?php endif; ?>

        <form method="POST" action="registro_cliente.php">
            <div class="form-group">
                <label for="nombre">Nombre Legal</label>
                <input type="text" id="nombre" name="nombre" class="form-control"
                       value="<?php echo htmlspecialchars($valores['nombre']); ?>"
                    pattern="^[A-Za-zÁÉÍÓÚÑáéíóúñ\s]{15,40}$"
                    maxlength="40"
                    title="Solo letras, entre 15 y 40 caracteres. No se permiten números ni símbolos."
                    required>
                <?php if (!empty($errores['nombre'])): ?>
                <span class="error-message"><?php echo $errores['nombre']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" class="form-control"
                    value="<?php echo htmlspecialchars($valores['email_facturacion']); ?>"
                    maxlength="100"
                    title="Ingresa un correo electrónico válido (ej. usuario@dominio.com)"
                    required>
                <?php if (!empty($errores['email_facturacion'])): ?>
                <span class="error-message"><?php echo $errores['email_facturacion']; ?></span>
                <?php endif; ?>
            </div>


            <div class="form-group">
                <label for="rfc">RFC</label>
                <input type="text" id="rfc" name="rfc" class="form-control"
                       value="<?php echo htmlspecialchars($valores['rfc']); ?>"
                       pattern="^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$"
                       title="Formato de RFC inválido" required>
                <?php if (!empty($errores['rfc'])): ?>
                    <span class="error-message"><?php echo $errores['rfc']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" class="form-control"
                       value="<?php echo htmlspecialchars($valores['telefono']); ?>"
                       pattern="[0-9]{10,15}" title="10-15 dígitos" required>
                <?php if (!empty($errores['telefono'])): ?>
                    <span class="error-message"><?php echo $errores['telefono']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="direccion">Dirección Fiscal</label>
                <textarea id="direccion" name="direccion" class="form-control"
                          rows="3"><?php echo htmlspecialchars($valores['direccion_fiscal']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <?php if (!empty($errores['password'])): ?>
                    <span class="error-message"><?php echo $errores['password']; ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                <?php if (!empty($errores['confirm_password'])): ?>
                    <span class="error-message"><?php echo $errores['confirm_password']; ?></span>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-registro">Registrarse</button>
        </form>

        <div class="login-link">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
    </div>
</body>
</html>