<!DOCTYPE html>
<html>

<body>
    <?php

    ?>
    <?php
    if (isset($_GET['num1']) && isset($_GET['num2']) && isset($_GET['name'])) {
        $name = htmlspecialchars($_GET['name']);
        $num1 = intval($_GET['num1']);
        $num2 = intval($_GET['num2']);

        if ($num1 < 0 || $num1 > 15 || $num2 < 0 || $num2 > 15) {
            echo "<p style='color:red;'>Error: Los números deben estar entre 0 y 15.</p>";
            exit();
        }

        echo "<h3>Bienvenido $name!";
        if ($num1 % 2 == 0) {
            echo "<h3>El numero $num1 es par";
        } else {
            echo "<h3>El numero $num1 es impar";
        }
        if ($num2 % 2 == 0) {
            echo "<h3>El numero $num2 es par";
        } else {
            echo "<h3>El numero $num2 es impar";
        }

        for ($i = $num1; $i <= $num2; $i++) {
            if ($i % 2 == 0) {
                echo "<li style='color:green;'>$i</li>";
            } else {
                echo "<li style='color:orange;'>$i</li>";
            }
        }

        for ($i = $num2; $i <= $num1; $i++) {
            if ($i % 2 == 0) {
                echo "<li style='color:green;'>$i</li>";
            } else {
                echo "<li style='color:orange;'>$i</li>";
            }
        }
    }

    ?>

    <h2>Introduce Numeros</h2>
    <form method="get">
        Nombre: <input type="text" name="name">
        Numero 1: <input type="number" name="num1">
        Numero 2: <input type="number" name="num2">
        <input type="submit" value="Submit">
    </form>


</body>

</html>