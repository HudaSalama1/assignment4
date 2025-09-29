<?php
require_once 'db.php';
require_login();

// fetch all active news
$sql = "SELECT n.id, n.title, n.status, n.created_at, n.image_path,
               c.name AS category, u.name AS author
        FROM news n
        JOIN categories c ON c.id = n.category_id
        JOIN users u ON u.id = n.user_id
        WHERE n.status='active'
        ORDER BY n.id DESC";
$rows = $pdo->query($sql)->fetchAll();

include 'header.php';
?>
<h2>All News</h2>
<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Title</th>
      <th>Category</th>
      <th>Author</th>
      <th>Created</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <?php if ($rows): ?>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['title']) ?></td>
        <td><?= htmlspecialchars($r['category']) ?></td>
        <td><?= htmlspecialchars($r['author']) ?></td>
        <td><?= $r['created_at'] ?></td>
        <td class="actions">
          <a class="btn-secondary" href="news_edit.php?id=<?= $r['id'] ?>">Edit</a>
          <a class="btn-danger" href="news_delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Move to deleted?');">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
      <tr><td colspan="6">No news found</td></tr>
  <?php endif; ?>
  </tbody>
</table>
<?php include 'footer.php'; ?>
