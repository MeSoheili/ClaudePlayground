<?php
// Demo: visit /hello-world/index.php on your cPanel host
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Hello World</title>
</head>
<body>
  <h1>Hello, World! 👋</h1>
  <p>PHP <?= htmlspecialchars(PHP_VERSION) ?> &middot; <?= date('Y-m-d H:i:s') ?></p>
</body>
</html>
