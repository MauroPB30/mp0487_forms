<!DOCTYPE html>
<html>

<body>

  <h2>Introduce Numeros</h2>

  <form method="get">
    num1: <input type="number" name="num1" min="0" max="20">
    num2: <input type="number" name="num2" min="0" max="20">
    <input type="submit" value="Submit">
  </form>

  <?php
  if (isset($_GET['num1']) && isset($_GET['num2'])) {

    $num1 = intval($_GET['num1']);
    $num2 = intval($_GET['num2']);

    if ($num1 < 0 || $num1 > 20 || $num2 < 0 || $num2 > 20) {
      echo "<p style='color:red;'>Error: Los números deben estar entre 0 y 20.</p>";
      exit();
    }

    echo "<h3>Lista de menor a mayor</h3>";
    echo "<ul>";
    for ($i = $num1; $i <= $num2; $i++) {
      echo "<li style='color:red;'>$i</li>";
    }
    echo "</ul>";

    echo "<h3>Lista de mayor a menor</h3>";
    echo "<ul>";
    for ($i = $num2; $i >= $num1; $i--) {
      echo "<li style='color:blue;'>$i</li>";
    }
    echo "</ul>";
  }
  ?>

</body>

</html>