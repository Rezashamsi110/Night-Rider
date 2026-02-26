<?php
session_start();
require_once '../config.php';
$mysqli = db_connect();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt = $mysqli->prepare('SELECT id, password FROM admins WHERE username = ?');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $row['id'];
            header('Location: dashboard.php');
            exit;
        } else $error = 'نام کاربری یا رمز اشتباه است.';
    } else $error = 'نام کاربری یا رمز اشتباه است.';
}
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ورود مدیر</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-page">
    <div class="auth-card">
        <h2>ورود مدیر (Night Rider)</h2>
        <?php if ($error): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <form method="post">
            <label>نام کاربری<input type="text" name="username" required></label>
            <label>رمز عبور<input type="password" name="password" required></label>
            <button type="submit">ورود</button>
        </form>
        <p><a href="../index.php">&larr; بازگشت به فروشگاه</a></p>
    </div>
</body>
</html>
