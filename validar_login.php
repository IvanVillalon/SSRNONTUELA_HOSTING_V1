<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


//use Dom\Text;

session_name("USUARIO_SESSION");
session_start();
require_once __DIR__ . '/admin/conexion.php';


if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.php");
    exit();
}
$rut = strtolower(trim($_POST['rut']));

$password = $_POST['password'];

$query = "SELECT clientes.id, contacto_clientes.usuario_id,
clientes.rut,
clientes.nombre,
clientes.apellido,
clientes.n_socio,
clientes.tipo_user,
clientes.password,
clientes.fecha_cambio_contrasena,
contacto_clientes.correo,
contacto_clientes.numero_contacto, 
medidores.id AS medidor_id,
medidores.id_usuario,
medidores.n_medidor,
medidores.sector,
medidores.domicilio
FROM clientes
LEFT JOIN  contacto_clientes ON clientes.id = contacto_clientes.usuario_id
LEFT JOIN medidores ON clientes.id = medidores.id_usuario
WHERE LOWER(rut) = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $rut);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$medidores = [];
$usuario = null;

while ($fila = mysqli_fetch_assoc($resultado)) {
    // Guardar usuario solo una vez
    if (!$usuario) {
        $usuario = $fila;
       

        if (!password_verify($password, $usuario['password'])) {
            $_SESSION['error'] = "Contraseña incorrecta.";
            header("Location: login.php");
            exit();
        }
        $_SESSION['password'] = $usuario['password'];
        $_SESSION['usuario'] = $usuario['rut'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['tipo_user'];
        $_SESSION['apellido'] = $usuario['apellido'];
        $_SESSION['correo'] = $usuario['correo'] ?? '';
        $_SESSION['contacto'] = $usuario['numero_contacto']??'';
        $_SESSION['id'] = $usuario['id'];
        $_SESSION['n_socio'] = $usuario['n_socio'] ?? '';
        $_SESSION['fecha_cambio_contrasena'] = (empty($usuario['fecha_cambio_contrasena']) || $usuario['fecha_cambio_contrasena'] < 1) ? 'Sin cambios' : $usuario['fecha_cambio_contrasena'];
        $_SESSION['ultimo_acceso'] = time();
    }

    // Guardar cada medidor si existe
    if (!empty($fila['n_medidor'])) {
        $medidores[] = [
            'id' => $fila['medidor_id'],
            'n_medidor' => $fila['n_medidor'],
            'sector' => $fila['sector'],
            'domicilio' => $fila['domicilio']
        ];
    }
}

// Verifica si se encontró usuario
if ($usuario) {
    $_SESSION['medidores'] = $medidores;
    $_SESSION['tiene_varios_medidores'] = count($medidores) > 1;

    // Guardar uno por defecto
    if (!empty($medidores)) {
        $_SESSION['n_medidor'] = $medidores[0]['n_medidor'];
        $_SESSION['sector_medidor'] = $medidores[0]['sector'];
        $_SESSION['domicilio_medidor'] = $medidores[0]['domicilio'];
    }

    header("Location: tienda.php");
    exit();
} else {
    $_SESSION['error'] = "Rut invalido";
    session_write_close(); // guarda datos antes de redirigir
    header("Location: login.php");
    exit();
}

