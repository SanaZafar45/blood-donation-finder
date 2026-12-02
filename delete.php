<?php
require 'config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare("DELETE FROM donors WHERE id = ?");
$stmt->execute([$id]);
flash($stmt->rowCount() ? 'Donor deleted.' : 'Donor not found.', $stmt->rowCount() ? 'success' : 'error');
header('Location: index.php'); exit;