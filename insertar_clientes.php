<?php
require 'conexion.php';

// Capturar los datos del formulario
$n_socio = $_POST['n_socio'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$rut = $_POST['rut'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$tipo_user = $_POST['tipo_user'];

// Iniciar transacción
mysqli_begin_transaction($conn);
date_default_timezone_set('America/Santiago');

$query = "INSERT INTO clientes (n_socio, nombre, apellido, rut, password, tipo_user)
          VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
$stmt->bind_param("ssssss", $n_socio, $nombre, $apellido, $rut, $password, $tipo_user);

if ($stmt->execute()) {
    mysqli_commit($conn); // 🔴 CONFIRMAR LA TRANSACCIÓN
    echo "✅ Cliente registrado correctamente.";
} else {
    mysqli_rollback($conn); // 🔄 REVERTIR EN CASO DE ERROR
    echo "❌ Error al registrar cliente: " . $conn->error;
}
?>
