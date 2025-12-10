<?php
require 'db.php';
require 'functions.php';
require_admin();

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = '';

if ($search !== '') {
    $sql .= " AND product_name LIKE ?";
    $like = "%$search%";
    $params[] = $like;
    $types .= 's';
}
$sql .= " ORDER BY id DESC";

$stmt = $conn->prepare($sql);
if ($types !== '') $stmt->bind_param($types, ...$params);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">

  <style>
    /* Suggestion Box */
    .search-wrapper {
        position: relative;
        width: 260px;
    }

    .suggest-box {
        position: absolute;
        top: 42px;
        left: 0;
        width: 100%;
        background: #ffffff;
        border: 1px solid #ccc;
        border-radius: 6px;
        max-height: 200px;
        overflow-y: auto;
        display: none;
        z-index: 2000;
    }

    .suggest-box div {
        padding: 10px;
        cursor: pointer;
        color: #000;
        font-size: 14px;
    }

    .suggest-box div:hover {
        background: #f0f0f0;
    }
  </style>

</head>
<body>
  <header class="topbar">
    <div class="brand">Admin Panel</div>
    <nav class="nav-right">
      <span class="muted">Welcome, <?php echo esc($_SESSION['username']); ?></span>
      <a href="add_product.php" class="btn">+ Add Product</a>
      <a href="logout.php" class="btn ghost">Logout</a>
    </nav>
  </header>

  <main class="container">
    <div class="actions-row">
      <h1>Products</h1>

      <form method="get" class="search-inline">
        <div class="search-wrapper">
          <input name="search" placeholder="Search products..." value="<?php echo esc($search); ?>">
          <div class="suggest-box"></div>
        </div>
        <button class="btn small">Search</button>
      </form>
    </div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr><th>ID</th><th>Product</th><th>Qty</th><th>Price</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php while ($row = $res->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td>
              <div class="product-title"><?php echo esc($row['product_name']); ?></div>
            </td>
            <td><?php echo (int)$row['quantity']; ?></td>
            <td>₱ <?php echo number_format($row['price'],2); ?></td>
            <td>
              <a class="link" href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
              <span class="sep">|</span>
              <a class="link danger" href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
              <span class="sep">|</span>
              <a class="link" href="product_view.php?id=<?php echo $row['id']; ?>">View</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.querySelector("input[name='search']");
    const suggestionBox = document.querySelector(".suggest-box");

    searchInput.addEventListener("keyup", function () {
        let query = this.value.trim();

        if (query.length === 0) {
            suggestionBox.style.display = "none";
            return;
        }

        fetch("search_suggest.php?q=" + encodeURIComponent(query))
        .then(res => res.json())
        .then(data => {
            suggestionBox.innerHTML = "";

            if (data.length > 0) {
                data.forEach(item => {
                    const div = document.createElement("div");
                    div.textContent = item.product_name;

                    div.onclick = () => {
                        searchInput.value = item.product_name;
                        suggestionBox.style.display = "none";
                    };

                    suggestionBox.appendChild(div);
                });

                suggestionBox.style.display = "block";
            } else {
                suggestionBox.style.display = "none";
            }
        });
    });

    document.addEventListener("click", e => {
        if (!searchInput.contains(e.target)) {
            suggestionBox.style.display = "none";
        }
    });
});
</script>

</body>
</html>
