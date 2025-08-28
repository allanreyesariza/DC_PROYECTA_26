 <?php
session_start();
$mensaje = $_SESSION['mensaje_error_login'] ?? '';
$bloqueado = $_SESSION['bloqueado_login'] ?? false;
$tiempo_restante = $_SESSION['tiempo_restante_login'] ?? 0;

unset($_SESSION['mensaje_error_login']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>

<?php if (!empty($mensaje)): ?>
    <div style="color:red; font-weight:bold;"><?= htmlspecialchars($mensaje) ?></div>
<?php endif; ?>

<div id="contador" style="color:red; font-weight:bold;"></div>

<form method="POST" action="procesar_login.php" class="form-login">
    <img src="img/logo_despacho.png" alt="Logo" class="logo">

    <div class="form-group">
        <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required <?= $bloqueado ? 'disabled' : '' ?>>
    </div>

    <div class="form-group">
        <input type="password" name="password" class="form-control" placeholder="Contraseña" required <?= $bloqueado ? 'disabled' : '' ?>>
    </div>

    <div class="form-group">
        <div class="g-recaptcha" data-sitekey="6LefeIArAAAAAHSutYHaN0h_0RGMJhs5aV4cp1EO"></div>
    </div>

    <button type="submit" class="btn-login" <?= $bloqueado ? 'disabled' : '' ?>>Iniciar sesión</button>

    <div class="form-links">
        <a href="olvido_contrasena.php">¿Olvidaste tu contraseña?</a><br>
        ¿Nuevo cliente? <a href="registro_cliente.php">Regístrese aquí</a>
    </div>
</form>

<script>
    let tiempoRestante = <?= $tiempo_restante ?>;
    if (tiempoRestante > 0) {
        const contadorDiv = document.getElementById("contador");

        function actualizarContador() {
            let minutos = Math.floor(tiempoRestante / 60);
            let segundos = tiempoRestante % 60;
            contadorDiv.textContent = `Intenta de nuevo en ${minutos}:${segundos.toString().padStart(2, '0')} minutos`;

            if (tiempoRestante <= 0) {
                location.reload();
                return;
            }

            tiempoRestante--;
            setTimeout(actualizarContador, 1000);
        }

        actualizarContador();
    }
</script>

</body>
</html>