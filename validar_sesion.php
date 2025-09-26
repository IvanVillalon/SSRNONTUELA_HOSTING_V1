<?php
require_once __DIR__ . '/admin/conexion.php';

function verificarInactividad() { // por defecto: 10 minutos
   $tiempo_max_inactivo = 400;

    // Verificar que el usuario esté logueado
    if (!isset($_SESSION['id'])) {
        header("Location: login.php");
        exit();
    }

    // Verificar si hay registro de último acceso
    if (isset($_SESSION['ultimo_acceso'])) {
        $inactividad = time() - $_SESSION['ultimo_acceso'];

        if ($inactividad > $tiempo_max_inactivo) {
            
            if ($_SESSION['rol'] === 'operario'){
            echo "<script>
                alert('Tu sesión ha expirado por inactividad.');
                window.location.href = 'login_operario.php';
            </script>";
            exit();
            } elseif($_SESSION['rol']=== 'admin'){
                 echo "<script>
                alert('Tu sesión ha expirado por inactividad.');
                window.location.href = 'login_operario.php';
            </script>";
            exit();
            } elseif($_SESSION['rol']=== 'socio'){
                echo "<script>
                alert('Tu sesión ha expirado por inactividad.');
                window.location.href = 'login.php';
            </script>";
            exit();
            }elseif($_SESSION['rol']=== 'usuario'){
                 echo "<script>
                alert('Tu sesión ha expirado por inactividad.');
                window.location.href = 'login.php';
            </script>";
            exit();
            }
            session_unset();
            session_destroy();
            exit();
        }
    }

    // Actualizar el tiempo del último acceso
    $_SESSION['ultimo_acceso'] = time();
}
?>
