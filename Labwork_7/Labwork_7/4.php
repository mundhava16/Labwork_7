<?php
if (isset($_POST['theme'])) {
    $theme = preg_replace('/[^a-z]/', '', $_POST['theme']); 
    setcookie('theme', $theme, time() + 86400 * 30); 
    $_COOKIE['theme'] = $theme; 
}

$theme = $_COOKIE['theme'] ?? 'light';
echo "Current theme: " . htmlspecialchars($theme);
?>

<form method="post" action="">
  Choose theme:
  <select name="theme">
    <option value="light" <?= $theme === 'light' ? 'selected' : '' ?>>Light</option>
    <option value="dark" <?= $theme === 'dark' ? 'selected' : '' ?>>Dark</option>
  </select>
  <button type="submit">Set Theme</button>
</form>
