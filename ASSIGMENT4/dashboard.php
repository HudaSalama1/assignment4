<?php
require_once 'db.php';
require_login();
include 'header.php';
?>
<h2>Welcome <?= htmlspecialchars($_SESSION['user']['name']) ?></h2>
<p>Use the navigation menu above to manage categories and news.</p>
<?php include 'footer.php'; ?>
