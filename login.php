<?php
session_name("USUARIO_SESSION");
session_start();
require_once __DIR__ . '/admin/conexion.php'; // Ajusta ruta si es necesario
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" sizes="100x100" type="image/png" href="../LOGO.png">
    
  <meta charset="UTF-8" />
  <title>Iniciar Sesión - APR NONTUELA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap + Fuentes -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <style>
    * {
      margin: 0; padding: 0; box-sizing: border-box;
    }
    html, body {
      height: 100%;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
      color: white;
      background: #0b2a4a; /* fallback background color */
    }
    
    .header {
      background-color: rgba(0,0,0,0.7);
      padding: 1rem;
      color: white;
      height: 60px;
      display: flex;
      align-items: center;
      justify-content: center;
      position: sticky;
      top: 0;
      z-index: 10;
    }
    .header h3 {
      font-weight: 700;
      margin: 0 auto;
      position: relative;
    }
    .btn-login {
      position: absolute;
      right: 20px;
      font-size: 0.9rem;
      padding: 6px 12px;
      cursor: pointer;
      color: #000;
    }
    .container {
      max-width: 1140px;
      margin-top: 1.5rem;
      margin-bottom: 2rem;
    }

    /* Contenedor flex para noticias + reuniones */
    .flex-container {
      display: flex;
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    /* Cada sección dentro del flex */
    .flex-container > section {
      background-color: rgba(255, 255, 255, 0.95);
      border-radius: 10px;
      padding: 1.5rem;
      color: #000;
      max-height: 550px;
      overflow-y: auto;
      flex: 1; /* igual ancho */
      box-shadow: 0 4px 10px rgba(0,0,0,0.15);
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
    article {
      margin-bottom: 1.5rem;
    }
    article hr {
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

    /* Login */
    .login-container {
      background-color: rgba(41, 70, 130, 0.95);
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.7);
      max-width: 400px;
      margin: 0 auto 2rem auto;
      color: white;
      display: none;
    }
    label {
      font-weight: 600;
      color: #fff;
    }
    input[type='text'], input[type='password'] {
      border-radius: 6px;
      border: 1px solid #ced4da;
      padding: 0.5rem 1rem;
      margin-bottom: 1rem;
      width: 100%;
      font-size: 1rem;
    }
    button.submit-btn {
      background-color: #3a60ae;
      border: none;
      color: white;
      padding: 0.75rem;
      font-weight: 600;
      font-size: 1rem;
      width: 100%;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    button.submit-btn:hover {
      background-color: #2b4584;
      transform: scale(1.05);
    }

    /* Footer */
    .PIE {
      text-align: center;
      margin-top: 2rem;
      color: #ced4da;
      opacity: 0.85;
      font-size: 0.9rem;
    }
    .PIE img {
      max-width: 100px;
      display: block;
      margin: 0 auto 0.5rem auto;
    }
    
.footer {
  background-color: #3650c1;
  font-size:small;
  color: white;
  text-align: center;
  position: fixed;
  bottom: 0;
  height: 5%;
  padding: auto;
  width: 100%;
}

    /* Responsive: apilar en móvil */
    @media (max-width: 768px) {
      .flex-container {
        flex-direction: column;
      }
      .flex-container > section {
        max-height: none;
      }
      .btn-login {
        position: static;
        margin-top: 1rem;
        align-self: center;
      }
      .footer{
          font-size:9px;
      }
    }
  </style>
</head>
<body>
  <!-- 🔥 ALERTA DE ERROR -->
<?php if (isset($_SESSION['error'])): ?>
<script>
    alert("<?= addslashes($_SESSION['error']); ?>");
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("loginForm").style.display = "block";
    });
</script>
<?php unset($_SESSION['error']); endif; ?>
<!-- FIN ALERTA -->
  <header class="header">
    <h3>APR NONTUELA</h3>
    <button class="btn btn-light btn-login" onclick="toggleLogin()">Login</button>
  </header>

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

    <section class="login-container" id="loginForm" aria-label="Formulario de inicio de sesión">
      <h2 class="text-center mb-4">Iniciar Sesión</h2>
      <form action="validar_login.php" method="post" autocomplete="off">
        <label for="rut">Rut Usuario:</label>
        <input type="text" id="rut" name="rut" maxlength="12" pattern="\d{1,2}\.?\d{3}\.?\d{3}-[\dkK]" placeholder="12.345.678-5" title="Ingrese un RUT válido" required autofocus />
        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required />
        <button type="submit" class="submit-btn">Iniciar sesión</button>
      </form>
    </section>

  </main>

  <footer class="PIE">
    <img src="../LOGO.png" alt="Logo APR Nontuela" />
    <p>APR NONTUELA</p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/vanta/dist/vanta.waves.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Fondo animado Vanta Waves
    VANTA.WAVES({
      el: "#fondo3d",
      mouseControls: true,
      touchControls: true,
      color: 0x0b2a4a,
      waveHeight: 20,
      waveSpeed: 1,
      zoom: 1.2
    });

    // Mostrar / ocultar login al hacer click
    function toggleLogin() {
      const form = document.getElementById('loginForm');
      if (form.style.display === 'block') {
        form.style.display = 'none';
      } else {
        form.style.display = 'block';
        form.scrollIntoView({behavior: 'smooth'});
      }
    }
  </script>
 
</body>
 <footer class="footer mt-auto py-3 bg-dark text-white text-center">
  
    <p class="mb-0">&copy; 2025 SSR NONTUELA. Todos los derechos reservados. / Desarrollado por Iván Villalón</p>
</footer>
</html>

