<!DOCTYPE html>
<html>
<head>
    <title>Subir Usuarios Sanitizados</title>
</head>
<body>
    <h2>📤 Subir archivo CSV de usuarios</h2>
    <form action="procesar.php" method="post" enctype="multipart/form-data">
        <input type="file" name="archivo_csv" accept=".csv" required>
        <button type="submit">Subir y procesar</button>
    </form>
</body>
</html>
