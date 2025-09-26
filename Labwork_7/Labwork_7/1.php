<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password']; 

    $validUser = 'user123';
    $validPass = 'pass123';

    if ($username === $validUser && $password === $validPass) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        echo "Login successful! Welcome, " . htmlspecialchars($username);
    } else {
        echo "Invalid username or password.";
    }
}
?>

<form method="post" action="">
  Username: <input name="username" required><br>
  Password: <input type="password" name="password" required><br>
  <button type="submit">Login</button>
</form>
