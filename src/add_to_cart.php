<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = $_POST['code'];
    $name = $_POST['name'];
    $price = floatval($_POST['price']);
    $qty = intval($_POST['qty']);

    if ($qty <= 0) $qty = 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['code'] === $code) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'code' => $code,
            'name' => $name,
            'price' => $price,
            'qty' => $qty
        ];
    }

    header('Location: bread.php'); // Redirect back
    exit;
}
?>
