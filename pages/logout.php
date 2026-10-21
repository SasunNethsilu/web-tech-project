<?php

session_start();

$_SESSION = [];

session_destroy();

if (isset($_COOKIE['last_email'])) {
    setcookie('last_email', '', time() - 3600, '/');
}

header('Location: /');
exit;