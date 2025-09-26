<?php
session_start();
require'conexion.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $nueva_contrasena = $_POST['nueva_contrasena'] ?? null;

    if (!$id || !$nueva_contrasena) {
        exit("Faltan datos.");
    }

    // Hashear la nueva contraseña
    $nuevo_hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);

    // Fecha actual para registrar cambio
    $fecha_actual = date('Y-m-d H:i:s');

    // Usando mysqli:
    $stmt = $conn->prepare("UPDATE clientes SET password = ?, fecha_cambio_contrasena = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nuevo_hash, $fecha_actual, $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Contraseña cambiada correctamente.');
                window.location.href = 'admin.php'; // reemplaza con tu vista original
              </script>";
    } else {
        echo "<script>
                alert('Error al cambiar la contraseña.');
                window.location.href = 'admin.php'; // reemplaza con tu vista original
              </script>";
    }

    $stmt->close();
    $conn->close();
}
?>
