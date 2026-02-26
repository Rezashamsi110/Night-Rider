<?php
session_start();
require_once 'config.php';
$mysqli = db_connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty = max(1, intval($_POST['qty'] ?? 1));

    $stmt = $mysqli->prepare('SELECT id, name, price, image FROM products WHERE id = ?');
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($product = $res->fetch_assoc()) {
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $product['id']) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = ['id'=>$product['id'],'name'=>$product['name'],'price'=>$product['price'],'image'=>$product['image'],'qty'=>$qty];
        }
    }
}
header('Location: cart.php');
exit;
?>
