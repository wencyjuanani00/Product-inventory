<?php
require 'db.php';
require 'functions.php';
require_admin();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $del = $conn->prepare("DELETE FROM products WHERE id=? LIMIT 1");
    $del->bind_param('i', $id);
    $del->execute();
    $del->close();
}
header('Location: admin_dashboard.php');
exit();
