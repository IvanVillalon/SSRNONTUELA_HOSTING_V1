<?php
$nombre = $_POST['nombre'];
$rut = $_POST['rut'];
$tipocliente = $_POST['tipocliente'];

echo "RUT: $rut<br>";
echo "Nombre: $nombre<br>";
echo "Tipo de cliente: $tipocliente<br>";

// Lista blanca de tipos MIME válidos
$tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (isset($_FILES['images'])) {
    $total = count($_FILES['images']['name']);

    for ($i = 0; $i < $total; $i++) {
        $tipo_mime = $_FILES['images']['type'][$i];
        $nombreImagen = $_FILES['images']['name'][$i];
        $temporal = $_FILES['images']['tmp_name'][$i];
        $error = $_FILES['images']['error'][$i];

        if ($error === 0) {
            if (in_array($tipo_mime, $tipos_permitidos)) {
                // Guardar la imagen en la carpeta uploads/
                move_uploaded_file($temporal, "uploads/" . basename($nombreImagen));
                echo "✅ Imagen subida: $nombreImagen<br>";
            } else {
                echo "❌ Archivo no permitido (no es una imagen): $nombreImagen<br>";
            }
        } else {
            echo "⚠️ Error al subir la imagen: $nombreImagen<br>";
        }
    }
} else {
    echo "❌ No se enviaron imágenes.<br>";
}
?>
