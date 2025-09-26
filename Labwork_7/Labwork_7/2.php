<?php
if (isset($_GET['name'])) {
    $name = htmlspecialchars($_GET['name']);
    echo "Welcome, $name!";
}
?>

<form method="get" action="">
  Name: <input name="name" required>
  <button type="submit">Register</button>
</form>
