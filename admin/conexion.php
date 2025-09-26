<?php
$host = "localhost";
$user = "root";    // Usuario de MySQL local
$password = "";    // Contraseña de root en XAMPP (normalmente vacía)
$dbname = "ssr_nontuela";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
/*
echo "✅ Conexión exitosa a $dbname";
*/
?>
