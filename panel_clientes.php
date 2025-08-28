 <?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/permisos.php';
verificar_rol(['admin', 'contador', 'auxiliar', 'cliente']);

include 'includes/header.php';
?>

<div class="panel-clientes-container">
    <h2>Panel del Cliente</h2>
    <p>Selecciona una opción para continuar:</p>

    <div class="panel-grid">
    
        <a href="/clientes/declaraciones.php" class="panel-card">
            <div class="icon">📄</div>
            <div class="label">Declaraciones</div>
        </a>
        <a href="/clientes/facturas.php" class="panel-card">
            <div class="icon">🧾</div>
            <div class="label">Facturas</div>
        </a>
        
        <?php if (in_array($_SESSION['usuario_tipo'], ['admin', 'contador', 'auxiliar'])): ?>
    <a href="/informacion_clientes.php" class="panel-card">
        <div class="icon">👥</div>
        <div class="label">Información del Cliente</div>
    </a>
<?php endif; ?>

        
    </div>

    <p class="dev-info">Más funciones por agregar...</p>
</div>

<?php include 'includes/footer.php'; ?>