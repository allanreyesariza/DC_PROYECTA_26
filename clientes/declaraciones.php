 <?php
session_start();
include '../includes/header.php';

$tipo_doc = 'declaracion';
?>

<div class="seccion-documentos">
    <div class="contenido-documentos">
        <h2>Declaraciones</h2>

        <p class="mensaje-vacio">No hay declaraciones registradas.</p>
    </div>

    <?php include '../includes/formulario_subir.php'; ?>
</div>

<div class="volver-panel">
    <a href="/panel_clientes.php" class="btn-volver">← Volver al Panel de Clientes</a>
</div>


<?php include '../includes/footer.php'; ?>