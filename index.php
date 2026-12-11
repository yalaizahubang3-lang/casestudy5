<?php
require 'config.php';
$stmt = $pdo->query("SELECT id, package_name, category, price, available_seats FROM packages ORDER BY id DESC");
$packages = $stmt->fetchAll();
page_header('Travel Package Information System');
?>
<a class="button" href="create.php">+ Add New Package</a>
<?php if (!$packages): ?>
    <p>No packages found.</p>
<?php else: ?>
<table>
    <tr><th>ID</th><th>Package Name</th><th>Category</th><th>Price</th><th>Available Seats</th><th>Actions</th></tr>
    <?php foreach ($packages as $package): ?>
    <tr>
        <td><?= h($package['id']) ?></td>
        <td><?= h($package['package_name']) ?></td>
        <td><?= h($package['category']) ?></td>
        <td><?= number_format((float)$package['price'], 2) ?></td>
        <td><?= h($package['available_seats']) ?></td>
        <td>
            <a href="view.php?id=<?= h($package['id']) ?>">View</a>
            <a href="edit.php?id=<?= h($package['id']) ?>">Edit</a>
            <a class="danger" href="delete.php?id=<?= h($package['id']) ?>">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<?php page_footer(); ?>