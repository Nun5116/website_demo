<?php
require_once __DIR__ . '/../DbCon/connection.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim(isset($_POST['CustName']) ? $_POST['CustName'] : '');
    $phone = trim(isset($_POST['Phone']) ? $_POST['Phone'] : '');
    $email = trim(isset($_POST['Email']) ? $_POST['Email'] : '');
    $address = trim(isset($_POST['Address']) ? $_POST['Address'] : '');

    // Basic validation
    if (!$name || !$phone || !$email || !$address) {
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }

    // Check if customer already exists by email or phone
    $sqlCheck = "SELECT * FROM TbCustomer WHERE Email = :email OR Phone = :phone LIMIT 1";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bindValue(':email', $email);
    $stmtCheck->bindValue(':phone', $phone);
    $stmtCheck->execute();
    if ($stmtCheck->fetch(PDO::FETCH_ASSOC)) {
        echo json_encode(['error' => 'Customer with this email or phone already exists']);
        exit;
    }

    // Insert new customer
    $sqlInsert = "INSERT INTO TbCustomer (CustName, Phone, Email, Address) VALUES (:name, :phone, :email, :address)";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bindValue(':name', $name);
    $stmtInsert->bindValue(':phone', $phone);
    $stmtInsert->bindValue(':email', $email);
    $stmtInsert->bindValue(':address', $address);

    if ($stmtInsert->execute()) {
        echo json_encode(['success' => true, 'message' => 'Customer added successfully']);
    } else {
        echo json_encode(['error' => 'Failed to add customer']);
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
