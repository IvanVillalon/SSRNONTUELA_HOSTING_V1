<?php
session_name("USUARIO_SESSION");
session_start();
require_once __DIR__ . '/admin/conexion.php';
$id = $_SESSION['id'];
$correo_actualizado = trim($_POST['nuevo-email']);
$contacto_actualizado = trim($_POST['nuevo-numero']);

// Validar si los campos estan rellenados
if (empty($contacto_actualizado) || empty($correo_actualizado)) {
    echo "<script>
        alert('Todos los campos son obligatorios.');
        setTimeout(function(){
            window.location.href = 'https://ssrnontuela.cl/tienda.php?seccion=actualizar_datos';
        }, 1000);
    </script>";
    exit();
}

// Verificar si ya existe un registro en contacto_clientes para este usuario
$stmt = $conn->prepare("SELECT correo, numero_contacto FROM contacto_clientes WHERE usuario_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Ya existe, entonces actualizamos
    $stmt->close();

    $stmt = $conn->prepare("UPDATE contacto_clientes SET correo = ?, numero_contacto = ? WHERE usuario_id = ?");
    $stmt->bind_param("ssi", $correo_actualizado, $contacto_actualizado, $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Actualización exitosa. Por favor vuelve a iniciar sesión para ver los cambios.');
            setTimeout(function(){
                window.location.href = 'https://ssrnontuela.cl/tienda.php?seccion=actualizar_datos';
            }, 1000);
        </script>";
        $_SESSION['contacto']= $contacto_actualizado;
        $_SESSION['correo'] = $correo_actualizado;
    } else {
        echo "Error al actualizar: " . $stmt->error;
    }

} else {
    // No existe, entonces insertamos
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO contacto_clientes (correo, numero_contacto, usuario_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $correo_actualizado, $contacto_actualizado, $id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Se han ingresado correctamente tus datos de contacto.');
            setTimeout(function(){
                window.location.href = 'https://ssrnontuela.cl/tienda.php?seccion=actualizar_datos';
            }, 1000);
        </script>";
        $_SESSION['contacto']= $contacto_actualizado;
        $_SESSION['correo'] = $correo_actualizado;
    } else {
        echo "Error al insertar: " . $stmt->error;
    }
}

$stmt->close();
$conn->close();
?>