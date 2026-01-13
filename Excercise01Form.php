<!DOCTYPE html>
<html>

<body>
  <?php

  if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    $surname = htmlspecialchars($_GET['surname']);
  }
  ?>

  <h2>Simple Greeting Form</h2>
  <form method="get">
    Name:
    <br>
    <input type="text" name="name">
    <br>
    SurName:
    <br>
    <input type="text" name="surname">
    <br>
    <br>
    <input type="submit" value="Submit">
  </form>
  <?php

  if (isset($_GET['name'])) {

    echo "<h4> Name: $name</h4>";
    echo "<h4> Surname:  $surname </h4>";

  }
  ?>
</body>

</html>