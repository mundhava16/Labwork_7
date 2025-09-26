<?php
putenv("APP_ENV=development");
$_ENV['APP_ENV'] = getenv('APP_ENV');

switch ($_ENV['APP_ENV']) {
    case 'production':
        $dbConfig = ['host' => 'prod.db.server', 'user' => 'produser', 'pass' => 'prodpass'];
        break;
    case 'development':
    default:
        $dbConfig = ['host' => 'localhost', 'user' => 'devuser', 'pass' => 'devpass'];
        break;
}

echo "DB Host: " . htmlspecialchars($dbConfig['host']);
?>
