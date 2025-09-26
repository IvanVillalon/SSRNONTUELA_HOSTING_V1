<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/conexion.php';


// Establecer charset utf8 para evitar problemas de codificación
$conn->set_charset("utf8");

// Recibir datos POST con trim para evitar espacios extras
$titulo = trim($_POST['titulo'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$importancia = trim($_POST['importancia'] ?? '');
$lugar = trim($_POST['lugar'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');

// Validar datos básicos
if (empty($titulo) || empty($fecha) || empty($importancia) || empty($lugar)) {
    die("Error: Por favor completa todos los campos obligatorios.");
}

// Validar formato fecha (opcional pero recomendable)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    die("Error: Formato de fecha inválido. Use AAAA-MM-DD.");
}

// Generar fecha actual para fecha_creacion
$fecha_creacion = date('Y-m-d H:i:s');

// Preparar la inserción
$sql = "INSERT INTO reuniones (titulo, fecha, importancia, lugar, descripcion, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en la preparación de la consulta: " . $conn->error);
}

// Bind y ejecución
$stmt->bind_param("ssssss", $titulo, $fecha, $importancia, $lugar, $descripcion, $fecha_creacion);

if ($stmt->execute()) {
    echo "Reunión guardada correctamente.";
    echo '<br><a href="admin.php">Volver</a>';  // Cambia admin.php a donde quieras
} else {
    echo "Error al guardar la reunión: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
