<?php
require 'config.php';
$package_name = $category = $price = $available_seats = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $package_name = trim($_POST['package_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $available_seats = trim($_POST['available_seats'] ?? '');

    if ($package_name === '' || strlen($package_name) > 100) $errors[] = 'Package name is required (maximum 100 characters).';
    if ($category === '' || strlen($category) > 50) $errors[] = 'Category is required (maximum 50 characters).';
    if (!valid_price($price)) $errors[] = 'Price must be zero or greater and have at most two decimal places.';
    if (valid_price($price) && (float)$price < 0) $errors[] = 'Price cannot be negative.';
    if (!valid_seats($available_seats)) $errors[] = 'Available seats must be a whole number greater than or equal to zero.';

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO packages (package_name, category, price, available_seats) VALUES (?, ?, ?, ?)");
        $stmt->execute([$package_name, $category, $price, $available_seats]);
        header('Location: index.php');
        exit;
    }
}
page_header('Add New Travel Package');
?>
<?php if ($errors): ?><div class="error"><?php foreach ($errors as $error): ?><p><?= h($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form method="POST">
    <label>Package Name</label>
    <input type="text" name="package_name" maxlength="100" value="<?= h($package_name) ?>" required>
    <label>Category</label>
    <input type="text" name="category" maxlength="50" value="<?= h($category) ?>" required>
    <label>Price</label>
    <input type="number" name="price" min="0" step="0.01" value="<?= h($price) ?>" required>
    <label>Available Seats</label>
    <input type="number" name="available_seats" min="0" step="1" value="<?= h($available_seats) ?>" required>
    <button type="submit">Save Package</button>
    <a href="index.php">Cancel</a>
</form>
<?php page_footer(); ?>