 <?php
session_start();
require_once 'includes/verificar_sesion.php';

$rol = $_SESSION['usuario_tipo'] ?? 'invitado';
$roles_validos = ['admin', 'contador', 'auxiliar', 'cliente'];
if (!in_array($rol, $roles_validos)) {
    header('Location: logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?> - PROYECTA</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<h2>Panel Principal</h2>
<p><strong>Tu rol:</strong> <?= ucfirst($rol) ?></p>
<p>Bienvenido a PROYECTA.</p>

<section class="modulos">
  <div class="dashboard-cards">

    <!-- Módulo 1 -->
    <a href="perfil/ver.php" class="card">
      <h3>Mi cuenta</h3>
      <p>Gestiona tu información personal y credenciales.</p>
    </a>

    <!-- Módulo 2 -->
    <a href="clientes/ver_todos_documentos.php" class="card">
      <h3>Visor de declaraciones y facturas</h3>
      <p>Consulta documentos subidos relacionados con trámites.</p>
    </a>

    <!-- Módulo 3 -->
    <a href="pagos/index.php" class="card">
      <h3>Historial de pagos y adeudos</h3>
      <p>Visualiza tus pagos realizados y adeudos pendientes.</p>
    </a>

    <!-- Módulo 4 -->
    <a href="metodos_pago/index.php" class="card">
      <h3>Métodos para el pago de impuestos</h3>
      <p>Administra las formas de pago disponibles.</p>
    </a>

    <!-- Módulo 5 -->
    <a href="reportes/index.php" class="card">
      <h3>Reportes</h3>
      <p>Genera y descarga reportes detallados de tu actividad.</p>
    </a>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>