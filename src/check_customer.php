<?php
require_once __DIR__ . '/../DbCon/connection.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim(isset($_POST['emailOrPhone']) ? $_POST['emailOrPhone'] : '');

    if (!$input) {
        echo json_encode(['error' => 'Email or phone is required']);
        exit;
    }

    $sql = "SELECT * FROM TbCustomer WHERE Email = :input OR Phone = :input LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':input', $input);
    $stmt->execute();
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer) {
        echo json_encode(['found' => true, 'customer' => $customer]);
    } else {
        echo json_encode(['found' => false, 'message' => 'Customer not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
