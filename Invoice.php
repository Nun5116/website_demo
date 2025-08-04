<?php
session_start();

if (!isset($_SESSION['customer']) || !isset($_SESSION['cart'])) {
    header('Location: bread.php');
    exit;
}

$customer = $_SESSION['customer'];
$cart = $_SESSION['cart'];
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Invoice - SeavLinh Shop Bread</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>

<body class="bg-gradient-to-br from-amber-50 to-orange-100 min-h-screen py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-xl p-8">
        <h1 class="text-4xl font-bold mb-6 text-center text-amber-600 flex items-center justify-center">
            <i data-lucide="receipt" class="w-8 h-8 mr-3"></i>
            Invoice
        </h1>

        <section class="mb-8">
            <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                <i data-lucide="user" class="w-5 h-5 mr-2 text-amber-600"></i>
                Customer Details
            </h2>
            <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-amber-500">
                <p class="mb-2"><strong>Name:</strong> <?= htmlspecialchars(isset($customer['CustName']) ? $customer['CustName'] : 'N/A') ?></p>
                <p class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars(isset($customer['Phone']) ? $customer['Phone'] : 'N/A') ?></p>
                <p class="mb-2"><strong>Email:</strong> <?= htmlspecialchars(isset($customer['Email']) ? $customer['Email'] : 'N/A') ?></p>
                <p><strong>Address:</strong> <?= nl2br(htmlspecialchars(isset($customer['Address']) ? $customer['Address'] : 'N/A')) ?></p>
            </div>
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                <i data-lucide="shopping-bag" class="w-5 h-5 mr-2 text-amber-600"></i>
                Order Summary
            </h2>
            <div class="overflow-x-auto rounded-lg shadow-sm">
                <table class="w-full border-collapse border border-gray-300">
                    <thead class="bg-gradient-to-r from-amber-500 to-orange-500 text-white">
                        <tr>
                            <th class="border border-gray-300 p-3 text-left">Code</th>
                            <th class="border border-gray-300 p-3 text-left">Name</th>
                            <th class="border border-gray-300 p-3 text-right">Qty</th>
                            <th class="border border-gray-300 p-3 text-right">Price</th>
                            <th class="border border-gray-300 p-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item):
                            $subtotal = $item['price'] * $item['qty'];
                            $total += $subtotal;
                        ?>
                        <tr class="hover:bg-amber-50 transition-colors">
                            <td class="border border-gray-300 p-3"><?= htmlspecialchars($item['code']) ?></td>
                            <td class="border border-gray-300 p-3"><?= htmlspecialchars($item['name']) ?></td>
                            <td class="border border-gray-300 p-3 text-right"><?= $item['qty'] ?></td>
                            <td class="border border-gray-300 p-3 text-right">$<?= number_format($item['price'], 2) ?></td>
                            <td class="border border-gray-300 p-3 text-right font-semibold text-green-600">$<?= number_format($subtotal, 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="bg-gray-800 text-white">
                            <td colspan="4" class="border border-gray-300 p-3 text-right font-bold text-lg">Total</td>
                            <td class="border border-gray-300 p-3 text-right font-bold text-xl text-green-300">$<?= number_format($total, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>

        <div class="mt-8 flex justify-center gap-4 flex-wrap">
            <a href="bread.php" class="px-6 py-3 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center">
                <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
                Back to Shop
            </a>
            <button onclick="submitInvoiceAndPrint()" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center">
                <i data-lucide="printer" class="w-4 h-4 mr-2"></i>
                Print Invoice
            </button>
            <button onclick="showQRCode()" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center">
                <i data-lucide="qr-code" class="w-4 h-4 mr-2"></i>
                Pay by QR
            </button>
            <button onclick="submitInvoiceAndPrint()" class="px-6 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-all duration-300 transform hover:scale-105 shadow-lg flex items-center">
                <i data-lucide="truck" class="w-4 h-4 mr-2"></i>
                Pay on Delivery
            </button>
        </div>
    </div>

    <div id="qr-overlay" class="hidden fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl p-8 shadow-2xl relative w-96 text-center">
            <button onclick="closeQRCode()" class="absolute top-3 right-3 text-gray-600 hover:text-red-600 text-2xl font-bold">&times;</button>
            <h2 class="text-xl font-bold mb-4 text-gray-800 flex items-center justify-center">
                <i data-lucide="qr-code" class="w-6 h-6 mr-2 text-blue-600"></i>
                Scan to Pay
            </h2>
            <div class="bg-gray-100 p-4 rounded-lg mb-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=YourPaymentInfo"
                     alt="QR Code" class="mx-auto">
            </div>
            <p class="text-gray-700 mb-2">Use your banking app to scan and pay.</p>
            <p class="text-lg font-bold text-green-600">Total: $<?= number_format($total, 2) ?></p>
        </div>
    </div>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        function submitInvoiceAndPrint() {
            const customer = <?php echo json_encode(isset($_SESSION['customer']) ? $_SESSION['customer'] : null); ?>;
            const cart = <?php echo json_encode(isset($_SESSION['cart']) ? $_SESSION['cart'] : []); ?>;

            if (!customer || cart.length === 0) {
                alert("No customer or cart data found!");
                return;
            }

            fetch('src/save_sales.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ customer, cart })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.print(); // Print only if save successful
                    window.location.href = 'homepage.php';
                } else {
                    alert("Failed to save sales: " + data.error);
                }
            })
            .catch(() => alert("Error saving sales."));
        }

        function showQRCode() {
            document.getElementById('qr-overlay').classList.remove('hidden');
        }

        function closeQRCode() {
            document.getElementById('qr-overlay').classList.add('hidden');
        }
    </script>
</body>
</html>
