<?php
session_name("USUARIO_SESSION");
session_start();
date_default_timezone_set('America/Santiago');
require_once __DIR__ . '/admin/conexion.php';

require_once 'validar_sesion.php';
verificarInactividad();
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] !== 'socio' && $_SESSION['rol'] !== 'usuario')) {
    // Sin permiso para acceder a esta página
    header('Location: login.php');
    session_destroy();
    exit();
}


// Generar token si no existe
if (empty($_SESSION['ticket_token'])) {
    $_SESSION['ticket_token'] = bin2hex(random_bytes(32));
}

// Mostrar mensaje de éxito (si viene del ticket)
if (isset($_SESSION['mensaje_ticket'])) {
    echo "<script>alert('{$_SESSION['mensaje_ticket']}');</script>";
    unset($_SESSION['mensaje_ticket']);
}
$ID= $_SESSION['id'];
$sql = "SELECT * FROM noticias ORDER BY fecha_publicacion DESC";
$resultado = $conn->query($sql);
$activo = true;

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
    <link rel="stylesheet" href="./estilos.css">
    


    <title>SSR Nontuela</title>
  

</head>
<style>
    body {
            background-image: url('phill-brown-NdIJVOuFNNI-unsplash.jpg');
            background-size: cover;         /* Ajusta la imagen al tamaño de la pantalla */
            background-repeat: no-repeat;   /* Evita que se repita */
            background-position: center;    /* Centra la imagen */
        }
        h4{
            color: #fff;
        }
      /* Cada sección dentro del flex */
    .flex-container > section {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      padding: 1.5rem;
      color: #000;
      max-height: 450px;
      overflow-y: auto;
      flex: 1; /* igual ancho */
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
      align-items:center;
      justify-content:center;
    }
    .flex-container{
    display:flex;
    gap:20px;
    }
    .noticias,
.reuniones {
    flex: 1; /* que ocupen el mismo ancho */
    min-width: 300px; /* evita que se achiquen demasiado */
}

    /* Títulos */
    .flex-container h4 {
      margin-bottom: 1rem;
    }
    /* Imagenes en noticias */
    .noticias img {
      max-width: 100%;
      border-radius: 8px;
      margin-bottom: 0.5rem;
    }
    /* Artículos en ambas secciones */
    .article {
      margin-bottom: 1.5rem;
    }
    .article hr {
      border: none;
      border-top: 1px solid #ccc;
      margin: 0.5rem 0;
    }
    /* Texto pequeño en reuniones */
    .reuniones small {
      display: block;
      margin-bottom: 0.2rem;
      font-weight: 600;
    }

  @media (max-width: 768px) {
   .flex-container {
        flex-direction: column;
        align-items:center;
        text-align:center;
    }
    .noticias{
        min-height:400px;
  }
  .reuniones{
      max-height:400px;
  }
   .main.container {
        min-height: 100vh; /* Ocupa toda la altura de la pantalla */
        display: flex;
        justify-content: center; /* Centrar horizontalmente */
        align-items: center; /* Centrar verticalmente */
        text-align: center; /* Centrar texto */
        flex-direction: column; /* Apilar elementos */
    }

  .custom-carousel-width img {
    max-height: 400px;
    object-fit: cover;
    width: 100%;
  }
}
  @media (min-width: 992px) {
      .row-equal {
        display: flex;
        gap: 2rem;
      }

      .row-equal > div {
        flex: 1;
        display: flex;
        flex-direction: column;
      }

      .noticias,
      .reuniones {
        height: 200px;
      }
     
    }
</style>
<body>
 
<nav class="navbar navbar-expand-lg navbar-dark  fixed-top shadow-sm" style="background-color: rgb(58, 96, 174);">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="?seccion=inicio">
            <img src="LOGO.png" alt="Logo APR" width="60" height="60" class="me-2">
            <h6 class="titulo-apr">SSR NONTUELA</h6>

        </a>
        <span class="d-lg-none text-white ms-2 small nombre">
    👤 <?php echo htmlspecialchars($_SESSION['nombre'])?>;

</span>

      <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavbar" aria-controls="menuNavbar" aria-expanded="false" aria-label="Toggle navigation">
  <span class="toggler-bar"></span>
  <span class="toggler-bar"></span>
  <span class="toggler-bar"></span>
