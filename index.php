<?php
require 'config.php';
$rows = $pdo->query("SELECT id, package_name, category, price, available_seats FROM packages ORDER BY id")->fetchAll();
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Travel Package Information System</title></head><body>
<h1>Travel Package Information System</h1><p><a href="create.php">Add New</a></p>
<?php if ($rows): ?><table border="1" cellpadding="8">
<tr><th>ID</th><th>Package Name</th><th>Category</th><th>Price</th><th>Available Seats</th><th>Actions</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['id']) ?></td><td><?= e($r['package_name']) ?></td><td><?= e($r['category']) ?></td><td><?= number_format((float)$r['price'], 2) ?></td><td><?= e($r['available_seats']) ?></td>
<td><a href="view.php?id=<?= e($r['id']) ?>">View</a> |
<a href="edit.php?id=<?= e($r['id']) ?>">Edit</a> |
<a href="delete.php?id=<?= e($r['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php else: ?><p>No records found.</p><?php endif; ?>
</body></html>
