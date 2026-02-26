<?php
session_start();
require_once 'config.php';
$mysqli = db_connect();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (empty($email) || empty($password)) {
        $error = 'ایمیل و رمز عبور الزامی هستند.';
    } else {
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->fetch_assoc()) {
            $error = 'این ایمیل قبلاً ثبت شده است.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $email, $hash);
            if ($stmt->execute()) {
                $_SESSION['user_id'] = $mysqli->insert_id;
                $_SESSION['user_name'] = $name;
                header('Location: index.php');
                exit;
            } else {
                $error = 'خطا در ثبت‌نام: ' . $stmt->error;
            }
        }
    }
}
?>
<!doctype html>
<html lang="fa">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ثبت‌نام</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header class="site-header"><div class="brand"><h1>Night Rider</h1></div></header>
    <main class="container">
        <h2>ثبت‌نام مشتری</h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="post">
            <label>نام: <input type="text" name="name"></label>
            <label>ایمیل: <input type="email" name="email" required></label>
            <label>رمز عبور: <input type="password" name="password" required></label>
            <button type="submit">ثبت‌نام</button>
            
        </form>
        <p>قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php">ورود</a></p>
        <p style="margin-top:15px;">
    <a href="index.php" class="back-link">← بازگشت به فروشگاه</a>
</p>

    </main>
</body>
</html>
