<?php
require 'config.php';
$id = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT)
    : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm'] ?? '') === 'yes') {
    $s = $pdo->prepare("DELETE FROM packages WHERE id = ?");
    $s->execute([$id]); header('Location: index.php'); exit;
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Delete Travel Package Information System</title></head><body>
<h1>Confirm Delete</h1><p>Are you sure you want to delete this record?</p><p><strong>Package Name:</strong> <?= e($r['package_name']) ?></p><p><strong>Category:</strong> <?= e($r['category']) ?></p>
<form method="post" action="delete.php"><input type="hidden" name="id" value="<?= e($id) ?>">
<input type="hidden" name="confirm" value="yes"><button type="submit">Yes, Delete</button></form>
<p><a href="index.php">Cancel</a></p></body></html>
