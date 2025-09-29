<?php
require_once 'db.php';
require_login();
check_csrf();

// fetch categories
$cats = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

$msg = $err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $details = trim($_POST['details'] ?? '');
  $user_id = $_SESSION['user']['id'];
  $image_path = null;

  if ($title === '' || !$category_id || $details === '') {
    $err = 'Please fill in all required fields';
  }

  // handle image upload
  if (!$err && !empty($_FILES['image']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,$allowed)) {
      $err = 'Unsupported image format';
    } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
      $err = 'Upload error';
    } else {
      if (!is_dir('uploads')) {
        mkdir('uploads',0777,true);
      }
      $newname = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
      move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$newname");
      $image_path = "uploads/$newname";
    }
  }

  if (!$err) {
    $st = $pdo->prepare("INSERT INTO news(title,category_id,details,image_path,user_id) VALUES(?,?,?,?,?)");
    $st->execute([$title,$category_id,$details,$image_path,$user_id]);
    $msg = 'News added successfully';
  }
}

include 'header.php';
?>
<h2>Add News</h2>
<?php if($msg) echo "<div style='color:green'>$msg</div>"; ?>
<?php if($err) echo "<div style='color:red'>$err</div>"; ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="row"><label>Title</label><input type="text" name="title"></div>
  <div class="row"><label>Category</label>
    <select name="category_id">
      <option value="">-- Select Category --</option>
      <?php foreach($cats as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Details</label><textarea name="details" rows="6"></textarea></div>
  <div class="row"><label>Image (optional)</label><input type="file" name="image" accept="image/*"></div>
  <button class="btn">Save</button>
</form>
<?php include 'footer.php'; ?>
