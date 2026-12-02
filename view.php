<?php
require 'config/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->execute([$id]);
$d = $stmt->fetch();
if (!$d) { flash('Donor not found.', 'error'); header('Location: index.php'); exit; }
$pageTitle = $d['name'];
require 'includes/header.php';
?>
<div class="card">
  <h1><?= e($d['name']) ?> <span class="badge"><?= e($d['blood_group']) ?></span></h1>
  <dl class="details">
    <dt>City</dt><dd><?= e($d['city']) ?></dd>
    <dt>Phone</dt><dd><a href="tel:<?= e($d['phone']) ?>"><?= e($d['phone']) ?></a></dd>
    <dt>Email</dt><dd><?= $d['email'] ? '<a href="mailto:' . e($d['email']) . '">' . e($d['email']) . '</a>' : '—' ?></dd>
    <dt>Last Donation</dt><dd><?= $d['last_donation'] ? e($d['last_donation']) : '—' ?></dd>
    <dt>Availability</dt><dd><?= $d['is_available'] ? '<span class="pill ok">Available</span>' : '<span class="pill no">Unavailable</span>' ?></dd>
    <dt>Notes</dt><dd><?= $d['notes'] ? nl2br(e($d['notes'])) : '—' ?></dd>
    <dt>Registered</dt><dd><?= e($d['created_at']) ?></dd>
  </dl>
  <div class="form-actions">
    <a class="btn" href="edit.php?id=<?= (int)$d['id'] ?>">Edit</a>
    <a class="btn btn-ghost" href="index.php">Back to list</a>
  </div>
</div>
<?php require 'includes/footer.php'; ?>