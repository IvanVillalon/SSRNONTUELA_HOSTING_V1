<?php
require 'conexion.php';
$conn->set_charset("utf8");

if (($csv = fopen("probando.csv", "r")) !== FALSE) {
    while (($datos = fgetcsv($csv, 1000, ";")) !== FALSE) {
        if (count($datos) < 3) continue;

        $nombre = $conn->real_escape_string(trim($datos[0]));
        $apellido = $conn->real_escape_string(trim($datos[1]));
        $rut_completo = $conn->real_escape_string(trim($datos[2]));

        // Verificar si el RUT ya existe
        $check = $conn->prepare("SELECT id FROM clientes WHERE rut = ?");
        $check->bind_param("s", $rut_completo);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            echo "⚠️ RUT duplicado: $rut_completo — no se insertó<br>";
            continue;
        }

        // Extraer el número del RUT (antes del guion)
        $rut_partes = explode("-", $rut_completo);
        $rut_sin_dv = $rut_partes[0];

        // Hashear el RUT sin dígito verificador como contraseña
        $password = password_hash($rut_sin_dv, PASSWORD_BCRYPT);

        // Tipo de usuario fijo
        $tipo_user = "usuario";

        $stmt = $conn->prepare("INSERT INTO clientes (nombre, apellido, rut, password, tipo_user) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $rut_completo, $password, $tipo_user);

        if (!$stmt->execute()) {
            echo "❌ Error al insertar: " . $stmt->error . "<br>";
        } else {
            echo "✅ Insertado: $nombre $apellido ($rut_completo)<br>";
        }
    }
    fclose($csv);
}
?>
