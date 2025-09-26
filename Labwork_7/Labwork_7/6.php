<?php
session_start();
$timeout = 300; // 5 minutes

if (isset($_SESSION['last_activity'])) {
    if (time() - $_SESSION['last_activity'] > $timeout) {
        session_unset();
        session_destroy();
        echo "Session timed out. Please log in again.";
        exit;
    }
}

$_SESSION['last_activity'] = time();

if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = true;  // Simulate login for demo
    echo "Logged in and session started.";
} else {
    echo "Active session. Last activity at " . date('H:i:s', $_SESSION['last_activity']);
}
?>
