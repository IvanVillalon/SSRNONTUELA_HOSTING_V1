<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
//Verificamos si hay una session activa
if (session_status() === PHP_SESSION_NONE){
    session_name("OPERARIO_SESSION");
    session_start();
    
}

require'conexion.php';


if (!isset($_SESSION['nombre']) || ($_SESSION['rol'] !== 'admin')) {

    //Sin permiso para acceder a esta pagina
    session_unset();
    session_destroy();
    header('Location:/login_operario.php');
    exit();
}
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$stmt= $conn->prepare("SELECT descripcion_ticket.ID_Ticket,
descripcion_ticket.Descripcion_motivo,
descripcion_ticket.Fecha_inicio,
descripcion_ticket.Numero_medidor,
descripcion_ticket.Rut,
descripcion_ticket.resolucion,
tickets.Estado,
tickets.Creado,
tickets.Cerrado,
tickets.Asunto,
tickets.usuario,
tickets.N_ticket,
medidores.n_medidor,
medidores.sector,
medidores.domicilio
FROM descripcion_ticket
INNER JOIN tickets ON descripcion_ticket.ID_Ticket = tickets.N_Ticket
LEFT JOIN medidores ON descripcion_ticket.Numero_medidor = medidores.n_medidor
");

$stmt->execute();
$result = $stmt->get_result();
if (!$stmt){
    die("Error en consulta a la bd" . $conn->error);

}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UFT-8">
        <meta name="viewport" content="width=device-width,initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../estilos_admin.css">
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm" style="background-color:  rgb(58, 96, 174)">
    <div class="container3" style="justify-content: center;">
        <a class="navbar-brand d-flex align-items-center" href="?seccion=inicio">
            <img src="../LOGO.png" alt="Logo APR" width="60" height="50" class="me-2">
            <h6 class="titulo-apr">SSR NONTUELA</h6>

        </a>
    <div class="collapse navbar-collapse" id= "menuNavbar" >
    <ul class="navbar-nav ms-auto">
    <li class="nav-item">
        <a class="nav-link" href="?seccion=tickets">
            Tickets
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?seccion=usuarios">
            Usuarios
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?seccion=solicitudes">
            Solicitudes
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?seccion=cambiar_contraseñas">
            Contraseñas
        </a>
    </li>
    <li>
        <a class="nav-link" href="?seccion=subir_noticias">
            Subir noticias/reuniones
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="?seccion=nuevos_usuarios">
            Nuevos Usuarios
        </a>
    </li>
    <li class="nav-item">
        <button type="button" class="btn btn-danger" onclick="cerrar_sesion()">Cerrar Sesion</button>
    </li>
    </ul>
    </div>
    </div>
    </nav>
<title>ADMIN</title>    
</head>
<style>
    body{
        background-image: url('../phill-brown-NdIJVOuFNNI-unsplash.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
     }
</style>
<body>
ADMIN
<?php 
$seccion= $_GET['seccion']?? 'tickets';
if ($seccion == 'tickets'){
    ?>
<div class="container">
  <div class="datos_tickets">
    Tickets Historial
    <div class="tabla-scroll">
      <table class="table table-striped">
        <thead>
          <tr>
            <!-- Filtro por Nº Ticket -->
            <th>
              NºTicket
              <input type="number" id="filtroTicket" class="form-control" style="width: 80px; height: 10px;">
            </th>
            <!-- Filtro por Asunto -->
            <th>Asunto</th>
            <!-- Filtro por Estado -->
            <th>
              Estado
              <select id="filtroEstado" class="form-select" style="width: 90px; height: 10px;">
                <option value="">Todos</option>
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Resuelto">Resuelto</option>
                <option value="Anulado">Anulado</option>
              </select>
            </th>
            <th>Creado</th>
            <th>Cerrado</th>
            <th>Medidor</th>
            <th>Direccion</th>
            <th>Resolucion</th>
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
            <td><?php echo $fila['Numero_medidor']; ?></td>
            <td><?php echo $fila['domicilio']; ?></td>
            <td><?php echo ($fila['resolucion'] < 1) ? 'Resolución no registrada' : $fila['resolucion']; ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
}
if ($seccion == 'usuarios'){
     $stmt = $conn->prepare("SELECT 
    clientes.id,
    clientes.n_socio,
    clientes.nombre,
    clientes.apellido,
    clientes.rut,
    clientes.fecha_cambio_contrasena,
    clientes.tipo_user,
    clientes.password,
    medidores.id AS medidor_id,
    medidores.id_usuario,
    medidores.sector,
    medidores.domicilio,
    medidores.n_medidor,
    servicios.id,
    servicios.n_servicio,
    servicios.estado
FROM clientes
INNER JOIN medidores ON medidores.id_usuario = clientes.id
LEFT JOIN servicios ON servicios.id_usuario = clientes.id
");

if (!$stmt) {
    echo "Error en la preparación de la consulta: " . $conn->error;
    exit;
}

$stmt->execute();

$result = $stmt->get_result();

if (!$result) {
    echo "Error en la ejecución de la consulta: " . $stmt->error;
    exit;
}
?>
<div class="container5">
    <div class="usuarios2">
        <div class="tabla-scroll">
            <table class="table table-striped tabla-fija">
                <thead>
                    <tr>
                        <th style="width: 7%;">ID Usuario</th>
                        <th style="width: 10%;">Nombre
                            <input type="text" id="filtroNombreUsuarios" class="filtroNombreUsuarios form-control filtro" placeholder="Nombre...">
                        </th>
                        <th style="width: 10%;">Apellido</th>
                        <th style="width: 12%;">Rut
                            <input type="text" id="filtroRutUsuarios" 
                            class="filtroRutUsuarios form-control filtro" placeholder="RUT...">
                        </th>
                        <th style="width: 8%;">Tipo Usuario</th>
                        <th style="width: 7%;">N° Servicio
                        <input type="text" id="filtroServicioUsuarios" class="filtroServicioUsuarios form-control filtro" placeholder="Nservicio...">
                        </th>
                        <th style="width: 6%;">Estado</th>
                        <th style="width: 9%;">N° Medidor</th>
                        <th style="width: 10%;">Sector</th>
                        <th style="width: 15%;">Domicilio</th>
                        <th style="width: 6%;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($fila = $result->fetch_assoc()): ?>
                        <tr class="text-center">
                            <td><?php echo htmlspecialchars($fila['id']); ?></td>
                            <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($fila['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($fila['rut']); ?></td>
                            <td><?php echo htmlspecialchars($fila['tipo_user']); ?></td>
                            <td><?php echo htmlspecialchars($fila['n_servicio']); ?></td>
                            <td><?php
    $estado = strtolower($fila['estado']); // lo paso a minúsculas por seguridad
    switch ($estado) {
        case 'activo':
            echo '<span class="indicador activo"></span> Activo';
            break;
        case 'corte en tramite':
            echo '<span class="indicador corte-tramite"></span> Corte en trámite';
            break;
        case 'cortado':
            echo '<span class="indicador cortado"></span> Cortado';
            break;
        default:
            echo '<span class="indicador" style="background-color: grey;"></span> Desconocido';
    }
    ?></td>

                            <td><?php echo htmlspecialchars($fila['n_medidor']); ?></td>
                            <td><?php echo htmlspecialchars($fila['sector']); ?></td>
                            <td><?php echo htmlspecialchars($fila['domicilio']); ?></td>
                            <td>
                                <button class="btn btn-primary ver-detalle" onclick="cambiarcontra(this, '<?php echo $fila['id']; ?>')">Cambiar</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="cambio" class="mt-3" style="display: none; align-items:center; width:15%; background-color:aliceblue; border-radius:15px;">
        <h4>Cambiar direcciones</h4>
        <form id="formCambioContra" action="cambiar_direccion.php" method="post" onsubmit="return desactivarBoton();">
            <input type="hidden" name="id" id="id_usuario">
            <label for="nuevo_domicilio">Nuevo domicilio:</label><br>
            <input type="text" name="nuevo_domicilio" id="nuevo_domicilio" style="width:80%; height:30px;" class="form-control" required><br>
            <label for="nuevo_sector">Nuevo sector</label><br>
            <input type="text" name="nuevo_sector" id="nuevo_sector" style="width:80%; height:30px;" class="form-control" required><br>
            <button type="submit" id="btnEnviar" class="btn btn-success">Cambiar</button>
        </form>
    </div>
</div>

    <?php
}

if ($seccion == 'solicitudes'){

  $stmt3= $conn->prepare("SELECT solicitudes_documentos.id,
    solicitudes_documentos.n_socio,
    solicitudes_documentos.fecha,
    solicitudes_documentos.tipo_documento,
    solicitudes_documentos.Detalle,
    solicitudes_documentos.rut,
    solicitudes_documentos.estado,
    solicitudes_documentos.correo,
    clientes.n_socio,
    clientes.rut,
    clientes.nombre,
    clientes.apellido
    FROM solicitudes_documentos
    INNER JOIN clientes ON solicitudes_documentos.rut = clientes.rut 
    ");
    $stmt3->execute();
    $result3= $stmt3->get_result();
    $estado= "En espera";
    if (!$stmt3){
        echo "Error: ";
    }
    
    ?>
    
   <div class="container5">
    <div class="usuarios2">
        <div class="tabla-scroll">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID solicitud</th>
                        <th>N°Socio</th>
                        <th>Rut</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Tipo de documento</th>
                        <th>Detalle</th>
                        <th>Correo</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acción</th>
                        <th>Rechazar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($fila = mysqli_fetch_assoc($result3)): ?>
                    <tr class="text-center">
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo ($fila['n_socio']< 1 )?'No socio': $fila['n_socio']; ?></td>
                        <td><?php echo $fila['rut'];?></td>
                        <td><?php echo $fila['nombre']; ?></td>
                        <td><?php echo $fila['apellido']; ?></td>
                        <td><?php echo $fila['tipo_documento']; ?></td>
                        <td><?php echo $fila['Detalle']; ?></td>
                        <td><?php echo ($fila['correo'] < 1)? 'Correo no registrado' : $fila['correo'];?></td>
                        <td><?php echo $fila['fecha']; ?></td>
                        <td><?php echo $fila['estado'] ;?></td>
                        <td>
                            <button class="btn btn-primary ver-detalle" id="boton1" onclick="verdetalle(this, '<?php echo $fila['id']; ?>')">Resolver</button>
                        </td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="id_solicitud" value="<?php echo $fila['id']; ?>">
                                <input type="hidden" name="accion" value="rechazar">
                                <button type="submit" class="btn btn-danger boton2" id="boton2" onclick="return confirm('¿Está seguro que desea rechazar la solicitud?');">Rechazar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="detalle-solicitud" style=" display: flex; justify-content: center;">
        <div id="detalle-solicitud" class="mt-3" style="display: none; width:40%; background-color:aliceblue; border-radius:15px;">
            <h4>Detalle solicitud</h4>
            <form id="formSolicitud" action="actualizar_solicitudes.php" method="post" enctype="multipart/form-data" onsubmit="return desactivarBoton();">
                <input type="hidden" name="id" id="id_solicitud">
                <input type="file" id="archivos" style="width: 90%;" name="archivos[]" multiple><br><br>
                <input type="text" id="detalle" style="width:90%;" name="detalle" placeholder="Ingrese el detalle de la respuesta"><br><br>
                <input type="mail" id="correo" style="width: 90%;" name="correo" placeholder="Ingrese el destinatario"><br><br>
                <button type="submit" class="btn btn-success">Enviar</button>
            </form>
        </div>
    </div>
</div>

<?php
 
}

if ($seccion == 'cambiar_contraseñas'){
     $stmt= $conn->prepare("SELECT clientes.id,
    clientes.n_socio,
    clientes.nombre,
    clientes.apellido,
    clientes.rut,
    clientes.fecha_cambio_contrasena,
    clientes.tipo_user,
    clientes.password
    FROM clientes");
    $stmt->execute();
    $result = $stmt->get_result();
    if(!$stmt){
        echo "Error al ejecutar la consulta";
    }

    ?>
    <div class="container5">
        <div class="usuarios2">
            <div class="tabla-scroll">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID Usuario</th>
                    <th>Nombre
                        <input type="text" id="filtroNombreContrasena" 
                        class="filtroNombreContrasena form-control filtro" style="width: 80px; height: 10px; font-size:10px;" placeholder="Nombre...">
                    </th>
                    <th>Apellido</th>
                    <th>Rut
                        <input type="text" id="filtroRutContrasena" class="filtroRutContrasena form-control filtro" style="width: 80px; height:10px; font-size:10px;" placeholder="RUT...">
                    </th>
                    <th>Tipo Usuario</th>
                    <th>Ultimo cambio</th>
                    <th>Cambiar contraseña</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila= mysqli_fetch_assoc($result)):?>
                    <tr class="text-center">
                        <td><?php echo $fila['id'];?></td>
                        <td><?php echo $fila['nombre'];?></td>
                        <td><?php echo $fila['apellido'];?></td>
                        <td><?php echo $fila['rut'];?></td>
                        <td><?php echo $fila['tipo_user'];?></td>
                        <td><?php echo ($fila['fecha_cambio_contrasena'] < 1)? 'Sin cambios' : $fila['fecha_cambio_contrasena'];?></td>
                        <td>
                            <button class="btn btn-primary ver-detalle" id="boton1" onclick="cambiarcontra(this, '<?php echo $fila['id']; ?>')">Cambiar</button>
                        </td>
                    </tr>
                    <?php endwhile;?>
            </tbody>
        </table>
    </div>
        </div>
        <div id="cambio" class="mt-3" style="display: none; align-items:center; width:15%; background-color:aliceblue; border-radius:15px;">
        <h4>Cambiar contraseña</h4>
        <form id="formCambioContra" action="cambiar_contrasena.php" method="post" onsubmit="return desactivarBoton();">
    <input type="hidden" name="id" id="id_usuario">
    <label for="nueva_contrasena">Nueva contraseña:</label><br>
    <input type="password" name="nueva_contrasena" id="nueva_contrasena" style="width:80%; height:30px; align-items:center; justify-content:center;" class="form-control" required><br>
    <button type="submit" id="btnEnviar" class="btn btn-success">Cambiar contraseña</button>
</form>

    </div>
    </div>
    <?php
}
if ($seccion == 'subir_noticias'){
    ?>
   <div class="container container6 mt-5">
  <div class="row">
    <!-- Formulario Noticias -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-4">Agregar Noticia</h3>
          <form action="guardar_noticia.php" method="post" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label">Título:</label>
              <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Contenido:</label>
              <textarea name="contenido" class="form-control" rows="4" required></textarea>
            </div>

            <div class="mb-3">
              <label class="form-label">Autor:</label>
              <input type="text" name="autor" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Imagen (opcional):</label>
              <input type="file" name="imagen" class="form-control" accept="image/png, image/jpeg, image/jpg, image/gif, image/webp">
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Formulario Reuniones -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-4">Agregar Reunión</h3>
          <form action="guardar_reunion.php" method="post">
            <div class="mb-3">
              <label class="form-label">Título:</label>
              <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Fecha:</label>
              <input type="date" name="fecha" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Nivel de importancia:</label>
              <select name="importancia" class="form-select" required>
                <option value="Baja">Baja</option>
                <option value="Media" selected>Media</option>
                <option value="Alta">Alta</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Lugar:</label>
              <input type="text" name="lugar" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Descripción (opcional):</label>
              <textarea name="descripcion" class="form-control" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Guardar Reunión</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
}
if ($seccion ==='nuevos_usuarios'){
    ?>

       <div class="container container6 mt-5">
  <div class="row">
    <!-- Formulario Noticias -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-4">Nuevo Usuario</h3>
          <form action="registroclientes.php" method="post">
            <div class="mb-3">
              <label class="form-label">Cliente:</label>
              <input type="text" name="nombrecliente" class="form-control" placeholder="Nombre cliente" required><br>
              <input type="text" name="apellidocliente" class="form-control" placeholder="Apellido Cliente" minlength="8" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Contactos:</label>
            <input type="email" name="correocliente" class="form-control" placeholder="Correo cliente" maxlength="300" minlength="5" required><br>
            <input type="number" name="contacto" class="form-control" pattern="\d{9}" maxlength="9" placeholder="912345678" title="Deben contener exactamente 9 digitos" required>
            </div>

            <div class="mb-3">
              <label class="form-label">RUT:</label>
               <input type="text" id="rut" name="rut" class="form-control" maxlength="12" pattern="\d{1,2}\.?\d{3}\.?\d{3}-[\dkK]" placeholder="12.345.678-5" title="Ingrese un RUT válido (formato: 12.345.678-5)" oninput="formatearRut(this)" required>
              
              <label class="form-label">Tipo usuario:</label>
              <select id="opciones" name="tipo_user" class="form-select" required onchange="mostrarInputSocio(this)">
                  <option value="">--Selecciona--</option>
                  <option value="Usuario">Usuario</option>
                  <option value="Socio">Socio</option>
              </select>
              <!--Input oculto-->
              <div id="input-socio" style="display:none; margin-top:10px;">
                  <label class="form-label">Numero de Socio</label>
                  <input type="text" name="numero_socio" class="form-control" placeholder="Ingrese numero de socio">
              </div>
            </div>
            <button type="submit" name="registrarcliene" class="btn btn-primary w-100">Registrar</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Formulario Reuniones -->
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="card-title mb-4">Agregar Medidor</h3>
          <form action="registroclientes.php" method="post">
            <div class="mb-3">
              <label class="form-label">N° Medidor:</label>
              <input type="text" name="n_medidor_nuevo" class="form-control" placeholder="Numero medidor" minlength="3" required><br>
              <input type="text" name="Sector" class="form-control" placeholder="Sector" minlength="8" required><br>
              <input type="text" name="Domicilio" class="form-control" placeholder="Domicilio" minlength="8" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Rut:</label>
              <input type="text" id="rut" name="rut" class="form-control" maxlength="12" pattern="\d{1,2}\.?\d{3}\.?\d{3}-[\dkK]" placeholder="12.345.678-5" title="Ingrese un RUT válido (formato: 12.345.678-5)" oninput="formatearRut(this)" required>
              <label class="form-label">N° Servicio</label>
              <input type="text" name="n_servicio" class="form-control" placeholder="N° Servicio">
            </div>
            <button type="submit" name="registrarmedidor" class="btn btn-primary w-100">Registrar</button>
          </form>
        </div>
      </div>
    </div>
    <script>
            function formatearRut(input) {
            let valor = input.value.replace(/\./g, '').replace('-', '').replace(/[^0-9kK]/g, '');
            if (valor.length > 1) {
                let cuerpo = valor.slice(0, -1);
                let dv = valor.slice(-1).toUpperCase();
                input.value = cuerpo
                .replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + dv;
            } else {
                input.value = valor;
            }
            }
        </script>
  </div>
    
</div>
      

    





<?php    
}


?>

</body>
    <script>
    function mostrarInputSocio(select) {
    const inputSocio = document.getElementById('input-socio');
    if (select.value === 'Socio') {
        inputSocio.style.display = 'block'; // muestra el input
    } else {
        inputSocio.style.display = 'none'; // oculta el input
    }
}
        function desactivarBoton() {
    const btn = document.getElementById('btnEnviar');
    btn.disabled = true;
    btn.innerText = 'Enviando...';
    return true;
}

  function cerrar_sesion() {
    if(confirm('¿Está seguro de cerrar sesión?')) {
      window.location.href = 'cerrar_sesion.php';
    }
  }
       
       function verdetalle(boton, idSolicitud) {
        // Mostrar el formulario
        const formulario = document.getElementById("detalle-solicitud");
        const idInput = document.getElementById("id_solicitud");

        if (formulario.style.display === "none") {
            formulario.style.display = "block"; // Mostrar el formulario
        }

        // Establecer el valor del id de la solicitud en el formulario
        idInput.value = idSolicitud;
    }
   function cambiarcontra(button, id) {
    // Mostrar el formulario
    document.getElementById("cambio").style.display = "block";

    // Rellenar el campo oculto con el ID del usuario
    document.getElementById("id_usuario").value = id;

    // Enfocar el campo de contraseña
    document.getElementById("nueva_contrasena").focus();
}

function desactivarBoton() {
    document.getElementById("btnEnviar").disabled = true;
    return true; // permite el envío del formulario
}
document.addEventListener("DOMContentLoaded", function () {
  const inputTicket = document.getElementById("filtroTicket");
  const selectEstado = document.getElementById("filtroEstado");
  const tabla = document.querySelector(".table tbody");

  // Función para filtrar la tabla
  function filtrarTabla() {
    const filtroTicket = inputTicket.value.trim();
    const filtroEstado = selectEstado.value.toLowerCase();

    Array.from(tabla.rows).forEach(row => {
      const ticket = row.cells[0].textContent.trim();
      const estado = row.cells[2].textContent.trim().toLowerCase();
      const fechaCreado = row.cells[3].textContent.trim();
      const fechaCerrado = row.cells[4].textContent.trim();

      let visible = true;

      // Filtro por Nº Ticket
      if (filtroTicket && ticket !== filtroTicket) {
        visible = false;
      }

      // Filtro por Estado
      if (filtroEstado && estado !== filtroEstado) {
        visible = false;
      }

      // Mostrar u ocultar la fila
      row.style.display = visible ? "" : "none";
    });
  }

  // Evento para los filtros
  inputTicket.addEventListener("input", filtrarTabla);
  selectEstado.addEventListener("change", filtrarTabla);
});
document.addEventListener("DOMContentLoaded", function () {
    
  const filtroNombreUsuarios = document.getElementById("filtroNombreUsuarios");
  const filtroRutUsuarios = document.getElementById("filtroRutUsuarios");
  const filtroServiciosUsuarios = document.getElementById("filtroServicioUsuarios");
  const tablaUsuarios = document.querySelector(".container5 .table tbody");

  function filtrarUsuarios() {
    const nombreValor = filtroNombreUsuarios.value.toLowerCase().trim();
    const rutValor = filtroRutUsuarios.value.toLowerCase().trim();
    const nservicioValor= filtroServiciosUsuarios.value.toLowerCase().trim();

    Array.from(tablaUsuarios.rows).forEach(row => {
      const nombre = row.cells[1].textContent.toLowerCase().trim(); // columna Nombre
      const rut = row.cells[3].textContent.toLowerCase().trim(); // columna RUT
      const n_servicio = row.cells[5].textContent.toLowerCase().trim(); // columna N socio
      let visible = true;

      if (nombreValor && !nombre.includes(nombreValor)) {
        visible = false;
      }

      if (rutValor && !rut.includes(rutValor)) {
        visible = false;
      }
      if (nservicioValor && !n_servicio.includes(nservicioValor)){
      visible = false;
      }

      row.style.display = visible ? "" : "none";
    });
  }

  filtroNombreUsuarios.addEventListener("input", filtrarUsuarios);
  filtroRutUsuarios.addEventListener("input", filtrarUsuarios);
  filtroServicioUsuarios.addEventListener("input",filtrarUsuarios);
  
});
document.addEventListener("DOMContentLoaded",function(){
  //FILTRO PARA CAMBIAR CONTRASENA
  
  const filtroNombreContrasena = document.querySelector(".filtroNombreContrasena");
  const filtroRutContrasena= document.querySelector(".filtroRutContrasena");
  const tablaContrasenas = document.querySelector(".container5 .table tbody");
  
  function filtrarContrasenas(){
      const nombreValor = filtroNombreContrasena.value.toLowerCase().trim();
      const rutValor = filtroRutContrasena.value.toLowerCase().trim();
      
      Array.from(tablaContrasenas.rows).forEach(row => {
          const nombre = row.cells[1].textContent.toLowerCase().trim();
          const rut = row.cells[3].textContent.toLowerCase().trim();
          let visible= true;
          if (nombreValor && !nombre.includes(nombreValor)) {visible = false;}
          if(rutValor && !rut.includes(rutValor)) {visible = false;}
          
          row.style.display = visible ? "" : "none";
      });
  }
  filtroNombreContrasena.addEventListener("input",filtrarContrasenas);
  filtroRutContrasena.addEventListener("input",filtrarContrasenas);
});

</script>


</html>