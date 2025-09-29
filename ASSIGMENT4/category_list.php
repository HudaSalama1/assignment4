<?php
require_once 'db.php';
require_login();
$cats = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
include 'header.php';
?>
<h2>Categories</h2>
<table>
  <thead><tr><th>#</th><th>Name</th><th>Created</th></tr></thead>
  <tbody>
    <?php foreach($cats as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= $c['created_at'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include 'footer.php'; ?>
