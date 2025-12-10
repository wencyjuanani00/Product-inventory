<?php
require 'db.php';
require 'functions.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $msg = "Please fill both fields.";
    } else {
        
        $chk = $conn->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $chk->bind_param('s', $username);
        $chk->execute();
        $chk->store_result();
        if ($chk->num_rows > 0) {
            $msg = "Username already taken.";
        } else {
            $pwd = md5($password); 
            $ins = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $ins->bind_param('ss', $username, $pwd);
            if ($ins->execute()) {
                header('Location: login.php');
                exit();
            } else {
                $msg = "Failed to create account.";
            }
            $ins->close();
        }
        $chk->close();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register — Inventory</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="bg-soft">
  <header class="topbar">
    <div class="brand">Sign Up</div>
  </header>

  <main class="center-wrap">
    <div class="card auth-card">
      <h2>Create account</h2>
      <p class="muted">Register as a user</p>

      <?php if ($msg): ?>
        <div class="alert"><?php echo esc($msg); ?></div>
      <?php endif; ?>

      <form method="post" class="form">
        <label>Username</label>
        <input name="username" placeholder="choose a username" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="choose a password" required>
        <button class="btn">Register</button>
      </form>

      <div class="foot">
        <span>Already have account?</span>
        <a href="login.php" class="link">Login</a>
      </div>
    </div>
  </main>
</body>
</html>
