<?php
session_name("USUARIO_SESSION");
session_start();
require 'conexion.php';
$rut= $_SESSION['usuario'];
$nuevo_password= $_POST['nueva-contraseña'];

if(empty($rut) || empty($nuevo_password)){
    echo "<script>
    alert('Todos los campos son obligatorios.');
    setTimeout(function(){
    window.location.href='tienda.php?seccion=cambiar_contraseña';
    },1000);
    </script>";
    exit();
}
if ($_SESSION['fecha_cambio_contrasena'] ==='Sin cambios' || $_SESSION['fecha_cambio_contrasena'] > 1){
   $hashed_password = password_hash($nuevo_password, PASSWORD_DEFAULT);
   date_default_timezone_set('America/Santiago');
    $fecha_cambio= date('Y-m-d H:i:s');

    // Preparar la consulta para actualizar la contraseña
    $stmt = $conn->prepare("UPDATE clientes SET password = ?, fecha_cambio_contrasena = ? WHERE rut = ?");
    $stmt->bind_param("sss", $hashed_password,$fecha_cambio, $rut);  // Bind parámetros correctamente (ss para string)
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        session_unset();
        session_destroy();
       echo "<script>
    alert('Contraseña actualizada con éxito. Vuelva a iniciar sesión con su nueva contraseña');
    setTimeout(function() {
        window.location.href = 'login.php';  // Redirigir al login
    }, 2000); // Redirigir después de 2 segundos para que el usuario vea el mensaje
</script>";
exit();
    } else {
        echo "<script>
            alert('Contraseña no actualizada, revisa los datos o vuelve a intentarlo más tarde.');
            setTimeout(function() {
                window.location.href = 'tienda.php';
            }, 1000);
        </script>";
        exit();
    }
}else{
    echo "error";
}
    

?>