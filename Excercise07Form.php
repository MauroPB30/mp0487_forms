<!DOCTYPE html>
<html>

<body>

<h2>Batalla de Personajes</h2>

<form method="POST">
    <h3>Jugador 1</h3>
    Luchador:
    <select name="p1_luchador">
        <option value="doraemon">Doraemon</option>
        <option value="nobita">Nobita</option>
    </select>
    <br><br>
    Objeto:
    <select name="p1_objeto">
        <option value="sarten">Sartén</option>
        <option value="dorayaki">Dorayaki</option>
    </select>

    <h3>Jugador 2</h3>
    Luchador:
    <select name="p2_luchador">
        <option value="doraemon">Doraemon</option>
        <option value="nobita">Nobita</option>
    </select>
    <br><br>
    Objeto:
    <select name="p2_objeto">
        <option value="sarten">Sartén</option>
        <option value="dorayaki">Dorayaki</option>
    </select>

    <br><br>
    Número de rondas:
    <input type="number" name="rondas" min="1" max="10" required>
    <br><br>

    <input type="submit" value="Luchar">
</form>

<hr>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $p1_luchador = $_POST["p1_luchador"];
    $p1_objeto   = $_POST["p1_objeto"];

    $p2_luchador = $_POST["p2_luchador"];
    $p2_objeto   = $_POST["p2_objeto"];

    $rondas = intval($_POST["rondas"]);

    $p1_victorias = 0;
    $p2_victorias = 0;

    echo "<h2>Resultados de la batalla</h2>";

    echo "<img src='img/$p1_luchador.png' width='120'> ";
    echo "<img src='img/$p2_luchador.png' width='120'><br><br>";

    for ($i = 1; $i <= $rondas; $i++) {

        if ($p1_objeto == "sarten") {
            $p1_golpe = rand(1, 8);
        } 
        else if ($p1_objeto == "dorayaki") {
            $p1_golpe = rand(1, 4) + rand(1, 4);
        }

        if ($p2_objeto == "sarten") {
            $p2_golpe = rand(1, 8);
        } 
        else if ($p2_objeto == "dorayaki") {
            $p2_golpe = rand(1, 4) + rand(1, 4);
        }

        echo "<h3>Ronda $i</h3>";
        echo "Jugador 1 sacó: <b>$p1_golpe</b><br>";
        echo "Jugador 2 sacó: <b>$p2_golpe</b><br>";

        if ($p1_golpe > $p2_golpe) {
            echo "<p style='color:green;'>Gana el Jugador 1</p>";
            $p1_victorias++;
        } 
        else if ($p2_golpe > $p1_golpe) {
            echo "<p style='color:blue;'>Gana el Jugador 2</p>";
            $p2_victorias++;
        } 
        else {
            echo "<p style='color:orange;'>Empate</p>";
        }

        echo "<hr>";
    }

    echo "<h2>Resultado Final</h2>";

    if ($p1_victorias > $p2_victorias) {
        echo "<h3 style='color:green;'>¡El ganador final es el Jugador 1!</h3>";
    }
    else if ($p2_victorias > $p1_victorias) {
        echo "<h3 style='color:blue;'>¡El ganador final es el Jugador 2!</h3>";
    }
    else {
        echo "<h3 style='color:orange;'>La partida terminó en empate</h3>";
    }
}

?>

</body>
</html>
