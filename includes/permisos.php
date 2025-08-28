 <?php
//limita el acceso a ciertas páginas dependiendo del rol
function verificar_rol($roles_permitidos) {
    if (!isset($_SESSION['usuario_tipo']) || !in_array($_SESSION['usuario_tipo'], $roles_permitidos)) {
        echo "Acceso denegado.";
        exit();
    }
}
?