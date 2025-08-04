<?php
session_start();
header('Content-Type: application/json');

try {
    $data = json_decode(file_get_contents('php://input'), true);
    if (!$data || empty($data['customer']) || empty($data['cart'])) {
        throw new Exception('Invalid input');
    }

    $customer = $data['customer'];
    $cart = $data['cart'];

    // DB connection (reuse your connection code)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "Orderingdb";

    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare insert statement
    $stmt = $conn->prepare("INSERT INTO TbSale (CustName, ProCode, Qty, Total) VALUES (:custName, :proCode, :qty, :total)");

    foreach ($cart as $item) {
        $custName = $customer['CustName'] ?? 'Unknown';
        $proCode = $item['code'];
        $qty = $item['qty'];
        $total = $item['price'] * $qty;

        $stmt->execute([
            ':custName' => $custName,
            ':proCode' => $proCode,
            ':qty' => $qty,
            ':total' => $total
        ]);
    }

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
