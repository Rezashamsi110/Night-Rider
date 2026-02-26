<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>سبد خرید</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header class="site-header"><div class="brand"><h1>Night Rider</h1></div><nav class="main-nav"><a href="index.php">ادامه خرید</a></nav></header>
    <main class="container">
        <h2>سبد خرید شما</h2>
        <?php if (empty($cart)): ?>
            <p>سبد خرید خالی است.</p>
        <?php else: ?>
            <table class="cart-table">
                <thead><tr><th>محصول</th><th>قیمت</th><th>تعداد</th><th>جمع</th><th>عملیات</th></tr></thead>
                <tbody>
                    <?php foreach ($cart as $idx => $it): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($it['name']); ?></td>
                            <td><?php echo number_format($it['price'],2); ?></td>
                            <td><?php echo $it['qty']; ?></td>
                            <td><?php echo number_format($it['price'] * $it['qty'],2); ?></td>
                            <td><a class="btn danger" href="remove_from_cart.php?index=<?php echo $idx; ?>">حذف</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="total">جمع کل: <?php echo number_format($total,2); ?> تومان</p>
            <p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="btn" href="checkout.php">ادامه برای تسویه</a>
                <?php else: ?>
                    <a class="btn" href="login.php">ورود یا ثبت‌نام برای ادامه</a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    </main>
</body>
</html>
