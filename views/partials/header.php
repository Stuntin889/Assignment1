<?php
$title = $title ?? "Assignment 1";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($title) ?></title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 16px; }
    nav { display:flex; justify-content: space-between; align-items:center; margin-bottom: 18px; }
    .card { border:1px solid #ddd; border-radius: 10px; padding: 16px; margin-bottom: 16px; }
    input { width: 100%; padding: 10px; margin: 6px 0 12px; }
    button, a.btn { padding: 10px 14px; border-radius: 8px; border: 0; background:#111; color:white; text-decoration:none; display:inline-block; }
    a.link { color:#111; }
    table { width:100%; border-collapse: collapse; }
    th, td { border-bottom: 1px solid #eee; padding: 10px; text-align:left; }
    .error { color: #b00020; margin-bottom: 10px; }
    .muted { color:#666; }
  </style>
</head>
<body>
<nav>
  <div><strong>Student Info App</strong></div>
  <div>
    <?php if (isset($_SESSION["user_id"])): ?>
      <span class="muted">Hi, <?= htmlspecialchars($_SESSION["username"] ?? "User") ?></span>
      <a class="btn" href="index.php?action=logout" style="margin-left:10px;">Logout</a>
    <?php endif; ?>
  </div>
</nav>