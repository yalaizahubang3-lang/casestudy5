<?php
require 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Travel Package Information System</title></head><body>
<h1>Travel Package Information System Details</h1><p><strong>ID:</strong> <?= e($r['id']) ?></p><p><strong>Package Name:</strong> <?= e($r['package_name']) ?></p><p><strong>Category:</strong> <?= e($r['category']) ?></p><p><strong>Price:</strong> <?= number_format((float)$r['price'], 2) ?></p><p><strong>Available Seats:</strong> <?= e($r['available_seats']) ?></p>
<p><a href="index.php">Back</a></p></body></html>
