<?php
require 'db.php';
require 'functions.php';
require_login();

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
  <title>Products — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">

  <style>
    /* Suggestion Box */
    .suggest-box {
        position: absolute;
        top: 45px;
        left: 0;
        background: #ffffff;
        border: 1px solid #ccc;
        width: 100%;
        max-height: 200px;
        overflow-y: auto;
        display: none;
        z-index: 10000;
        border-radius: 6px;
    }

    .suggest-box div {
        padding: 10px;
        cursor: pointer;
        font-size: 14px;
        color: #000;
    }

    .suggest-box div:hover {
        background: #f0f0f0;
    }

    .search-wrapper {
        position: relative;
        width: 260px;
    }
  </style>
</head>

<body>
  <header class="topbar">
    <div class="brand">User Panel</div>
    <nav class="nav-right">
      <span class="muted"><?php echo esc($_SESSION['username']); ?></span>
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

    <div class="grid">
      <?php while ($row = $res->fetch_assoc()): ?>
      <article class="card-item">
        <h3><?php echo esc($row['product_name']); ?></h3>
        <p class="muted small">Stock: <?php echo (int)$row['quantity']; ?> • ₱ <?php echo number_format($row['price'],2); ?></p>
        <div class="card-actions">
          <a class="btn ghost small" href="product_view.php?id=<?php echo $row['id']; ?>">View</a>
        </div>
      </article>
      <?php endwhile; ?>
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
