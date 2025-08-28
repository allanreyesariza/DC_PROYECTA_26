 <?php
session_start();
include '../includes/header.php';

$tipo_doc = 'factura'; // o 'declaracion'
?>

<div class="seccion-documentos">
    <div class="contenido-documentos">
        <h2>Facturas</h2>

        <p class="mensaje-vacio">No hay facturas registradas.</p>
    </div>

    <?php include '../includes/formulario_subir.php'; ?>
</div>

<div class="volver-panel">
    <a href="/panel_clientes.php" class="btn-volver">← Volver al Panel de Clientes</a>
</div>




<?php include '../includes/footer.php'; ?>