<?php
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $it) $total += $it['price'] * $it['qty'];
$_SESSION['cart'] = [];
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>تسویه</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header class="site-header"><div class="brand"><h1>Night Rider</h1></div></header>
    <main class="container">
        <h2>تسویه</h2>
        <p>سفارش شما با موفقیت ثبت شد. جمع پرداختی: <?php echo number_format($total,2); ?> تومان</p>
        <p>با تشکر از خرید شما!</p>
        <p><a href="index.php">بازگشت به فروشگاه</a></p>
    </main>
</body>
</html>
