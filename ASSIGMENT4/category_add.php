<?php
require_once 'db.php';
require_login();
check_csrf();

$msg = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  if ($name === '') { $err = 'Enter category name'; }
  else {
    try {
      $st = $pdo->prepare("INSERT INTO categories(name) VALUES(?)");
      $st->execute([$name]);
      $msg = 'Category added successfully';
    } catch (PDOException $e) {
      $err = 'Category already exists';
    }
  }
}
include 'header.php';
?>
<h2>Add Category</h2>
<?php if($msg) echo "<div style='color:green'>$msg</div>"; ?>
<?php if($err) echo "<div style='color:red'>$err</div>"; ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="row"><label>Name</label><input type="text" name="name"></div>
  <button class="btn">Save</button>
</form>
<?php include 'footer.php'; ?>
