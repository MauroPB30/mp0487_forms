<!DOCTYPE html>
<html>

<body>

<h2>Subir un Archivo</h2>

<form method="POST" enctype="multipart/form-data">
    
    Archivo: 
    <input type="file" name="archivo" required>
    <br><br>

    Extensión permitida:
    <select name="extension" required>
        <option value="jpg">.jpg</option>
        <option value="png">.png</option>
        <option value="pdf">.pdf</option>
    </select>
    <br><br>

    Tamaño máximo (KB):
    <input type="number" name="maximo" min="1" required>
    <br><br>

    <input type="submit" value="Enviar">
</form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombreArchivo = $_FILES["archivo"]["name"];
    $rutaTemporal = $_FILES["archivo"]["tmp_name"];
    $tamanoArchivo = $_FILES["archivo"]["size"];

    $extensionPermitida = $_POST["extension"];
    $maximoKB = intval($_POST["maximo"]) * 1024;

    //Strtolower lo use para convertir todas las extensiones en minusculas en caso que alguna traiga formato diferente
    //El pathinfo lo use para extraer la extensión del archivo y me valide si es igual a la que seleccione en el menu desplegable
    $extensionReal = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));

    $error = false;

    if ($extensionReal !== $extensionPermitida) {
        echo "<p>Error: La extensión del archivo no es válida.</p>";
        $error = true;
    }

    if ($tamanoArchivo > $maximoKB) {
        echo "<p>Error: El archivo supera el tamaño máximo permitido.</p>";
        $error = true;
    }

    if (!$error) {

        $rutaDestino = "upload/" . $nombreArchivo;

        if (move_uploaded_file($rutaTemporal, $rutaDestino)) {
            echo "<p style='color:green;'>Archivo subido correctamente: $nombreArchivo</p>";
        } 
        else {
            echo "<p style='color:red;'>Error al mover el archivo.</p>";
        }
    }
}

?>

</body>
</html>
