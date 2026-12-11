<?php
require 'config.php';
$id = get_package_id();
$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$id]);
$package = $stmt->fetch();
if (!$package) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['confirm'] ?? '') === 'yes') {
    $delete = $pdo->prepare("DELETE FROM packages WHERE id = ?");
    $delete->execute([$id]);
    header('Location: index.php');
    exit;
}
page_header('Delete Travel Package');
?>
<p>Are you sure you want to delete this package?</p>
<div class="details">
    <p><strong>Package Name:</strong> <?= h($package['package_name']) ?></p>
    <p><strong>Category:</strong> <?= h($package['category']) ?></p>
</div>
<form method="POST">
    <input type="hidden" name="confirm" value="yes">
    <button type="submit" style="background:#c62828">Confirm Delete</button>
    <a href="index.php">Cancel</a>
</form>
<?php page_footer(); ?>