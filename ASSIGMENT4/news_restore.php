<?php
require_once 'db.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
  $st = $pdo->prepare("UPDATE news SET status='active' WHERE id=?");
  $st->execute([$id]);
}
header('Location: news_deleted.php');
