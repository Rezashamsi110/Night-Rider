<?php
session_start();
require_once 'config.php';
$mysqli = db_connect();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare('SELECT id, name, password FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'ایمیل یا رمز اشتباه است.';
        }
    } else {
        $error = 'ایمیل یا رمز اشتباه است.';
    }
}
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ورود</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header class="site-header"><div class="brand"><h1>Night Rider</h1></div></header>
    <main class="container">
        <h2>ورود مشتری</h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="post">
            <label>ایمیل: <input type="email" name="email" required></label>
            <label>رمز عبور: <input type="password" name="password" required></label>
            <button type="submit">ورود</button>
        </form>
        <p>حساب ندارید؟ <a href="register.php">ثبت‌نام</a></p>
        <p style="margin-top:15px;">
    <a href="index.php" class="back-link">← بازگشت به فروشگاه</a>
</p>

    </main>
</body>
</html>
