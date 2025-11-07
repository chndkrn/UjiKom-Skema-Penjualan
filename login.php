login php

<?php
require 'config.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $stmt = $mysqli->prepare("SELECT id, name, password_hash FROM users WHERE email=?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $res = $stmt->get_result()->fetch_assoc();
  if ($res && password_verify($pass, $res['password_hash'])) {
    $_SESSION['user_id'] = $res['id'];
    $_SESSION['user_name'] = $res['name'];
    header('Location: index.php'); exit;
  } else {
    $msg = "Email atau password salah.";
  }
}
$page_title = "Masuk";
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $page_title; ?></title><link rel="stylesheet" href="style.css"></head>
<body>
<div style="max-width:420px;margin:10vh auto" class="card">
  <h2>Masuk</h2>
  <?php if($msg): ?><div class="card" style="background:#fee2e2;border-color:#fecaca;color:#991b1b"><?= htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post">
    <label>Email<br><input type="email" name="email" required></label><br><br>
    <label>Password<br><input type="password" name="password" required></label><br><br>
    <button class="btn" type="submit">Masuk</button>
    <a class="btn-secondary btn" href="register.php">Daftar</a>
  </form>
</div>
</body></html>