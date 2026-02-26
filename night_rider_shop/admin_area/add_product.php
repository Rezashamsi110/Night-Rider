<?php
session_start();
require_once '../config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
$mysqli = db_connect();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $desc = $_POST['description'] ?? '';
    $price = floatval($_POST['price'] ?? 0);
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $uploadsDir = __DIR__ . '/../assets/uploads/';
        if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageName = uniqid('img_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadsDir . $imageName);
    }
    $stmt = $mysqli->prepare('INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssds', $name, $desc, $price, $imageName);
    if ($stmt->execute()) { header('Location: dashboard.php'); exit; } else $error = 'خطا: ' . $stmt->error;
}
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>افزودن محصول</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container"><h2>افزودن محصول</h2><?php if($error) echo '<p class="error">'.$error.'</p>'; ?>
    <form method="post" enctype="multipart/form-data">
        <label>نام: <input type="text" name="name" required></label>
        <label>توضیحات: <textarea name="description"></textarea></label>
        <label>قیمت: <input type="number" step="0.01" name="price" required></label>
        <label>تصویر: <input type="file" name="image" accept="image/*"></label>
        <button type="submit">ذخیره</button>
    </form>
    <p><a href="dashboard.php">&larr; بازگشت</a></p>
</main></body></html>
