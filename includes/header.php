<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$u = current_user();
$flashMessage = take_flash();
$base = ($u['role'] === 'admin') ? app_url('/admin') : (($u['role'] === 'staff') ? app_url('/staff') : app_url('/resident'));
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | DocuNest</title>
<link rel="stylesheet" href="<?= app_url('/assets/css/app.css') ?>">
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= $base ?>/dashboard.php"><span class="brand-mark">D</span><span>DocuNest<small>Barangay E-Records</small></span></a>
  <div class="profile-mini"><div class="avatar"><?= e(strtoupper(substr($u['name'],0,1))) ?></div><div><strong><?= e($u['name']) ?></strong><small><?= e(ucfirst($u['role'])) ?></small></div></div>
  <nav class="nav">
    <span class="nav-label">WORKSPACE</span>
    <a href="<?= $base ?>/dashboard.php" class="<?= str_contains($_SERVER['PHP_SELF'],'dashboard')?'active':'' ?>">▦ <span>Dashboard</span></a>
    <?php if ($u['role'] !== 'resident'): ?>
      <a href="<?= $base ?>/residents.php">♙ <span>Residents</span></a>
      <a href="<?= $base ?>/households.php">⌂ <span>Households</span></a>
      <a href="<?= $base ?>/requests.php">▤ <span>Certificate Requests</span></a>
      <a href="<?= $base ?>/announcements.php">◉ <span>Announcements</span></a>
    <?php else: ?>
      <a href="<?= $base ?>/profile.php">♙ <span>My Profile</span></a>
      <a href="<?= $base ?>/requests.php">▤ <span>My Requests</span></a>
      <a href="<?= $base ?>/announcements.php">◉ <span>Announcements</span></a>
    <?php endif; ?>
    <?php if ($u['role'] === 'admin'): ?>
      <span class="nav-label">ADMINISTRATION</span>
      <a href="<?= app_url('/admin/users.php') ?>">⚙ <span>User Management</span></a>
      <a href="<?= app_url('/admin/puroks.php') ?>">⌖ <span>Purok Management</span></a>
    <?php endif; ?>
  </nav>
  <a class="logout-link" href="<?= app_url('/logout.php') ?>">↪ <span>Sign out</span></a>
</aside>
<main class="main">
<header class="topbar"><button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button><div><span class="eyebrow">BARANGAY RECORD MANAGEMENT</span><h1><?= e($pageTitle) ?></h1></div><div class="top-user"><span class="status-dot"></span><?= e(ucfirst($u['role'])) ?></div></header>
<div class="content">
<?php if ($flashMessage): ?><div class="alert <?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
