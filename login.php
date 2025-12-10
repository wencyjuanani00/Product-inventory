<?php
require 'db.php';
require 'functions.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = "Please fill both fields.";
    } else {
        $pwd = md5($password); 
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE username=? AND password=? LIMIT 1");
        $stmt->bind_param('ss', $username, $pwd);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            if ($row['role'] === 'admin') header('Location: admin_dashboard.php');
            else header('Location: user_dashboard.php');
            exit();
        } else {
            $err = "Invalid username or password.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Login — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-soft">
  <header class="topbar">
    <div class="brand">Product Inventory</div>
  </header>

  <main class="center-wrap">
    <div class="card auth-card">
      <h2>Welcome to our Website</h2>
      <p class="muted">Sign in to manage your inventory</p>

      <?php if ($err): ?>
        <div class="alert"><?php echo esc($err); ?></div>
      <?php endif; ?>

      <form method="post" class="form">
        <label>Username</label>
        <input name="username" placeholder="username" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="password" required>
        <button class="btn">Login</button>
      </form>

      <div class="foot">
        <span>Don’t have an account?</span>
        <a href="register.php" class="link">Register</a>
      </div>

    </div>
  </main>
</body>
</html>
