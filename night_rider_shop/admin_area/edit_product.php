<?php
session_start();
require_once '../config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
$mysqli = db_connect();
$error = '';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $image = $_POST['old_image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $uploadsDir = __DIR__ . '/../assets/uploads/';
        if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = uniqid('img_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadsDir . $image);
    }
    $stmt = $mysqli->prepare('UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?');
    $stmt->bind_param('ssdsi', $name, $desc, $price, $image, $id);
    if ($stmt->execute()) { header('Location: dashboard.php'); exit; } else $error = 'خطا: ' . $stmt->error;
} else {
    $stmt = $mysqli->prepare('SELECT id, name, description, price, image FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if (!$product) { header('Location: dashboard.php'); exit; }
}
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ویرایش محصول</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container"><h2>ویرایش محصول</h2><?php if($error) echo '<p class="error">'.$error.'</p>'; ?>
    <form method="post" enctype="multipart/form-data">
        <label>نام: <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>"></label>
        <label>توضیحات: <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></label>
        <label>قیمت: <input type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($product['price']); ?>"></label>
        <p>تصویر فعلی:
        <?php if (!empty($product['image']) && file_exists('../assets/uploads/' . $product['image'])): ?>
            <img src="../assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" style="max-width:120px;">
        <?php else: echo 'ندارد'; endif; ?></p>
     <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($product['image'] ?? ''); ?>">
        <label>تصویر جدید: <input type="file" name="image" accept="image/*"></label>
        <button type="submit">ذخیره</button>
    </form>
    <p><a href="dashboard.php">&larr; بازگشت</a></p></main></body></html>
