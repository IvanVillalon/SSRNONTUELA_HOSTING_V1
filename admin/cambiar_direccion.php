<?php
require 'conexion.php';
    $id_usuario= $_POST['id'];
    $nuevo_sector= $_POST['nuevo_sector'];
    $nuevo_domicilio= $_POST['nuevo_domicilio'];
    
    echo $id_usuario .$nuevo_sector .$nuevo_domicilio;
?>