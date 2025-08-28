 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <form method="POST" action="procesar_recuperacion.php" class="form-login">
        <h2>Recuperar contraseña</h2>
        <div class="form-group">
            <input type="email" name="email" class="form-control" placeholder="Ingresa tu correo electrónico" required>
        </div>
        <button type="submit" class="btn-login">Enviar enlace de recuperación</button>
    </form>
</body>
</html>