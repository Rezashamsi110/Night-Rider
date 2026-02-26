<?php
session_start();
require_once 'config.php';
$mysqli = db_connect();

// fetch products
$stmt = $mysqli->prepare('SELECT id, name, description, price, image FROM products ORDER BY created_at DESC');
$stmt->execute();
$res = $stmt->get_result();
$products = $res->fetch_all(MYSQLI_ASSOC);

// cart item count
$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0;
?>
<!doctype html>
<html lang="fa">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Night Rider - فروشگاه موتور سیکلت</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="brand">
            <h1>Night Rider</h1>
            <p class="tag">فروشگاه موتور سیکلت</p>
        </div>
        <nav class="main-nav">
            <a href="about.php">درباره ما</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="profile.php">حساب من</a>
            <?php else: ?>
                <a href="register.php">ثبت‌نام</a>
                <a href="login.php">ورود</a>
            <?php endif; ?>
            <a class="cart-link" href="cart.php">سبد خرید (<?php echo $cart_count; ?>)</a>
            <a href="admin_area/login.php" class="admin-link">پنل مدیریت</a>
        </nav>
    </header>

    <main class="container">
        <section class="products-grid">
            <?php if (count($products) === 0): ?>
                <p>هیچ محصولی موجود نیست.</p>
            <?php else: foreach ($products as $p): ?>
                <article class="card">
                    <?php if (!empty($p['image']) && file_exists('assets/uploads/' . $p['image'])): ?>
                        <img src="assets/uploads/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                    <?php else: ?>
                        <div class="no-image">تصویر ندارد</div>
                    <?php endif; ?>
                    <h2><?php echo htmlspecialchars($p['name']); ?></h2>
                    <p class="price"><?php echo number_format($p['price'], 2); ?> تومان</p>
                    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                        <label>تعداد: <input type="number" name="qty" value="1" min="1" style="width:60px"></label>
                        <button type="submit" class="btn-buy">افزودن به سبد</button>
                    </form>
                </article>
            <?php endforeach; endif; ?>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; Night Rider</p>
    </footer>
</body>
</html>
