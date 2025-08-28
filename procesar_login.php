 <?php
session_start();
require_once 'includes/conexion.php';

// Inicializar intentos
if (!isset($_SESSION['intentos_login'])) {
    $_SESSION['intentos_login'] = 0;
    $_SESSION['ultimo_intento'] = time();
}

$bloqueado = false;
$tiempo_restante = 0;

// Verificar si está bloqueado
if ($_SESSION['intentos_login'] >= 3) {
    $tiempo_restante = 30 - (time() - $_SESSION['ultimo_intento']);
    if ($tiempo_restante > 0) {
        $_SESSION['bloqueado_login'] = true;
        $_SESSION['tiempo_restante_login'] = $tiempo_restante;
        $_SESSION['mensaje_error_login'] = "Demasiados intentos. Espera antes de intentar nuevamente.";
        header("Location: login.php");
        exit;
    } else {
        $_SESSION['intentos_login'] = 0;
        $_SESSION['bloqueado_login'] = false;
        $_SESSION['tiempo_restante_login'] = 0;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar reCAPTCHA
    $captcha = $_POST['g-recaptcha-response'] ?? '';
    $secret = '6LefeIArAAAAACW_pDaVkVEilmPM0ZowR3GDmIjF';

    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$captcha");
    $captchaData = json_decode($response, true);

    if (!$captchaData['success']) {
        $_SESSION['mensaje_error_login'] = 'Por favor confirma que no eres un robot.';
        header("Location: login.php");
        exit;
    }

    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['mensaje_error_login'] = 'Correo electrónico inválido.';
        header("Location: login.php");
        exit;
    }

    try {
        $stmt = $conn->prepare("SELECT id, nombre, password, tipo, activo FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            if ((int)$usuario['activo'] !== 1) {
                throw new Exception("Cuenta inactiva.");
            }

            if (!password_verify($password, $usuario['password'])) {
                throw new Exception("Credenciales inválidas.");
            }

            // Autenticación exitosa
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            $_SESSION['intentos_login'] = 0;
            $_SESSION['bloqueado_login'] = false;
            $_SESSION['tiempo_restante_login'] = 0;

            header("Location: dashboard.php");
            exit;

        } else {
            throw new Exception("Credenciales inválidas.");
        }

    } catch (Exception $e) {
        $_SESSION['mensaje_error_login'] = $e->getMessage();
        $_SESSION['intentos_login']++;
        $_SESSION['ultimo_intento'] = time();
        header("Location: login.php");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}