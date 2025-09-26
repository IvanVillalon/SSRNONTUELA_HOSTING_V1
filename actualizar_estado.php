<?php
require_once __DIR__ . '/admin/conexion.php';
session_name("OPERARIO_SESSION");
session_start();
if(!isset($_SESSION['nombre'])){
    header('Location: https://ssrnontuela.cl/login_operario.php');
    exit();

}
$nombre= $_POST['id_ticket'];
$estado = $_POST['estado'];

 
    if (isset($_POST['id_ticket']) && isset($_POST['estado']) && isset($_POST['nombre'])) {
    $ticket_id = $_POST['id_ticket'];
    $estado = $_POST['estado'];
    $nombre= $_POST['nombre'];
    $resolucion= $_POST['resolucion'] ??'';
    

    if ($estado === 'Pendiente' || $estado === 'En proceso') {
        $stmt = $conn->prepare("UPDATE tickets SET estado = ? WHERE N_ticket = ?");
        $stmt->bind_param("si", $estado, $ticket_id);
        if ($stmt->execute()) {
            echo "<script>
            alert('Ticket n° $ticket_id atualizado con exito.');
            setTimeout(function(){
            window.location.href =  'https://ssrnontuela.cl/operario.php';
        },1000);
        </script>";
        exit();
        
        }else{
            echo "<script>
            alert('Ticket no actualizado, ha ocurrido un error, verifica los datos y vuelve a intentar);
            setTimeout(function(){
            window.location.href = 'https://ssrnontuela.cl/operario.php';
        },1000);
        </scrtip>";
        exi();
        }
}elseif  ($estado === 'Resuelto'){
    mysqli_begin_transaction($conn); //    Iniciamos la transaccion
    date_default_timezone_set('America/Santiago');
    $fecha= date('Y-m-d H:i:s');
    try{
        //Update a la primera tabla
        $stmt1= $conn->prepare("UPDATE tickets SET Estado = ?, Cerrado = ? WHERE N_ticket = ?");
        $stmt1->bind_param("ssi", $estado,$fecha, $ticket_id);
        $stmt1->execute();
        //Update a la segunda tabla
        $stmt2= $conn->prepare("UPDATE descripcion_ticket SET Resolucion  = ? WHERE ID_Ticket = ? ");
        $stmt2->bind_param("si" , $resolucion, $ticket_id);
        $stmt2->execute();

        //Confirmamos si se realizo la actualizacion 
        mysqli_commit($conn);
        echo "<script>
        alert('Ticket n° $ticket_id actualizado con exito!.');
        setTimeout(function(){
        window.location.href = 'https://ssrnontuela.cl/operario.php';
        },1000);
        </script>";
    } catch(Exception $e){
        mysqli_rollback($conn);
        echo "error al actualizar: " . $e->getMessage();    
    }
}if($estado === 'Anulado'){
     mysqli_begin_transaction($conn); //    Iniciamos la transaccion
    date_default_timezone_set('America/Santiago');
    $fecha= date('Y-m-d H:i:s');
    try{
        //Update a la primera tabla
        $stmt1= $conn->prepare("UPDATE tickets SET Estado = ?, Cerrado = ? WHERE N_ticket = ?");
        $stmt1->bind_param("ssi", $estado,$fecha, $ticket_id);
        $stmt1->execute();
        //Update a la segunda tabla
        $resolucion = "ANULADO";
        $stmt2= $conn->prepare("UPDATE descripcion_ticket SET Resolucion  = ? WHERE ID_Ticket = ? ");
        $stmt2->bind_param("si" , $resolucion, $ticket_id);
        $stmt2->execute();

        //Confirmamos si se realizo la actualizacion 
        mysqli_commit($conn);
        echo "<script>
        alert('Ticket n° $ticket_id actualizado con exito!.');
        setTimeout(function(){
        window.location.href = 'https://ssrnontuela.cl/operario.php';
        },1000);
        </script>";
    } catch(Exception $e){
        mysqli_rollback($conn);
        echo "error al actualizar: " . $e->getMessage();    
    }
}
}
else{
     echo "<script>
        alert('No se recibieron los datos.');
        setTimeout(function(){
        window.location.href = 'https://ssrnontuela.cl/operario.php';
        },1000);
        </script>";
}
?>