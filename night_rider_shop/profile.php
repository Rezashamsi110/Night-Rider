<?php
session_start();
if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; }
require_once 'config.php';
$mysqli = db_connect();
$stmt = $mysqli->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!doctype html>
<html lang="fa"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>پروفایل</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
    <header class="site-header"><div class="brand"><h1>Night Rider</h1></div></header>
    <main class="container">
        <h2>حساب کاربری</h2>
        <p>نام: <?php echo htmlspecialchars($user['name']); ?></p>
        <p>ایمیل: <?php echo htmlspecialchars($user['email']); ?></p>
        <p>عضو از: <?php echo htmlspecialchars($user['created_at']); ?></p>
        <p><a href="logout.php">خروج</a></p>
    </main>
</body>
</html>
