<!DOCTYPE html>
<html>

<body>
  <?php

  ?>
  <?php
  if (isset($_GET['num1']) && isset($_GET['num2'])) {
    $num1 = intval($_GET['num1']);
    $num2 = intval($_GET['num2']);


    if ($num1 > $num2) {
      echo "<h3>El numero, $num1, es mayor</h3>";
    } else if ($num1 < $num2) {
      echo "<h3>El numero, $num2, es mayor</h3>";
    } else {
      echo "<h3>El numero, $num1 es igual al numero $num2</h3>";
    }
  }
  ?>

  <h2>Introduce Numeros</h2>
  <form method="get">
    num1: <input type="number" name="num1">
    num2: <input type="number" name="num2">
    <input type="submit" value="Submit">
  </form>


</body>

</html>