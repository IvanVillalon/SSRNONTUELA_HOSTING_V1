<?php
require 'conexion.php';

if (isset($_FILES['archivo_csv']) && $_FILES['archivo_csv']['error'] === UPLOAD_ERR_OK) {
    $archivo_temporal = $_FILES['archivo_csv']['tmp_name'];
    $csv = fopen($archivo_temporal, 'r');
    $delimitador = ';'; // Cambia a ';' si tu archivo usa punto y coma

    $log_mensajes = [];

    fgetcsv($csv, 1000, $delimitador); // Saltar encabezado

    while (($datos = fgetcsv($csv, 1000, $delimitador)) !== FALSE) {
        if (count($datos) < 4) {
            continue; // Ignora filas incompletas
        }

        $nombre = trim($datos[0]);
        $apellido = trim($datos[1]);
        $rut = trim($datos[2]);
        $domicilio = trim($datos[3]);

        $rut_sin_dv = preg_replace('/[^0-9]/', '', $rut);
        $password_segura = password_hash($rut_sin_dv, PASSWORD_BCRYPT);

        $verificar = $conn->prepare("SELECT id FROM clientes WHERE rut = ?");
        $verificar->bind_param("s", $rut);
        $verificar->execute();
        $verificar->store_result();

        if ($verificar->num_rows === 0) {
            $stmt = $conn->prepare("INSERT INTO clientes (nombre, apellido, rut, password, tipo_user) VALUES (?, ?, ?, ?, 'usuario')");
            $stmt->bind_param("ssss", $nombre, $apellido, $rut, $password_segura);
            $stmt->execute();
            $log_mensajes[] = "✅ Insertado: $nombre $apellido ($rut)";
            $stmt->close();
        } else {
            $log_mensajes[] = "⚠️ Duplicado ignorado: $nombre $apellido ($rut)";
        }

        $verificar->close();
    }

    fclose($csv);

    echo "<h2>📋 Resultado de la carga</h2><ul>";
    foreach ($log_mensajes as $mensaje) {
        echo "<li>$mensaje</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Error al subir el archivo.";
}
?>
