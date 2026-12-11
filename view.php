<?php
require 'config.php';
$id = get_package_id();
$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$id]);
$package = $stmt->fetch();
if (!$package) { header('Location: index.php'); exit; }
page_header('Travel Package Details');
?>
<div class="details">
    <p><strong>ID:</strong> <?= h($package['id']) ?></p>
    <p><strong>Package Name:</strong> <?= h($package['package_name']) ?></p>
    <p><strong>Category:</strong> <?= h($package['category']) ?></p>
    <p><strong>Price:</strong> <?= number_format((float)$package['price'], 2) ?></p>
    <p><strong>Available Seats:</strong> <?= h($package['available_seats']) ?></p>
</div>
<a href="index.php">Back</a>
<?php page_footer(); ?>