</button>

       <div class="collapse navbar-collapse" id="menuNavbar">
    <ul class="navbar-nav ms-auto">
        <li class="nav-item">
            <a class="nav-link" href="?seccion=inicio">
               <!-- Casa (inicio) -->
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
              <path d="M3 9.75L12 3l9 6.75V21a1.5 1.5 0 01-1.5 1.5H4.5A1.5 1.5 0 013 21V9.75z"/>
            </svg>

                Inicio
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="?seccion=solicitud_documento">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
              <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
              <polyline points="14 2 14 8 20 8"/>
            </svg>
                Solicitud Documento
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="?seccion=solicitar_arranque">
                 <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
              <rect x="9" y="2" width="6" height="4" rx="1"/>
              <path d="M9 6v14a2 2 0 002 2h2a2 2 0 002-2V6"/>
            </svg>
                Solicitud Factibiliad de agua
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="?seccion=solicitar_reparacion">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="3"/>
              <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33h.01A1.65 1.65 0 0012 5.6V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51z"/>
            </svg>
                Solicitar Reparacion
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="?seccion=actualizar_datos">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
              <polyline points="1 4 1 10 7 10"/>
              <polyline points="23 20 23 14 17 14"/>
              <path d="M20.49 9a9 9 0 11-5.58-5.58"/>
            </svg>
                Actualizar Datos
             </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="?seccion=cambio_contraseña">
                Cambiar Contraseña
            </a>
        </li>
        
       <li class="nav-item">
        
    <a class="nav-link" href="cerrar_sesion.php">
        
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icono-nav" viewBox="0 0 24 24">
      <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
      <polyline points="16 17 21 12 16 7"/>
      <line x1="21" y1="12" x2="9" y2="12"/>
    </svg>
        Cerrar Sesión
    </a>
</li>
<li class="nav-item d-flex align-items-center mx-2 text-white">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="me-1" viewBox="0 0 16 16">
        <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3z"/>
        <path fill-rule="evenodd" d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
    </svg>
    <span class="span"><?php echo htmlspecialchars( $_SESSION['nombre']); ?></span>
</li>
    </ul>
</div>

    </div>
</nav>
<?php

