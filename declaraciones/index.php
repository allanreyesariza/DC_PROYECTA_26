 <?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../includes/conexion.php';
include '../includes/header.php';

// Obtener parámetros de filtrado
$cliente_id = $_GET['cliente_id'] ?? null;
$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-t');

// Consulta base
$sql = "SELECT d.id, d.fecha_presentacion, d.tipo, d.estado, c.nombre_legal 
        FROM declaraciones d
        JOIN clientes c ON d.cliente_id = c.id
        WHERE d.fecha_presentacion BETWEEN ? AND ?";

$params = [$fecha_inicio, $fecha_fin];
$types = "ss";

// Filtrar por cliente si se especifica
if ($cliente_id && is_numeric($cliente_id)) {
    $sql .= " AND d.cliente_id = ?";
    $params[] = $cliente_id;
    $types .= "i";
}

$sql .= " ORDER BY d.fecha_presentacion DESC";

// Obtener declaraciones
$declaraciones = [];
try {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $declaraciones = $result->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    $error = "Error al obtener declaraciones: " . $e->getMessage();
}

// Obtener lista de clientes para el filtro
$clientes = [];
try {
    $stmt = $conn->prepare("SELECT id, nombre_legal FROM clientes ORDER BY nombre_legal");
    $stmt->execute();
    $result = $stmt->get_result();
    $clientes = $result->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $e) {
    $error_clientes = "Error al obtener clientes: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Declaraciones Presentadas</title>
    <link rel="stylesheet" href="../css/estilos.css?v=1.2">
    <style>
        /* Estilos específicos para declaraciones */
        .filtros-container {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .filtros-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            align-items: end;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: #4CAF50;
            color: white;
            position: sticky;
            top: 0;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .estado-pendiente {
            color: #FF9800;
            font-weight: bold;
        }
        
        .estado-presentada {
            color: #4CAF50;
            font-weight: bold;
        }
        
        .estado-vencida {
            color: #F44336;
            font-weight: bold;
        }
        
        .acciones-cell {
            display: flex;
            gap: 10px;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }
        
        @media (max-width: 768px) {
            th, td {
                padding: 8px 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Declaraciones Presentadas</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Filtros -->
        <div class="filtros-container">
            <form method="GET" class="filtros-form">
                <div class="form-group">
                    <label for="cliente_id">Cliente</label>
                    <select id="cliente_id" name="cliente_id" class="form-control">
                        <option value="">Todos los clientes</option>
                        <?php foreach ($clientes as $cliente): ?>
                            <option value="<?php echo $cliente['id']; ?>"
                                <?php echo ($cliente_id == $cliente['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cliente['nombre_legal']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="fecha_inicio">Desde</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" 
                           value="<?php echo htmlspecialchars($fecha_inicio); ?>" 
                           class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="fecha_fin">Hasta</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" 
                           value="<?php echo htmlspecialchars($fecha_fin); ?>" 
                           class="form-control">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="index.php" class="btn btn-secondary">Limpiar</a>
                </div>
            </form>
        </div>
        
        <!-- Tabla de resultados -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha Presentación</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($declaraciones)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No se encontraron declaraciones</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($declaraciones as $declaracion): ?>
                            <tr>
                                <td><?php echo $declaracion['id']; ?></td>
                                <td><?php echo htmlspecialchars($declaracion['nombre_legal']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($declaracion['fecha_presentacion'])); ?></td>
                                <td><?php echo htmlspecialchars($declaracion['tipo']); ?></td>
                                <td>
                                    <?php 
                                    $clase_estado = '';
                                    switch ($declaracion['estado']) {
                                        case 'Pendiente':
                                            $clase_estado = 'estado-pendiente';
                                            break;
                                        case 'Presentada':
                                            $clase_estado = 'estado-presentada';
                                            break;
                                        case 'Vencida':
                                            $clase_estado = 'estado-vencida';
                                            break;
                                    }
                                    ?>
                                    <span class="<?php echo $clase_estado; ?>">
                                        <?php echo htmlspecialchars($declaracion['estado']); ?>
                                    </span>
                                </td>
                                <td class="acciones-cell">
                                    <a href="ver.php?id=<?php echo $declaracion['id']; ?>" class="btn btn-sm btn-primary">Ver</a>
                                    <a href="editar.php?id=<?php echo $declaracion['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Botón para nueva declaración -->
        <div style="margin-top: 20px;">
            <a href="crear.php" class="btn btn-primary">Nueva Declaración</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html