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
    <title>Registro Exitoso</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <div class="container">
        <h1 class="titulo-centrado">¡Registro Completado!</h1>
        <p style="text-align:center;">Tu cuenta ha sido creada exitosamente. Ahora puedes iniciar sesión.</p>
        <div style="text-align:center; margin-top:30px;">
            <a href="login.php" class="btn">Iniciar Sesión</a>
        </div>
    </div>
</body>
</html>