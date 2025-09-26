<?php
require 'conexion.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['accion']) && $_POST['accion']== 'rechazar' && isset($_POST['id_solicitud'])){
        $id= intval($_POST['id_solicitud']);
        $nuevo_estado= "rechazado";
        $stmt= $conn->prepare("UPDATE solicitudes_documentos SET estado = ? WHERE id= ?");
        $stmt->bind_param("si", $nuevo_estado, $id);
        if ($stmt->execute()){
            echo "<script>alert('Solicitud rechazada con éxito');</script>";
            exit();
        }else{
            echo "<script>alert('Error al rechazar la solicitud');</script>";
            exit();
        }
    }else{
    require '../vendor/autoload.php';

   
    $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
    $detalle = isset($_POST['detalle']) ? $_POST['detalle'] : '';
    $archivos = $_FILES['archivos'];
    $estado = "Enviado";
    $id= isset($_POST['id']) ? $_POST['id']:'';

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Correo no válido o no enviado.";
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'andres2021.k@gmail.com';
        $mail->Password = 'bhnr kmty mcss bfgq'; // Asegúrate de usar clave de aplicación
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('aprnontuela@gmail.com', 'Sistema de Tickets');
        $mail->addAddress($correo, 'Destinatario');

        // Adjuntar archivos uno por uno
        if (!empty($archivos['name'][0])) {
            for ($i = 0; $i < count($archivos['name']); $i++) {
                if ($archivos['error'][$i] === UPLOAD_ERR_OK) {
                    $tmpName = $archivos['tmp_name'][$i];
                    $fileName = $archivos['name'][$i];
                    $mail->addAttachment($tmpName, $fileName);
                }
            }
        }

        $ticketDetalles = "
            <h2>Detalles de la respuesta</h2>
            <p><br>$detalle:</p>
            <p><strong>Archivos adjuntos:</strong> " . implode(', ', $archivos['name']) . "</p>
        ";

        $mail->isHTML(true);
        $mail->Subject = 'Respuesta de solicitud';
        $mail->Body = $ticketDetalles;
        $mail->AltBody = strip_tags($ticketDetalles);

        $mail->send();
        $estado= "aprobado";
        
        $stmt= $conn->prepare("UPDATE solicitudes_documentos SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $id);
        if ($stmt->execute()){
            echo "<script>
            alert('Estado actualizado.');
            </script>
            ";
            header("Location: admin.php?seccion=solicitudes&mensaje=exito");
        }else{
            echo "<script>
            alert('Estado no actualizado, revise los datos.');
            </script>";
        }

        exit();
    } catch (Exception $e) {
        echo "Error al enviar correo: " . $mail->ErrorInfo;
    }
}
}
?>