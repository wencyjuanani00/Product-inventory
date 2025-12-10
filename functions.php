<?php

session_start();

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function is_logged() {
    return isset($_SESSION['username']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function require_login() {
    if (!is_logged()) {
        header('Location: login.php');
        exit();
    }
}
function require_admin() {
    if (!is_admin()) {
        header('Location: login.php');
        exit();
    }
}
?>
