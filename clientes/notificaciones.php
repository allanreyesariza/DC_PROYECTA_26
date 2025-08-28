 <?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/header.php';
?>

<h2> Mis Notificaciones</h2>
<p>apartado está en desarrollo. Se mostrarán alertas, recordatorios y documentos disponibles.</p>
<a href="dashboard.php">← Volver al panel</a>

<?php include 'includes/footer.php'; ?>