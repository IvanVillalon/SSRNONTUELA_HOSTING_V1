<?php
require 'conexion.php'; // tu archivo de conexión

$titulo = $_POST['titulo'];
$contenido = $_POST['contenido'];
$autor = $_POST['autor'];

$imagenNombre = '';

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
    $permitidos = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/webp'];
    $tmp = $_FILES['imagen']['tmp_name'];
    $tipoArchivo = mime_content_type($tmp);

    if (in_array($tipoArchivo, $permitidos)) {
        $dir = "uploads/noticias/";
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $original = basename($_FILES['imagen']['name']);
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $nuevoNombre = uniqid('img_') . '.' . $ext;

        if (move_uploaded_file($tmp, $dir . $nuevoNombre)) {
            $imagenNombre = $nuevoNombre;
        } else {
            die("Error al mover la imagen al directorio de destino.");
        }
    } else {
        die("El archivo no es una imagen válida. Solo se permiten JPG, PNG, GIF, WEBP.");
    }
}

$sql = "INSERT INTO noticias (titulo, contenido, autor, imagen) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $titulo, $contenido, $autor, $imagenNombre);
$stmt->execute();

echo "Noticia guardada correctamente.";
echo '<br><a href="admin.php">Volver</a>';
?>
