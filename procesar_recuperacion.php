 <?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    
    if ($email) {
        // Aquí deberías verificar que el correo exista en tu base de datos
        // Y luego enviar un correo con un enlace para restablecer la contraseña

        echo "Recibirás un enlace para restablecer la contraseña, si el correo esta registrado";
    } else {
        echo "Correo electrónico no válido.";
    }
}
?>