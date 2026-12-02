<?php
require 'config/db.php';
$pageTitle = 'Register Donor';
$errors = [];
$groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $group  = $_POST['blood_group'] ?? '';
    $city   = trim($_POST['city'] ?? '');
    $phone  = trim($_POST['phone'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $last   = $_POST['last_donation'] ?: null;
    $avail  = isset($_POST['is_available']) ? 1 : 0;
    $notes  = trim($_POST['notes'] ?? '');

    if ($name === '')                    $errors[] = 'Name is required.';
    if (!in_array($group, $groups, true)) $errors[] = 'Valid blood group is required.';
    if ($city === '')                    $errors[] = 'City is required.';
    if ($phone === '')                   $errors[] = 'Phone is required.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is invalid.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO donors (name, blood_group, city, phone, email, last_donation, is_available, notes)
                               VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name, $group, $city, $phone, $email ?: null, $last, $avail, $notes ?: null]);
        flash('Donor registered successfully.');
        header('Location: index.php'); exit;
    }
}
require 'includes/header.php';
?>
<h1>Register as a Donor</h1>
<?php if ($errors): ?>
  <div class="alert alert-error"><ul><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
<?php endif; ?>
<form method="post" class="card form">
  <div class="grid-2">
    <label>Full Name *<input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required></label>
    <label>Blood Group *
      <select name="blood_group" required>
        <option value="">-- select --</option>
        <?php foreach ($groups as $g): ?>
          <option value="<?= e($g) ?>" <?= (($_POST['blood_group'] ?? '') === $g) ? 'selected' : '' ?>><?= e($g) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>City *<input type="text" name="city" value="<?= e($_POST['city'] ?? '') ?>" required></label>
    <label>Phone *<input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>" required></label>
    <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
    <label>Last Donation Date<input type="date" name="last_donation" value="<?= e($_POST['last_donation'] ?? '') ?>"></label>
  </div>
  <label>Notes<textarea name="notes" rows="3"><?= e($_POST['notes'] ?? '') ?></textarea></label>
  <label class="check"><input type="checkbox" name="is_available" value="1" checked> Currently available to donate</label>
  <div class="form-actions">
    <button class="btn" type="submit">Save Donor</button>
    <a class="btn btn-ghost" href="index.php">Cancel</a>
  </div>
</form>
<?php require 'includes/footer.php'; ?>