$seccion = $_GET['seccion'] ?? 'inicio';
 if ($seccion == 'inicio') {
        ?>
        <div class="container d-flex flex-column justify-content-center align-items-center" style="min-height: 70vh; text-align:center; align-items:center; ">
        <h1 class="display-4 mb-3" id="titulo-bienvenida" style="font-size: 20px;">¡Bienvenido a APR Nontuela!  <?php echo htmlspecialchars($_SESSION['nombre']) . '<br>'.'N°Socio(' . htmlspecialchars($_SESSION['n_socio']) .')'?></h1>
    
  <main class="container">

    <div class="flex-container">

      <section class="noticias" aria-label="Noticias recientes">
        <h4 class="text-primary"><i class="fa-solid fa-newspaper"></i> Noticias APR</h4>
        <?php
        $sql = "SELECT * FROM noticias ORDER BY fecha_publicacion DESC LIMIT 5";
        $resultado = $conn->query($sql);
        if ($resultado && $resultado->num_rows > 0) {
           while ($noticia = $resultado->fetch_assoc()) {
      $ruta_fisica = __DIR__ . '/admin/uploads/noticias/' . $noticia['imagen'];
      if (!file_exists($ruta_fisica) || empty($noticia['imagen'])) {
          $imgPath = '/admin/uploads/noticias/default.jpg';
      } else {
          $imgPath = '/admin/uploads/noticias/' . $noticia['imagen'];
      }
      ?>
      <article>
        <img src="<?= htmlspecialchars($imgPath) ?>" alt="Imagen noticia" loading="lazy" />
        <h5><?= htmlspecialchars($noticia['titulo']) ?></h5>
        <small><?= date('d/m/Y', strtotime($noticia['fecha_publicacion'])) ?></small>
        <p><?= nl2br(htmlspecialchars($noticia['contenido'] ?? $noticia['descripcion'] ?? '')) ?></p>
        <hr />
      </article>
            <?php
            }
        } else {
            echo "<p>No hay noticias para mostrar.</p>";
        }
        ?>
      </section>

      <section class="reuniones" aria-label="Reuniones">
        <h4 class="text-primary"><i class="fa-solid fa-calendar-days"></i> Reuniones</h4>
        <?php 
        $sql= "SELECT * FROM reuniones ORDER BY fecha DESC LIMIT 5";
        $resultado = $conn->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
          while ($reunion = $resultado->fetch_assoc()) {
            $fecha_formateada = date("d/m/Y", strtotime($reunion['fecha']));
            ?>
            <article>
              <h5><?= htmlspecialchars($reunion['titulo']) ?></h5>
              <small><strong>Fecha:</strong> <?= $fecha_formateada ?></small>
              <small><strong>Importancia:</strong> <?= htmlspecialchars($reunion['importancia']) ?></small>
              <small><strong>Lugar:</strong> <?= htmlspecialchars($reunion['lugar']) ?></small>
              <?php if (!empty($reunion['descripcion'])): ?>
                <p><?= nl2br(htmlspecialchars($reunion['descripcion'])) ?></p>
              <?php endif; ?>
              <hr>
            </article>
            <?php
          }
        } else {
          echo "<p>No hay reuniones para mostrar.</p>";
        }
        ?>
      </section>

    </div>

   
  </main>
        </div>
        <?php
        
    }
    if ($seccion == 'solicitud_documento') {
        ?>
        <!-- Formulario de registro de cliente -->
        <div class="login-container3" >
            <form action="solicitud_documentos/solicitud_documentos.php" method="POST">
                <h3 class="titulo-animado mb-4 text-center">Solicitud de documento</h3>
                <div class="mb-3">
                    <label class="form-label">Tipo de documento</label>
                    <input type="text" name="tipo-documento" class="form-control" placeholder="Ingrese el tipo de documento">
                </div>
                <div class="mb-3">
                    <label class="form-label">Detalle de solicitud</label>
                    <input type="text" name="detalle-documento" class="form-control" placeholder="Ingrese el detalle de lo que solicita" minlength="3" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Correo</label>
                    <input type="email" name="correocontacto" class="form-control" placeholder="Correo de contacto"  maxlength="300" minlength="2" title="Ingrese un correo válido" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contacto</label>
                    <input type="text" name="contacto" class="form-control" pattern="\d{9}" maxlength="9" placeholder="912345678" title="Debe contener exactamente 9 dígitos" required>
                </div>
                <button type="submit" name="solicitar-doc" class="btn btn-primary w-100">Solicitar</button>
            </form>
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
<?php
    } elseif ($seccion == 'solicitar_arranque') {
        ?>
        <!-- Formulario de registro de venta -->
        <div class="caja-arranque">
  <!-- Contenedor de las dos cajas de requisitos -->
  <div class="info-boxes">
    <div class="login-container">
      <strong>Dueño</strong>
      <p>
        Requisitos:<br>
        - Fotocopia cédula de identidad<br>
        - Fotocopia escritura de la propiedad<br>
        - Firma de solicitud de factibilidad (En oficinas APR)
      </p>
    </div>
    <div class="login-container">
      <strong>Arrendatario/Otro</strong>
      <p>
        Requisitos:<br>
        - Fotocopia cédula de identidad del dueño y postulante<br>
        - Fotocopia escritura del dueño<br>
        - Autorización escrita para instalar servicio<br>
        - Firma de solicitud (En oficinas APR)
      </p>
    </div>
  </div>


  <div class="login-container2">
    <form action="solicitud.php" method="POST" enctype="multipart/form-data" class="container mt-3">
      <div class="mb-3">
        <label for="opciones" class="form-label">Usted es:</label>
        <select id="opciones" name="tipocliente" class="form-select" required>
          <option value="">-- Selecciona --</option>
          <option value="Dueño">Dueño</option>
          <option value="Arrendatario">Arrendatario / Otro</option>
        </select>
      </div>
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre:</label>
        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ingrese su nombre" required>
      </div>
      <div class="mb-3">
        <label for="rut" class="form-label">RUT:</label>
        <input type="text" id="rut" name="rut" class="form-control" maxlength="12"
          pattern="\d{1,2}\.?\d{3}\.?\d{3}-[\dkK]" placeholder="12.345.678-5"
          title="Ingrese un RUT válido" oninput="formatearRut(this)" required>
      </div>
      <div class="mb-3">
        <label for="images" class="form-label">Adjuntar:</label>
        <input type="file" name="images[]" id="images" class="form-control" accept="image/*" multiple required>
      </div>
      <button type="submit" name="enviar" class="btn btn-primary">Enviar</button>
    </form>
  </div>
</div>
FALTA VALIDAR CON SSR-->


        <?php
        /*----------------------------------------------------------------------------------------------------------------------------------------------------*/
    } elseif ($seccion == 'solicitar_reparacion') {
    
    $resultado = null;
    $stmt= $conn-> prepare("SELECT * FROM tickets WHERE usuario = ? ORDER BY Creado DESC");

    $stmt->bind_param("s",$ID);
    $stmt->execute();
    $resultado= $stmt->get_result();
        
    
?>

   <div class="caja-reparacion">
    <!-- Columna izquierda: Formulario -->
    <div class="login-container">
        <h3 class="titulo-animado mb-4 text-center">Generar Ticket</h3>
        <form action="ticket.php" method="POST">
    <input type="hidden" name="seccion" value="solicitar_reparacion">

    <label>Asunto:</label>
    <select id="opciones" name="asunto" class="form-select" required>
        <option value="">-- Selecciona --</option>
        <option value="Reparacion">Reparacion</option>
        <option value="Visita">Visita</option>
        <option value="Otro">Otro</option>
    </select>

    <label for="descripcion_motivo" class="form-label">Descripcion motivo:</label>
    <input type="text" class="form-control" id="descripcion_motivo" name="descripcion_motivo"
        placeholder="Describa la razon del ticket"
        value="<?php echo htmlspecialchars($_GET['descripcion_motivo'] ?? '', ENT_QUOTES); ?>">

    <label for="fecha_inicio" class="form-label">Inicio del problema:</label>
    <input type="datetime-local" class="form-control" id="fecha_inicio" name="fecha_inicio"
        value="<?php echo htmlspecialchars($_GET['fecha_inicio'] ?? '', ENT_QUOTES); ?>">
    <label for="n_medidor" class="form-label">Numero medidor:</label>
    <select name="n_medidor" class="form-select" required>
  <option value="">-- Selecciona un medidor --</option>
  <?php foreach ($_SESSION['medidores'] as $medidor): ?>
    <option value="<?= htmlspecialchars($medidor['n_medidor']) ?>">
      <?= "Medidor " . htmlspecialchars($medidor['n_medidor']) . " - " . htmlspecialchars($medidor['domicilio']) ?>
    </option>
  <?php endforeach; ?>
</select>


    <button type="submit" class="btn btn-primary w-100 mt-3">Generar Ticket</button>
    <input type="hidden" name="ticket_token" value="<?php echo $_SESSION['ticket_token']; ?>">

</form>

    </div>
    <div class="login-container">
    <h2 class="text-center">Tickets Generados</h2>
    <div class="tabla-scroll">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Nº Ticket</th>
                    <th>Asunto</th>
                    <th>Estado</th>
                    <th>Creado</th>
                    <th>Cerrado</th>
                </tr>
            </thead>
            <tbody>
                <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
                <tr class="text-center">
                    <td><?php echo $fila['N_ticket']; ?></td>
                    <td><?php echo $fila['Asunto']; ?></td>
                    <td><?php echo $fila['Estado']; ?></td>
                    <td><?php echo $fila['Creado']; ?></td>
                    <td><?php echo ($fila['Cerrado'] < 1) ? 'Sin cierre' : $fila['Cerrado']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

   </div>



<script>
    function formatearRut(input) {
        let valor = input.value.replace(/\./g, '').replace('-', '').replace(/[^0-9kK]/g, '');
        if (valor.length > 1) {
            let cuerpo = valor.slice(0, -1);
            let dv = valor.slice(-1).toUpperCase();
            input.value = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + dv;
        } else {
            input.value = valor;
        }
    }
</script>

<?php
    } 
