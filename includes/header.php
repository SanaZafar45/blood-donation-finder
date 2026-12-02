<?php $pageTitle = $pageTitle ?? 'Blood Donation Finder'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="index.php">🩸 Blood Donation Finder</a>
  <nav>
    <a href="index.php">Find Donors</a>
    <a class="btn btn-light" href="create.php">+ Register Donor</a>
  </nav>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
<?php endif; ?>