<?php
require 'config.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name = trim($_POST['name'] ?? '');
  $email= trim($_POST['email'] ?? '');
  $pass = $_POST['password'] ?? '';
  if ($name && $email && $pass) {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $stmt = $mysqli->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
    $stmt->bind_param("sss", $name, $email, $hash);
    try { $stmt->execute(); $msg="Pendaftaran berhasil. Silakan masuk."; }
    catch (Exception $e) { $msg="Email sudah terdaftar."; }
  } else {
    $msg = "Form belum lengkap.";
  }
}
$page_title = "Daftar";
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $page_title; ?></title><link rel="stylesheet" href="style.css"></head>
<body>
<div style="max-width:420px;margin:10vh auto" class="card">
  <h2>Daftar</h2>
  <?php if($msg): ?><div class="card" style="background:#fef3c7;border-color:#fde68a;color:#92400e"><?= htmlspecialchars($msg); ?></div><?php endif; ?>
  <form method="post">
    <label>Nama Lengkap<br><input name="name" required></label><br><br>
    <label>Email<br><input type="email" name="email" required></label><br><br>
    <label>Password<br><input type="password" name="password" required></label><br><br>
    <button class="btn" type="submit">Daftar</button>
    <a class="btn-secondary btn" href="login.php">Sudah punya akun</a>
  </form>
</div>
</body></html>