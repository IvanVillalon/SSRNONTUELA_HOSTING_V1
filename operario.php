<?php
session_name("OPERARIO_SESSION");//Siempre llamar primero al nombre de la session
session_start();
require_once __DIR__ . '/admin/conexion.php';


if (!isset($_SESSION['nombre']) || ($_SESSION['rol'] !== 'operario' )) {

    //Sin permiso para acceder a esta pagina
    header('Location: login_operario.php');
    session_destroy();
    exit();
}

$ID= $_SESSION['id_rut'];
$stmt= $conn-> prepare("SELECT * FROM tickets ORDER BY N_ticket DESC ");
$stmt-> execute();
$result= $stmt->get_result();
if (!$stmt){
    die ("Error en consulta de tickets" .$conn->error);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="estilos_operario.css">
    <title>Operario</title>
</head>
<body>
 <!-- Encabezado superior 100% -->
<div class="container2">
  <h1><?php echo "Bienvenido: ". $_SESSION['nombre'];?></h1>
  <button type="button" class="btn btn-danger" onclick="cerrar_sesion()">Cerrar Sesion</button>
</div>
<!-- Cuerpo principal -->
<div class="operario">
  <!-- Fila de 2 columnas -->
  
    <div class="tickets">
      <h3>Tickets Generados</h3>
      <div class="tabla-scroll">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nº Ticket</th>
                    <th>Asunto</th>
                    <th>Estado</th>
                    <th>Creado</th>
                    <th>Cerrado</th>
                    <th>Accion</th>    
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_assoc($result)): ?>
                <tr class="text-center">
                    <td><?php echo $fila['N_ticket']; ?></td>
                    <td><?php echo $fila['Asunto']; ?></td>
                    <td><?php echo $fila['Estado']; ?></td>
                    <td><?php echo $fila['Creado']; ?></td>
                    <td><?php echo ($fila['Cerrado'] < 1) ? 'Sin cierre' : $fila['Cerrado']; ?></td>
                       <td>
                        <button class="btn btn-sm btn-primary ver-detalle"
        data-ticket="<?php echo $fila['N_ticket']; ?>"
        onclick="verDetalleTicket(this)">
  Ver
</button>

                </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </div>
  
<div id="detalle-ticket" class="mt-4" style="display:none;">
    <h4>Detalle del Ticket</h4>
    <div id="contenido-detalle" class="border p-3 bg-light" style="border-radius: 15px;"></div>
</div> 
</body>

<script>
  
  function cerrar_sesion() {
    if(confirm('¿Está seguro de cerrar sesión?')) {
      window.location.href = 'admin/cerrar_sesion.php';
    }
  }

  let ticketActualMostrado = null;

  function verDetalleTicket(boton) {
    const nTicket = boton.getAttribute("data-ticket");
    const detalle = document.getElementById("detalle-ticket");
    const contenido = document.getElementById("contenido-detalle");

    if (ticketActualMostrado === nTicket && detalle.style.display === 'block') {
      // Al hacer clic en ver detalle nuevamente, se pliega y queda oculto
      detalle.style.display = 'none';
      ticketActualMostrado = null;
      contenido.innerHTML = '';
      return;
    }

    // Mostrar detalle del nuevo ticket
    fetch("ver_ticket.php?ticket=" + nTicket)
      .then(res => res.text())
      .then(data => {
        contenido.innerHTML = data;
        detalle.style.display = 'block';
        ticketActualMostrado = nTicket;
        // Ejecutar script para manejar la visibilidad de la resolución
        activarScriptEstado();
      })
      .catch(error => {
        contenido.innerHTML = "Error al cargar el detalle.";
        detalle.style.display = 'block';
        ticketActualMostrado = null;
      });
  }

  // Centralizamos la lógica para mostrar el campo de resolución en una sola función
  function activarScriptEstado() {
    const estado = document.getElementById("estado");
    const resolucion = document.getElementById("resolucion-container");

    // Verificamos si los elementos existen
    if (estado && resolucion) {
      // Mostramos o escondemos el contenedor de resolución según el estado seleccionado
      estado.addEventListener("change", function () {
        if (estado.value === "Resuelto") {
          resolucion.style.display = "block";
        } else {
          resolucion.style.display = "none";
        }
      });

      // Ejecutamos una vez al cargar la página para manejar el estado actual
      if (estado.value === "Resuelto") {
        resolucion.style.display = "block";
      } else {
        resolucion.style.display = "none";
      }
    } else {
      console.warn("No se encontró el select 'estado' o el contenedor 'resolucion-container'");
    }
  }

  // Ejecutar la función cuando el documento esté completamente cargado
  document.addEventListener("DOMContentLoaded", function () {
    activarScriptEstado(); // Esto asegura que el campo se gestione correctamente desde el inicio
  });

</script>

</html>
