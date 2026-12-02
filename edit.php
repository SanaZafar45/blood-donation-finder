<?php
require 'config/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM donors WHERE id = ?");
$stmt->execute([$id]);
$donor = $stmt->fetch();
if (!$donor) { flash('Donor not found.', 'error'); header('Location: index.php'); exit; }

$pageTitle = 'Edit Donor';
$errors = [];
$groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $group = $_POST['blood_group'] ?? '';
    $city  = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $last  = $_POST['last_donation'] ?: null;
    $avail = isset($_POST['is_available']) ? 1 : 0;
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '')                     $errors[] = 'Name is required.';
    if (!in_array($group, $groups, true)) $errors[] = 'Valid blood group is required.';
    if ($city === '')                     $errors[] = 'City is required.';
    if ($phone === '')                    $errors[] = 'Phone is required.';

    if (!$errors) {
        $stmt = $pdo->prepare("UPDATE donors SET name=?, blood_group=?, city=?, phone=?, email=?,
                               last_donation=?, is_available=?, notes=? WHERE id=?");
        $stmt->execute([$name, $group, $city, $phone, $email ?: null, $last, $avail, $notes ?: null, $id]);
        flash('Donor updated.');
        header('Location: index.php'); exit;
    }
    $donor = array_merge($donor, $_POST);
}
require 'includes/header.php';
?>
<h1>Edit Donor</h1>
<?php if ($errors): ?>
  <div class="alert alert-error"><ul><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
<?php endif; ?>
<form method="post" class="card form">
  <div class="grid-2">
    <label>Full Name *<input type="text" name="name" value="<?= e($donor['name']) ?>" required></label>
    <label>Blood Group *
      <select name="blood_group" required>
        <?php foreach ($groups as $g): ?>
          <option value="<?= e($g) ?>" <?= $donor['blood_group'] === $g ? 'selected' : '' ?>><?= e($g) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>City *<input type="text" name="city" value="<?= e($donor['city']) ?>" required></label>
    <label>Phone *<input type="text" name="phone" value="<?= e($donor['phone']) ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($donor['email']) ?>"></label>
    <label>Last Donation<input type="date" name="last_donation" value="<?= e($donor['last_donation']) ?>"></label>
  </div>
  <label>Notes<textarea name="notes" rows="3"><?= e($donor['notes']) ?></textarea></label>
  <label class="check">
    <input type="checkbox" name="is_available" value="1" <?= $donor['is_available'] ? 'checked' : '' ?>> Currently available
  </label>
  <div class="form-actions">
    <button class="btn" type="submit">Update Donor</button>
    <a class="btn btn-ghost" href="index.php">Cancel</a>
  </div>
</form>
<?php require 'includes/footer.php'; ?>