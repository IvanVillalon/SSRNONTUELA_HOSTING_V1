<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(session_status()=== PHP_SESSION_NONE){
session_name("OPERARIO_SESSION");
session_start();
}

require_once __DIR__ . '/admin/conexion.php';






// ✅ Verificar token CSRF
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['error'] = "Solicitud no válida";
    session_destroy();
    header("Location: login_operario.php");
    exit();
}

// ✅ Filtrar entrada de usuario
$rut = trim($_POST['rut']);
$conta = $_POST['password']; // No filtres contraseñas, pueden contener caracteres especiales

// ✅ Preparar consulta segura
$query = "SELECT id, Nombre, contrasena, rol FROM usuarios WHERE Rut = ?";
$stmt = $conn->prepare($query);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("s", $rut);
$stmt->execute();
$result = $stmt->get_result();

// ✅ Obtener fila
$usuario = $result->fetch_assoc();

if ($usuario) {
    // ✅ Verificar contraseña
    if (password_verify($conta, $usuario['contrasena'])) {
        $_SESSION['id_rut'] = $usuario['id'];
        $_SESSION['nombre'] = $usuario['Nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['ultimo_acceso'] = date('Y-m-d H:i:s');

        // ✅ Redirigir según el rol
        switch ($_SESSION['rol']) {
            case 'admin':
                header("Location:admin/admin.php");
                exit();
            case 'operario':
                header("Location: operario.php");
                exit();
            default:
                $_SESSION['error'] = "Rol inválido";
                header("Location: login_operario.php");
                exit();
        }
    } else {
        $_SESSION['error'] = "Contraseña incorrecta";
session_write_close(); // guarda datos antes de redirigir
header("Location: login_operario.php");
exit();
    }
} else {
    $_SESSION['error'] = "Rut no encontrado";
    header("Location: login_operario.php");
    session_destroy();
    exit();
}
?>


