<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "localhost";
$username = "ssrnontu_m5admin";            // Usuario de la base de datos
$password = "Pm20##25aPL@55Z8";  // Contraseña correcta
$dbname = "ssrnontu_ssr_nontuela"; // Nombre de la base de datos

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
} else {
    echo "¡Conexión exitosa a la base de datos!";
}

$conn->close();
?>
