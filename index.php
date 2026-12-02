<?php
require 'config/db.php';
$pageTitle = 'Find Blood Donors';

$blood  = $_GET['blood_group'] ?? '';
$city   = trim($_GET['city'] ?? '');
$avail  = $_GET['available'] ?? '';

$sql    = "SELECT * FROM donors WHERE 1=1";
$params = [];

if ($blood !== '') { $sql .= " AND blood_group = ?"; $params[] = $blood; }
if ($city !== '')  { $sql .= " AND city LIKE ?";     $params[] = "%$city%"; }
if ($avail === '1'){ $sql .= " AND is_available = 1"; }

$sql .= " ORDER BY is_available DESC, name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$donors = $stmt->fetchAll();

$groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'];
require 'includes/header.php';
?>

<section class="hero">
  <h1>Find a blood donor near you</h1>
  <p>Search by blood group and city. Contact details are one click away.</p>
</section>

<form class="filters" method="get" action="index.php">
  <select name="blood_group">
    <option value="">All Blood Groups</option>
    <?php foreach ($groups as $g): ?>
      <option value="<?= e($g) ?>" <?= $blood === $g ? 'selected' : '' ?>><?= e($g) ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="city" placeholder="City (e.g. Lahore)" value="<?= e($city) ?>">
  <label class="check">
    <input type="checkbox" name="available" value="1" <?= $avail === '1' ? 'checked' : '' ?>> Available only
  </label>
  <button class="btn" type="submit">Search</button>
  <a class="btn btn-ghost" href="index.php">Reset</a>
</form>

<p class="result-count"><?= count($donors) ?> donor(s) found</p>

<div class="table-wrap">
<table>
  <thead>
    <tr><th>Name</th><th>Blood Group</th><th>City</th><th>Phone</th><th>Available</th><th>Actions</th></tr>
  </thead>
  <tbody>
  <?php if (!$donors): ?>
    <tr><td colspan="6" class="empty">No donors matched your search.</td></tr>
  <?php endif; ?>
  <?php foreach ($donors as $d): ?>
    <tr>
      <td><a href="view.php?id=<?= (int)$d['id'] ?>"><?= e($d['name']) ?></a></td>
      <td><span class="badge"><?= e($d['blood_group']) ?></span></td>
      <td><?= e($d['city']) ?></td>
      <td><?= e($d['phone']) ?></td>
      <td><?= $d['is_available'] ? '<span class="pill ok">Yes</span>' : '<span class="pill no">No</span>' ?></td>
      <td class="actions">
        <a class="btn btn-sm" href="view.php?id=<?= (int)$d['id'] ?>">View</a>
        <a class="btn btn-sm btn-ghost" href="edit.php?id=<?= (int)$d['id'] ?>">Edit</a>
        <form method="post" action="delete.php" onsubmit="return confirm('Delete this donor?');">
          <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
          <button class="btn btn-sm btn-danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>

<?php require 'includes/footer.php'; ?>