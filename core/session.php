<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$timeout = 1200; // 10 minutes

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout) {
    session_unset();
    session_destroy();
    header("Location: /bibliotheque/user/login");
    exit();
}

$_SESSION['LAST_ACTIVITY'] = time();