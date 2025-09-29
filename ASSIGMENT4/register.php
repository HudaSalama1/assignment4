<?php
require_once 'db.php';
check_csrf();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name  = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';

  if ($name === '' || $email === '' || $pass === '') $errors[] = 'All fields are required';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format';

  if (!$errors) {
    $st = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $st->execute([$email]);
    if ($st->fetch()) $errors[] = 'Email is already registered';
  }

  if (!$errors) {
    $hash = password_hash($pass, PASSWORD_BCRYPT);
    $st = $pdo->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)");
    $st->execute([$name,$email,$hash]);
    header('Location: login.php?registered=1');
    exit;
  }
}
include 'header.php';
?>
<h2>Create Account</h2>
<?php foreach($errors as $e) echo "<div style='color:#c33'>$e</div>"; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="row"><label>Name</label><input type="text" name="name"></div>
  <div class="row"><label>Email</label><input type="email" name="email"></div>
  <div class="row"><label>Password</label><input type="password" name="password"></div>
  <button class="btn">Register</button>
</form>
<p>Already have an account? <a href="login.php">Login here</a></p>
<?php include 'footer.php'; ?>
