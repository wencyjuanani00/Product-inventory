<?php
require 'db.php';
require 'functions.php';
require_login();

$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
if (!$product) header('Location: user_dashboard.php');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo esc($product['product_name']); ?> — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">View Products</div>
    <nav class="nav-right">
      <a href="<?php echo is_admin() ? 'admin_dashboard.php' : 'user_dashboard.php'; ?>" class="btn ghost">Back</a>
      <a href="logout.php" class="btn ghost">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h1><?php echo esc($product['product_name']); ?></h1>
    <p class="muted">Stock: <?php echo (int)$product['quantity']; ?> • ₱ <?php echo number_format($product['price'],2); ?></p>
    <p class="muted small">Product ID: <?php echo $product['id']; ?></p>
  </main>
</body>
</html>
