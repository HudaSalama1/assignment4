<?php
require_once 'db.php';
require_login();
check_csrf();

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT * FROM news WHERE id=? LIMIT 1");
$st->execute([$id]);
$item = $st->fetch();
if (!$item) { http_response_code(404); exit('News not found'); }

// fetch categories
$cats = $pdo->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

$msg = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $details = trim($_POST['details'] ?? '');
  $image_path = $item['image_path'];

  if ($title === '' || !$category_id || $details === '') {
    $err = 'Please fill in all required fields';
  }

  // handle new image upload (optional)
  if (!$err && !empty($_FILES['image']['name'])) {
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,$allowed)) {
      $err = 'Unsupported image format';
    } elseif ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
      $err = 'Upload error';
    } else {
      if (!is_dir('uploads')) mkdir('uploads',0777,true);
      $newname = time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
      move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$newname");
      $image_path = "uploads/$newname";
    }
  }

  if (!$err) {
    $st = $pdo->prepare("UPDATE news SET title=?, category_id=?, details=?, image_path=? WHERE id=?");
    $st->execute([$title,$category_id,$details,$image_path,$id]);
    $msg = 'News updated successfully';
    // reload updated item
    $st = $pdo->prepare("SELECT * FROM news WHERE id=?"); 
    $st->execute([$id]); 
    $item = $st->fetch();
  }
}

include 'header.php';
?>
<h2>Edit News</h2>
<?php if($msg) echo "<div style='color:green'>$msg</div>"; ?>
<?php if($err) echo "<div style='color:red'>$err</div>"; ?>
<form method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
  <div class="row"><label>Title</label>
    <input type="text" name="title" value="<?= htmlspecialchars($item['title']) ?>">
  </div>
  <div class="row"><label>Category</label>
    <select name="category_id">
      <?php foreach($cats as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id']==$item['category_id']?'selected':''; ?>>
          <?= htmlspecialchars($c['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="row"><label>Details</label>
    <textarea name="details" rows="6"><?= htmlspecialchars($item['details']) ?></textarea>
  </div>
  <div class="row">
    <label>Image (optional)</label>
    <?php if($item['image_path']): ?>
      <div><img src="<?= htmlspecialchars($item['image_path']) ?>" alt="" style="max-height:80px"></div>
    <?php endif; ?>
    <input type="file" name="image" accept="image/*">
  </div>
  <button class="btn">Update</button>
  <a class="btn-secondary" href="news_list.php">Back</a>
</form>
<?php include 'footer.php'; ?>
