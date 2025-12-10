<?php
require 'db.php';
require 'functions.php';
require_admin();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) header('Location: admin_dashboard.php');

$msg = '';
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
$stmt->close();
if (!$product) header('Location: admin_dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $qty = intval($_POST['quantity'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);

    if ($name === '') $msg = "Product name required.";

    if ($msg === '') {
        $upd = $conn->prepare("UPDATE products SET product_name=?, quantity=?, price=? WHERE id=?");
        $upd->bind_param('sidi', $name, $qty, $price, $id);
        if ($upd->execute()) {
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $msg = "Database error: " . $conn->error;
        }
        $upd->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Product — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header class="topbar">
    <div class="brand">Inventory<span class="accent">+</span></div>
    <nav class="nav-right">
      <a href="admin_dashboard.php" class="btn ghost">Back</a>
      <a href="logout.php" class="btn ghost">Logout</a>
    </nav>
  </header>

  <main class="container">
    <h1>Edit Product</h1>
    <?php if ($msg): ?><div class="alert"><?php echo esc($msg); ?></div><?php endif; ?>

    <form method="post" class="form">
      <label>Product Name</label>
      <input name="product_name" value="<?php echo esc($product['product_name']); ?>" required>
      <label>Quantity</label>
      <input type="number" name="quantity" value="<?php echo (int)$product['quantity']; ?>" min="0" required>
      <label>Price (PHP)</label>
      <input name="price" value="<?php echo esc($product['price']); ?>" required>
      <button class="btn">Update Product</button>
    </form>
  </main>
</body>
</html>
