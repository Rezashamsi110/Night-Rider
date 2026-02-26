<?php
session_start();
require_once '../config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
$mysqli = db_connect();
$stmt = $mysqli->prepare('SELECT id, name, price, image FROM products ORDER BY created_at DESC');
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>داشبورد ادمین</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <header class="site-header">
        <div class="brand"><h1>پنل مدیریت</h1></div>
        <nav class="main-nav"><a href="logout.php">خروج</a> | <a href="../index.php">نمای فروشگاه</a></nav>
    </header>
    <main class="container">
        <p><a class="btn" href="add_product.php">افزودن محصول</a></p>
        <table class="admin-table"><thead><tr><th>تصویر</th><th>نام</th><th>قیمت</th><th>عملیات</th></tr></thead><tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php if(!empty($p['image']) && file_exists('../assets/uploads/' . $p['image'])): ?><img src="../assets/uploads/<?php echo htmlspecialchars($p['image']); ?>" style="max-width:100px;"><?php else: echo '-'; endif; ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo number_format($p['price'],2); ?></td>
                <td><a class="btn" href="edit_product.php?id=<?php echo $p['id']; ?>">ویرایش</a> <a class="btn danger" href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('آیا مطمئنید؟');">حذف</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
    </main>
</body>
</html>
