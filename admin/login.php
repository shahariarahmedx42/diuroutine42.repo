<?php
require_once __DIR__ . '/../config.php';

// If already logged in
if (!empty($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: index.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare('SELECT id, password FROM admins WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged'] = true;
            $_SESSION['admin_id'] = $row['id'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Invalid credentials.';
        }
    } else {
        $error = 'Invalid credentials.';
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin Login</title>
<link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="container">
  <h1>Admin Login</h1>
  <?php if($error): ?><div class="alert">
    <?php echo e($error); ?>
</div><?php endif; ?>
  <form method="post">
    <div class="form-group"><label>Username</label>
    <input name="username" required></div>
    <div class="form-group"><label>Password</label>
    <input name="password" type="password" required></div>
    <button type="submit">Login</button>
  </form>
</div>
</body></html>
