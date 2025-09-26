<?php
$ip = htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Unknown');
$method = htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'Unknown');
$uri = htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'Unknown');

echo "Your IP: $ip<br>";
echo "Request Method: $method<br>";
echo "Requested URI: $uri<br>";

file_put_contents('requests.log', "[$ip] $method $uri\n", FILE_APPEND);
?>
