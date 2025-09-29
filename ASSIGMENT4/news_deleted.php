<?php
require_once 'db.php';
require_login();

$sql = "SELECT n.id, n.title, c.name AS category, u.name AS author, n.created_at
        FROM news n
        JOIN categories c ON c.id = n.category_id
        JOIN users u ON u.id = n.user_id
        WHERE n.status='deleted'
        ORDER BY n.id DESC";
$rows = $pdo->query($sql)->fetchAll();

include 'header.php';
?>
<h2>Deleted News</h2>
<table>
  <thead>
    <tr><th>#</th><th>Title</th><th>Category</th><th>Author</th><th>Created</th><th>Actions</th></tr>
  </thead>
  <tbody>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['category']) ?></td>
        <td><?= htmlspecialchars($r['author']) ?></td>
        <td><?= $r['created_at'] ?></td>
        <td><a class="btn" href="news_restore.php?id=<?= $r['id'] ?>">Restore</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include 'footer.php'; ?>
