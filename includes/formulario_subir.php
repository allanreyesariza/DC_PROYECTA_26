 <?php if (in_array($_SESSION['usuario_tipo'], ['admin', 'contador'])): ?>
<div class="formulario-subida">
    <h3>Subir documento</h3>

    <?php if (isset($_SESSION['mensaje_subida'])): ?>
        <div class="mensaje-subida"><?= $_SESSION['mensaje_subida'] ?></div>
        <?php unset($_SESSION['mensaje_subida']); ?>
    <?php endif; ?>

    <form action="/clientes/procesar_subida.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="tipo" value="<?= $tipo_doc ?>">

        <label for="descripcion">Descripción:</label>
        <textarea name="descripcion" required placeholder="Ej. Declaración mensual de mayo"></textarea>

        <label for="archivo">Archivo PDF:</label>
        <input type="file" name="archivo" accept="application/pdf" required>

        <button type="submit">Subir</button>
    </form>
</div>
<?php endif; ?>