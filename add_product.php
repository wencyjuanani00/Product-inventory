<?php
require 'db.php';
require 'functions.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $qty = intval($_POST['quantity'] ?? 0);
    $price = floatval($_POST['price'] ?? 0.0);

    if ($name === '') $msg = "Product name is required.";

    if ($msg === '') {
        $ins = $conn->prepare("INSERT INTO products (product_name, quantity, price) VALUES (?, ?, ?)");
        $ins->bind_param('sid', $name, $qty, $price);
        if ($ins->execute()) {
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $msg = "Database error: " . $conn->error;
        }
        $ins->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Add Product — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">Add New Products</div>
    <nav class="nav-right">
      <a href="admin_dashboard.php" class="btn ghost">Back</a>
      <a href="logout.php" class="btn ghost">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h1>Add Product</h1>
    <?php if ($msg): ?><div class="alert"><?php echo esc($msg); ?></div><?php endif; ?>

    <form method="post" class="form">
      <label>Product Name</label>
      <input name="product_name" required>
      <label>Quantity</label>
      <input type="number" name="quantity" value="0" min="0" required>
      <label>Price (PHP)</label>
      <input name="price" value="0.00" required>
      <button class="btn">Save Product</button>
    </form>
  </main>
</body>
</html>
