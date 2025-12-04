<?php
if (!isset($_SESSION)) session_start();
require_once __DIR__ . '/config.php';
function esc($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>GingerRental</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar" role="navigation" aria-label="Main navigation">
  <div class="nav-left">
    <a href="index.php" class="active">Home</a>
    <a href="index.php#fleet">Fleet</a>
    <a href="index.php#about">About</a>
    <a href="index.php#contact">Contact</a>
  </div>
  <div class="nav-right">
    <?php if(!empty($_SESSION['user'])): ?>
      <span style="color:#fff; margin-right:8px;">Hello, <?= esc($_SESSION['user']['fullname']) ?></span>
      <a href="reservation.php">Reserve</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="signup.php">Signup</a>
    <?php endif; ?>
  </div>
</nav>

<!-- small spacer so fixed nav doesn't overlap content -->
<div style="height:72px;"></div>
