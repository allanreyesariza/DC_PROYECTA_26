 <?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php';
?>

<h2>📊 Resumen de Actividades</h2>
<p>Este módulo mostrará un resumen general de tus declaraciones, facturas, pagos y notificaciones.</p>
<p>Próximamente podrás consultar estadísticas personalizadas.</p>
<a href="dashboard.php">← Volver al panel</a>

<?php include 'includes/footer.php'; ?>