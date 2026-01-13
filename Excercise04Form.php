<!DOCTYPE html>
<html>

<body>

<h2>Subir un Archivo</h2>

<form method="POST" enctype="multipart/form-data">
    Archivo: 
    <input type="file" name="archivo" required>
    <br><br>
    <input type="submit" value="Enviar">
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombreArchivo = $_FILES["archivo"]["name"];

    $rutaTemporal = $_FILES["archivo"]["tmp_name"];

    $rutaDestino = "upload/" . $nombreArchivo;

    if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
        echo "<p>Archivo subido correctamente: $nombreArchivo</p>";
    } else {
        echo "<p style='color:red;'>Error al subir el archivo.</p>";
    }
}

?>
</body>
</html>
