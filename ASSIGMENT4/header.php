<?php require_once 'db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>News Management System</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Tahoma,Arial; margin:0; background:#f7f7f7;}
    header,nav{background:#222; color:#fff;}
    header{padding:12px 16px; font-weight:bold;}
    nav a{color:#fff; text-decoration:none; margin:0 10px; display:inline-block; padding:10px;}
    .wrap{max-width:1000px; margin:20px auto; background:#fff; padding:20px; border-radius:8px;}
    table{width:100%; border-collapse:collapse;}
    th,td{border:1px solid #eee; padding:8px; text-align:left;}
    .actions a{margin:0 6px;}
    .btn{background:#2b6; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none;}
    .btn-danger{background:#c33;}
    .btn-secondary{background:#555;}
    form .row{margin-bottom:12px;}
    input[type=text],input[type=email],input[type=password],textarea,select{width:100%; padding:8px; box-sizing:border-box;}
  </style>
</head>
<body>
<header>News Management Dashboard</header>
<nav>
  <a href="dashboard.php">Home</a>
  <a href="category_add.php">Add Category</a>
  <a href="category_list.php">View Categories</a>
  <a href="news_add.php">Add News</a>
  <a href="news_list.php">View All News</a>
  <a href="news_deleted.php">Deleted News</a>
  <?php if (is_logged_in()): ?>
    <a href="logout.php" style="float:left">Logout</a>
  <?php else: ?>
    <a href="login.php" style="float:left">Login</a>
  <?php endif; ?>
</nav>
<div class="wrap">
