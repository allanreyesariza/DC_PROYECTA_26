 <?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Despacho Contable PROYECTA</title>
    <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
<header class="top-header">
    <div class="container">
        <h1>Despacho Contable PROYECTA</h1>
        <nav class="main-nav">
            <a href="/dashboard.php">Inicio</a>
            <a href="/clientes/index.php">Lista Clientes</a>
            <a href="/perfil/ver.php">Mi Perfil</a>
            <a href="/logout.php">Cerrar sesión</a>
        </nav>

        <?php if (isset($_SESSION['usuario_nombre'])): ?>
            <div class="usuario-logueado">
                Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
            </div>
        <?php endif; ?>
    </div>
</header>
<main class="main-content">

















