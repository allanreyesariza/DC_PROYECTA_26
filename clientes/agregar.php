 <?php 
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../includes/conexion.php';
include '../includes/header.php';

// Inicializar variables
$error = '';
$valores = [
    'nombre_legal' => '',
    'rfc' => '',
    'regimen' => 'RESICO',
    'email_facturacion' => '',
    'telefono_principal' => '',
    'direccion_fiscal' => ''
];

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vaalidar datos
    $valores = [
        'nombre_legal' => htmlspecialchars(trim($_POST['nombre_legal'] ?? '')),
        'rfc' => strtoupper(htmlspecialchars(trim($_POST['rfc'] ?? ''))),
        'regimen' => in_array($_POST['regimen'] ?? '', ['RESICO','GENERAL','OTRO']) ? $_POST['regimen'] : 'OTRO',
        'email_facturacion' => filter_var(trim($_POST['email_facturacion'] ?? ''), FILTER_SANITIZE_EMAIL),
        'telefono_principal' => preg_replace('/[^0-9]/', '', $_POST['telefono_principal'] ?? ''),
        'direccion_fiscal' => htmlspecialchars(trim($_POST['direccion_fiscal'] ?? ''))
    ];

    // Validaciones
    if (!preg_match('/^[A-ZÑ&]{3,4}\d{6}[A-Z0-9]{3}$/', $valores['rfc'])) {
        $error = 'RFC inválido. Debe tener 13 caracteres y formato válido.';
    } elseif (!filter_var($valores['email_facturacion'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Email de facturación inválido.';
    } elseif (strlen($valores['telefono_principal']) < 10 || strlen($valores['telefono_principal']) > 15) {
        $error = 'Teléfono debe tener entre 10 y 15 dígitos.';
    } else {
        try {
            // Verificar RFC único
            $stmt_check = $conn->prepare("SELECT id FROM clientes WHERE rfc = ?");
            $stmt_check->bind_param("s", $valores['rfc']);
            $stmt_check->execute();
            
            if ($stmt_check->get_result()->num_rows > 0) {
                $error = 'El RFC ya está registrado en el sistema.';
            } else {
                // Insertar nuevo cliente
                $stmt = $conn->prepare("INSERT INTO clientes 
                    (nombre_legal, rfc, regimen, email_facturacion, telefono_principal, direccion_fiscal, fecha_alta) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)");
                
                $fecha_alta = date('Y-m-d');
                $stmt->bind_param("sssssss", 
                    $valores['nombre_legal'],
                    $valores['rfc'],
                    $valores['regimen'],
                    $valores['email_facturacion'],
                    $valores['telefono_principal'],
                    $valores['direccion_fiscal'],
                    $fecha_alta);
                
                if ($stmt->execute()) {
                    $_SESSION['mensaje_exito'] = 'Cliente registrado exitosamente.';
                    header('Location: index.php');
                    exit;
                }
            }
        } catch (mysqli_sql_exception $e) {
            error_log('Error al agregar cliente: ' . $e->getMessage());
            $error = 'Error al registrar cliente. Por favor intente nuevamente.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Nuevo Cliente</title>
    <style>
        /* ESTILOS OPTIMIZADOS */
/* ESTILOS OPTIMIZADOS */
body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f7fa;
    margin: 0;
    padding: 20px;
    color: #333;
    font-size: 14px;
}

.form-container {
    max-width: 800px;
    margin: 20px auto;
    padding: 30px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

h2 {
    color: #2c3e50;
    text-align: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid #0066cc; /* AZUL */
    font-size: 18px;
}

.error-message {
    background-color: #ffebee;
    color: #d32f2f;
    padding: 12px;
    border-radius: 4px;
    margin-bottom: 20px;
    border-left: 4px solid #f44336;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
    font-size: 13px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 6px 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 13px;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #0066cc; /* AZUL */
    outline: none;
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.2); /* AZUL */
}

textarea {
    min-height: 50px;
    resize: vertical;
    font-size: 13px;
    padding: 6px 8px;
}

.form-full-width {
    grid-column: span 2;
}

.form-actions {
    grid-column: span 2;
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-primary {
    background-color: #0066cc; /* AZUL */
    color: white;
}

.btn-primary:hover {
    background-color: #004999; /* AZUL oscuro */
    transform: translateY(-2px);
}

.btn-secondary {
    background-color: #f1f1f1;
    color: #333;
}

.btn-secondary:hover {
    background-color: #ddd;
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-full-width {
        grid-column: span 1;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn {
        width: 100%;
    }
}

.form-actions-inline {
    display: flex;
    justify-content: flex-end;
    align-items: flex-end;
    height: 100%;
    gap: 10px;
}

.align-buttons {
    display: flex;
    align-items: flex-end;
    justify-content: flex-end;
}


    </style>
</head>
<body>
    <div class="form-container">
        <h2>Agregar Nuevo Cliente</h2>
        
        <?php if ($error): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="agregar.php" class="form-grid">
            <!-- Fila 1 -->
            <div class="form-group">
                <label for="nombre_legal">Nombre Legal</label>
                <input type="text" id="nombre_legal" name="nombre_legal" 
                       value="<?php echo htmlspecialchars($valores['nombre_legal']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="rfc">RFC</label>
                <input type="text" id="rfc" name="rfc" 
                       value="<?php echo htmlspecialchars($valores['rfc']); ?>" 
                       pattern="^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$" 
                       title="Ingrese un RFC válido (13 caracteres)" 
                       maxlength="13" required>
            </div>
            
            <!-- Fila 2 -->
            <div class="form-group">
                <label for="regimen">Régimen Fiscal</label>
                <select id="regimen" name="regimen" required>
                    <option value="RESICO" <?php echo $valores['regimen'] == 'RESICO' ? 'selected' : ''; ?>>RESICO</option>
                    <option value="GENERAL" <?php echo $valores['regimen'] == 'GENERAL' ? 'selected' : ''; ?>>General</option>
                    <option value="OTRO" <?php echo $valores['regimen'] == 'OTRO' ? 'selected' : ''; ?>>Otro</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="telefono_principal">Teléfono Principal</label>
                <input type="tel" id="telefono_principal" name="telefono_principal" 
                       value="<?php echo htmlspecialchars($valores['telefono_principal']); ?>" 
                       pattern="[0-9]{10,15}" 
                       title="Ingrese solo números de 10 a 15 dígitos" required>
            </div>
            
            <!-- Campos de ancho completo -->
            <div class="form-group">
    <label for="email_facturacion">Email de Facturación</label>
    <input type="email" id="email_facturacion" name="email_facturacion"
           value="<?php echo htmlspecialchars($valores['email_facturacion']); ?>" required>
</div>

            
            <!-- Dirección Fiscal (columna izquierda) -->
<div class="form-group">
    <label for="direccion_fiscal">Dirección Fiscal</label>
    <textarea id="direccion_fiscal" name="direccion_fiscal"><?php echo htmlspecialchars($valores['direccion_fiscal']); ?></textarea>
</div>

<!-- Botones (columna derecha, alineados abajo) -->
<div class="form-group align-buttons">
    <div class="form-actions-inline">
        <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php'">Cancelar</button>
        <button type="submit" class="btn btn-primary">Guardar Cliente</button>
    </div>
</div>

        </form>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html