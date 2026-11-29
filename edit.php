<?php
require 'config.php';
$id = $_SERVER['REQUEST_METHOD'] === 'POST'
    ? filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT)
    : filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid ID. <a href="index.php">Back</a>'); }
$s = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$s->execute([$id]); $r = $s->fetch();
if (!$r) { http_response_code(404); exit('Record not found. <a href="index.php">Back</a>'); }
$package_name = '';
$category = '';
$price = '';
$available_seats = '';
$package_name = $r['package_name'];
$category = $r['category'];
$price = $r['price'];
$available_seats = $r['available_seats'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $package_name = trim($_POST['package_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $available_seats = trim($_POST['available_seats'] ?? '');
    if ($package_name === '' || strlen($package_name) > 100) $errors[] = 'Package name is required (maximum 100 characters).';
    if ($category === '' || strlen($category) > 50) $errors[] = 'Category is required (maximum 50 characters).';
    if ($price === '' || !preg_match('/^\d+(?:\.\d{1,2})?$/', $price)) $errors[] = 'Price must be zero or greater with at most two decimal places.';
    if ($available_seats === '' || !preg_match('/^\d+$/', $available_seats)) $errors[] = 'Available seats must be a whole number greater than or equal to zero.';

    if (!$errors) {
        $s = $pdo->prepare("UPDATE packages SET " . implode(", ", array_map(fn($c) => "$c = ?", explode(", ", "package_name, category, price, available_seats"))) . " WHERE id = ?");
        $s->execute([$package_name, $category, $price, $available_seats, $id]);
        header('Location: view.php?id=' . $id); exit;
    }
}
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Travel Package Information System</title></head><body>
<h1>Edit Travel Package Information System (ID: <?= e($id) ?>)</h1>
<?php if ($errors): ?><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul><?php endif; ?>
<form method="post" action="edit.php"><input type="hidden" name="id" value="<?= e($id) ?>"><p><label>Package Name: <input type="text" name="package_name" required maxlength="100" value="<?= e($package_name) ?>"></label></p>
<p><label>Category: <input type="text" name="category" required maxlength="50" value="<?= e($category) ?>"></label></p>
<p><label>Price: <input type="number" name="price" required min="0" step="0.01" value="<?= e(number_format((float)$price, 2, '.', '')) ?>"></label></p>
<p><label>Available Seats: <input type="number" name="available_seats" required min="0" step="1" value="<?= e($available_seats) ?>"></label></p>
<button type="submit">Update</button></form>
<p><a href="view.php?id=<?= e($id) ?>">Cancel</a></p></body></html>
