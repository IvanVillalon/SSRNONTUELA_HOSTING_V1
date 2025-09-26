<?php
session_start();
session_unset();
session_destroy();
header("Location: ../login_operario.php"); // Subir un nivel para llegar al login operario
exit();
