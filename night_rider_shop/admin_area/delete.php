<?php
session_start();
require_once '../config.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
$mysqli = db_connect();
$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $mysqli->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row && !empty($row['image']) && file_exists(__DIR__ . '/../assets/uploads/' . $row['image'])) {
        @unlink(__DIR__ . '/../assets/uploads/' . $row['image']);
    }
    $stmt = $mysqli->prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: dashboard.php');
exit;
?>
