 <?php
session_start();
if (empty($_SESSION['registro_exitoso'])) {
    header('Location: registro_cliente.php');
    exit();
}
unset($_SESSION['registro_exitoso']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Exitoso</title>
    <link rel="stylesheet" href="css/estilos.css?v=1.3">
    <style>
        .success-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .success-icon {
            font-size: 60px;
            color: #2ecc71;
            margin-bottom: 20px;
        }
        
        .success-message {
            font-size: 20px;
            margin-bottom: 30px;
        }
        
        .btn-login {
            display: inline-block;
            padding: 12px 30px;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✓</div>
        <h1>¡Registro Exitoso!</h1>
        <p class="success-message">Tu cuenta ha sido creada correctamente.</p>
        <a href="login.php" class="btn-login">Iniciar Sesión</a>
    </div>
</body>
</html