<?php
require_once 'db.php';
check_csrf();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  $st = $pdo->prepare("SELECT * FROM users WHERE email=?");
  $st->execute([$email]);
  $u = $st->fetch();
  if (!$u || !password_verify($pass, $u['password_hash'])) {
    $errors[] = 'Invalid login credentials';
  } else {
    $_SESSION['user'] = ['id'=>$u['id'], 'name'=>$u['name'], 'email'=>$u['email']];
    header('Location: dashboard.php');
    exit;
  }
}
include 'header.php';
?>
<h2>Login</h2>
<?php foreach($errors as $e) echo "<div style='color:#c33'>$e</div>"; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="row"><label>Email</label><input type="email" name="email"></div>
  <div class="row"><label>Password</label><input type="password" name="password"></div>
  <button class="btn">Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>
<?php include 'footer.php'; ?>
