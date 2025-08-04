<?php
session_start();
header('Content-Type: application/json');

// Read raw POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON']);
    exit;
}

if (empty($data['customer']) || empty($data['cart'])) {
    echo json_encode(['success' => false, 'error' => 'Missing customer or cart data']);
    exit;
}

$_SESSION['customer'] = $data['customer'];
$_SESSION['cart'] = $data['cart'];

// You can optionally save timestamp, order ID, etc here

echo json_encode(['success' => true]);