/*------------------------------------------------------------------------------------------------------------------------------------------------------*/

if ($seccion == 'cambio_contraseña') {


// Asumiendo que ya tienes la conexión a la base de datos

$seccion = 'cambio_contraseña';
$resultado = null;
$filtro = "";
$rut_cliente = "";
$ver_todos = !empty($_GET['ver_todos']);

if (!empty($_GET['rut_cliente']) || $ver_todos) {
    if ($ver_todos) {
        $filtro = "";
    } else {
        $rut_cliente = mysqli_real_escape_string($conn, $_GET['rut_cliente']);
        $filtro = "WHERE Rut LIKE '%$rut_cliente%'";
    }

    $consulta = "SELECT * FROM clientes $filtro ORDER BY Nombre ASC";
    $resultado = mysqli_query($conn, $consulta);
}
?>

    <div class="container_cambio_contraseña">
        <form method="POST" action="cambio_contrasena.php" class="form-group">
            <div class="card-2 bg-light p-4 shadow mt-4">
                <div class="table-responsive-sm">
                    <table class="table table-hover table-sm tabla-titulo" >
                        <thead class="table-primary text-center">
                            <tr>
                                <th>Rut</th>
                                <th>Nombre</th>
                                <th>Ultimo cambio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="text-center">
                                <td><?php echo $_SESSION['usuario']; ?></td>
                                <td><?php echo $_SESSION['nombre']; ?></td>
                                <td><?php echo $_SESSION['fecha_cambio_contrasena'];?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Formulario oculto que se muestra al presionar el botón -->
                <div id="contenedorSelect" style="display: none;" class="mt-2">
                    <label for="opciones">Cambiar contraseña:</label>
                    <input type="password" name="nueva-contraseña" id="nueva-contraseña" placeholder="contraseña" required>
                    <button type="submit" class="btn btn-success mt-2">Guardar Cambios</button>
                </div>

                <!-- Botón para mostrar el formulario -->
                <button type="button" class="btn btn-danger w-100 mt-3" onclick="mostrarSelect()">Actualizar Datos</button>
                <p class="prueba">En caso de olvidar su contraseña, contactarse con las oficinas de SSR Nontuela</p>
            </div>
        </form>
    </div>

<script>
    // Función para formatear el RUT
    function formatearRut(input) {
        let valor = input.value.replace(/\./g, '').replace('-', '').replace(/[^0-9kK]/g, '');
        if (valor.length > 1) {
            let cuerpo = valor.slice(0, -1);
            let dv = valor.slice(-1).toUpperCase();
            input.value = cuerpo.replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '-' + dv;
        } else {
            input.value = valor;
        }
    }


</script>


<?php
}if ($seccion == 'actualizar_datos') {
    // Asegúrate de que la sesión está iniciada
    
    ?>

  <div class="container">
    <form method="POST" action="actualizar_datos.php" class="form-group">
        <div class="card bg-light p-4 shadow mt-4">
            <div class="row">
                <div class="col-12 text-center mb-3">
                    <h4 style="color: #03070c;">Datos de Usuario</h4>
                </div>
                <!-- Mostrar datos del usuario -->
                <div class="col-12 mb-2">
                    <strong>Rut:</strong> <?php echo $_SESSION['usuario']; ?>
                </div>
                <div class="col-12 mb-2">
                    <strong>Nombre:</strong> <?php echo $_SESSION['nombre']; ?>
                </div>
                <div class="col-12 mb-2">
                    <strong>Apellido:</strong> <?php echo $_SESSION['apellido']; ?>
                </div>
                <div class="col-12 mb-2">
                    <strong>Correo:</strong> <?php echo $_SESSION['correo']; ?>
                </div>
                <div class="col-12 mb-2">
                    <strong>Número contacto:</strong> <?php echo $_SESSION['contacto']; ?>
                </div>
            </div>

            <!-- Formulario oculto que se muestra al presionar el botón -->
            <div id="contenedorSelect" style="display: none;" class="mt-3">
                <label for="opciones">Actualizar datos de contacto:</label>
                <div class="mb-2">
                    <input type="email" name="nuevo-email" id="nuevo-email" placeholder="Nuevo Correo electrónico" class="form-control" required>
                </div>
                <div class="mb-2">
                    <input type="text" name="nuevo-numero" id="nuevo-numero" pattern="\d{9}" maxlength="9" placeholder="Nuevo número (912345678)" title="Debe contener exactamente 9 dígitos" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success mt-2">Guardar Cambios</button>
            </div>

            <!-- Botón para mostrar el formulario -->
            <button type="button" class="btn btn-danger w-100 mt-3" onclick="mostrarSelect()">Actualizar Datos</button>
            <p class="info_actualizar_datos">Es de su responsabilidad ingresar de manera correcta los datos de contacto</p>
        </div>
    </form>
</div>
    <!-- Script para mostrar el formulario oculto -->
    <script>
        function mostrarSelect() {
            document.getElementById("contenedorSelect").style.display = "block";
        }
    </script>

<?php
}
?>


<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vanta/dist/vanta.waves.min.js"></script>
<script>
document.getElementById('contenedorSelect').addEventListener('submit', function(e) {
  e.preventDefault(); // Evita que el formulario se recargue
  document.getElementById('contenedorSelect').style.display = 'block'; // Muestra el select

});
</script>
<script>
function mostrarSelect() {
    document.getElementById('contenedorSelect').style.display = 'block';
}
</script>

<script>
  lucide.createIcons();
</script>

 


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<footer class="footer mt-auto py-3 bg-dark text-white text-center">
  <div class="container">
    <p class="mb-0">&copy; 2025 SSR NONTUELA. Todos los derechos reservados. / Desarrollado por Iván Villalón</p>
  </div>
</footer>

</html>