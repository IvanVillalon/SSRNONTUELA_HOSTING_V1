<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_name("USUARIO_SESSION");
session_start();
require_once __DIR__ . '/admin/conexion.php';
require 'validar_sesion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

verificarInactividad(600);
$token_post = $_POST['ticket_token'] ?? '';
$token_session = $_SESSION['ticket_token'] ?? '';

if (!$token_post || !$token_session || $token_post !== $token_session) {
    
     echo "<script>
        alert('Formulario inválido o ya enviado');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
}

unset($_SESSION['ticket_token']);



if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tienda.php");
    exit();
}else{

$ID = $_SESSION['id'];
$nombre = $_SESSION['nombre'];
$rut_titular = $_SESSION['usuario'];
$asunto = trim($_POST['asunto'] ?? '');
$descripcion = trim($_POST['descripcion_motivo'] ?? '');
$inicio_problema = trim($_POST['fecha_inicio'] ?? '');
$domicilio= $_SESSION['domicilio_medidor'];
$sector_medidor= $_SESSION['sector_medidor']; 
$numero_medidor = trim($_POST['n_medidor'] ?? '');
$gmail =trim($_SESSION['correo']);
$estado = "Enviado";
date_default_timezone_set('America/Santiago');
$fecha_ticket = date("Y-m-d H:i");

$fecha_ticket = str_replace("T", " ", $fecha_ticket);
  


if (!$asunto || !$descripcion || !$inicio_problema || !$numero_medidor) {
      echo "<script>
        alert('Se deben rellenar todos los campos');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
}

if (empty($gmail) || !filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
    echo "<script>
    alert('Correo inválido o no capturado. Por favor revise o actualize sus datos de contacto');
</script>
<script>
    window.location.href = 'tienda.php?seccion=solicitar_reparacion';
</script>";
exit;

}

  


if (empty($numero_medidor)) {
    echo "<script>
        alert('Debe seleccionar un número de medidor válido');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
}



// Verificar último ticket abierto
$stmt = $conn->prepare("SELECT Estado FROM tickets WHERE usuario = ? ORDER BY Creado DESC, N_ticket DESC LIMIT 1 ");
if (!$stmt) {
     echo "<script>
        alert('Hubo un error al hacer la peticion a la base de datos, porfavor vuelve a intentarlo mas tarde.');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;

}else{

$stmt->bind_param("i", $ID);
$stmt->execute();
$resultado = $stmt->get_result();
$fila = $resultado->fetch_assoc();
$stmt->close();
 if ($fila['Estado'] === 'Pendiente' || $fila['Estado'] === 'En proceso' || $fila['Estado'] === 'Enviado') {
        echo "<script>
        alert('Ya existe un ticket abierto, por favor espere la resolución para generar un nuevo ticket.');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    
    exit();
}elseif  ($fila['Estado'] === 'Resuelto' || $fila['Estado']=== 'Anulado' || $resultado->num_rows === 0){

// Insertar ticket
$stmt = $conn->prepare("INSERT INTO tickets (Asunto, Estado, Creado, usuario) VALUES (?, ?, ?, ? ) ");
if (!$stmt) {
    die("Error en inserción tickets: " . $conn->error);
}
$stmt->bind_param("sssi", $asunto, $estado, $fecha_ticket, $ID);
if (!$stmt->execute()) {
     echo "<script>
        alert('Hubo un error al ingresar el ticket, verifica los datos o vuelve a intentarlo mas tarde.');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
    
}
$id_ticket = $conn->insert_id;
$stmt->close();

// Insertar descripción
$stmt_desc = $conn->prepare("INSERT INTO descripcion_ticket (ID_Ticket, Descripcion_motivo, Fecha_inicio, Numero_medidor, Rut, ID_usuario) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt_desc) {
    die("Error en inserción descripción: " . $conn->error);
     echo "<script>
        alert('Hubo un error al ingresar la descripción del ticket, verifica los datos o vuelve a intentarlo mas tarde.');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
}
$stmt_desc->bind_param("issssi", $id_ticket, $descripcion, $inicio_problema, $numero_medidor, $rut_titular, $ID);
if (!$stmt_desc->execute()) {
     echo "<script>
        alert('Hubo un error al ingresar la descripcion del ticket, verifica los datos o vuelve a intentarlo mas tarde, si la falla continua porfavor comuniquese con las oficinas de SSR Nontuela, disculpe las inconveniencias');
        setTimeout(function(){ window.location.href='tienda.php?seccion=solicitar_reparacion'; }, 500);
    </script>";
    exit;
    
}
$stmt_desc->close();

// Enviar correo con PHPMailer SMTP simple
require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Configuración SMTP tradicional
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    
    $mail->Username = 'andres2021.k@gmail.com';  // Tu correo Gmail
    $mail->Password = 'bhnr kmty mcss bfgq'; // Contraseña de aplicación (NO tu contraseña normal)
    
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('aprnontuela@gmail.com', 'Sistema de Tickets');
    $mail->addAddress($gmail, 'Destinatario');

    $ticketDetalles = "
        <h2>Detalles del Ticket</h2>
        <p><strong>N° Ticket:</strong> $id_ticket</p>
        <p><strong>Asunto:</strong> $asunto</p>
        <p><strong>Estado:</strong> $estado</p>
        <p><strong>Descripción del Motivo:</strong><br>$descripcion</p>
        <p><strong>Fecha de Inicio del Problema:</strong> $inicio_problema</p>
        <p><strong>Número de Medidor:</strong> $numero_medidor</p>
        <p><strong>Sector:</strong> $sector_medidor</p>
        <p><strong>Domicilio:</strong> $domicilio</p>
        <p><strong>Creado por:</strong> $nombre (RUT: $rut_titular)</p>
        <p><strong>Por favor espere a que un operario revise su caso, desde ya muchas gracias. SSR NONTUELA</strong></p>
        ";


    $mail->isHTML(true);
    $mail->Subject = 'Nuevo Ticket de Solicitud';
    $mail->Body = $ticketDetalles;
    $mail->AltBody = strip_tags($ticketDetalles);

    $mail->send();

    $_SESSION['mensaje_ticket'] = 'Ticket registrado con éxito.';
header("Location: tienda.php?seccion=solicitar_reparacion");
exit;


} catch (Exception $e) {
    echo "Error al enviar correo: " . $mail->ErrorInfo;
}
}

}
}




?>