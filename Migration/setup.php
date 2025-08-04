<?php
// DB credentials
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "Orderingdb";

try {
    // Connect without DB to create it
    $conn = new PDO("mysql:host=$host", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create DB if not exists
    $conn->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    echo "Database '$dbname' created or already exists.<br>";
} catch (PDOException $e) {
    die("❌ Could not create database: " . $e->getMessage());
}

// Connect with DB
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create tables if not exist
    $conn->exec("
        CREATE TABLE IF NOT EXISTS Tbproduct (
            ID INT AUTO_INCREMENT PRIMARY KEY,
            ProductCode VARCHAR(30) NOT NULL UNIQUE,
            ProName VARCHAR(30) NOT NULL,
            Price DOUBLE NOT NULL,
            Qty INT NOT NULL
        );
    ");

    $conn->exec("
        CREATE TABLE IF NOT EXISTS TbCustomer (
            CustID INT AUTO_INCREMENT PRIMARY KEY,
            CustName VARCHAR(50) NOT NULL,
            Phone VARCHAR(15) NOT NULL,
            Email VARCHAR(50),
            Address VARCHAR(100)
        );
    ");

    $conn->exec("
        CREATE TABLE IF NOT EXISTS TbSale (
            SaleID INT AUTO_INCREMENT PRIMARY KEY,
            CustName VARCHAR(50) NOT NULL,
            ProCode VARCHAR(30) NOT NULL,
            Qty INT NOT NULL,
            Total DOUBLE NOT NULL
        );
    ");

    echo "Tables created or already exist.<br>";

    // Product array - no images included as requested
    $products = [
        ["code" => "CA001", "name" => "Chocolate Truffle Cake", "price" => 20],
        ["code" => "CA002", "name" => "Creamy Vanilla Fruit Cake", "price" => 25],
        ["code" => "CA003", "name" => "Fruit Overload Cake", "price" => 30],
        ["code" => "CA004", "name" => "Fully Loaded Chocolate Truffle", "price" => 27],
        ["code" => "CA005", "name" => "Chocolate Cake Special", "price" => 19],
        ["code" => "CA006", "name" => "Chocolate Dripping Cake", "price" => 50],
        ["code" => "CA007", "name" => "Fancy Birthday Cake", "price" => 35],
        ["code" => "CA008", "name" => "Elegant Cake", "price" => 32],
        ["code" => "CA009", "name" => "Raspberry Lemon Cake", "price" => 20],
        ["code" => "CA010", "name" => "Heart Shaped Cake", "price" => 22],
        ["code" => "CA011", "name" => "Love It Cake", "price" => 23],
        ["code" => "CA012", "name" => "Pink Shaded Rose Cake", "price" => 15],
        ["code" => "C001", "name" => "Espresso", "price" => 2],
        ["code" => "C002", "name" => "Latte", "price" => 3],
        ["code" => "C003", "name" => "Cappuccino", "price" => 3],
        ["code" => "C004", "name" => "Americano", "price" => 3],
        ["code" => "C005", "name" => "Mocha", "price" => 2],
        ["code" => "C006", "name" => "Macchiato", "price" => 3],
        ["code" => "B001", "name" => "Whole Wheat Bread", "price" => 4],
        ["code" => "B002", "name" => "French Bread", "price" => 4],
        ["code" => "B003", "name" => "Banana Bread", "price" => 4],
        ["code" => "B004", "name" => "Cheesy Garlic Bread", "price" => 4],
        ["code" => "B005", "name" => "Japanese Milk Bread", "price" => 3],
        ["code" => "B006", "name" => "Milk Bread", "price" => 4],
        ["code" => "B007", "name" => "French Toast Bread", "price" => 3],
        ["code" => "B008", "name" => "Soft White Bread", "price" => 3],
    ];

    // Prepare statements for check & insert
    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM Tbproduct WHERE ProductCode = :code");
    $insertStmt = $conn->prepare("INSERT INTO Tbproduct (ProductCode, ProName, Price, Qty) VALUES (:code, :name, :price, :qty)");

    foreach ($products as $p) {
        $checkStmt->execute([':code' => $p['code']]);
        $exists = $checkStmt->fetchColumn();

        if (!$exists) {
            $insertStmt->execute([
                ':code' => $p['code'],
                ':name' => $p['name'],
                ':price' => $p['price'],
                ':qty' => 0
            ]);
            echo "Inserted product: {$p['code']} - {$p['name']}<br>";
        } else {
            echo "Skipped (exists): {$p['code']} - {$p['name']}<br>";
        }
    }

    echo "Product insertion process completed.<br>";

} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}
?>
