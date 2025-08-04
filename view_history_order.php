<?php
// order_history.php
require_once __DIR__ . '/DbCon/connection.php';

$db = new Database();
$conn = $db->getConnection(); // PDO instance

// Summary metrics
$totalOrders = 0;
$totalIncome = 0.0;
$totalItemsSold = 0;

try {
    $summaryStmt = $conn->prepare("
        SELECT 
            COUNT(*) AS total_orders,
            IFNULL(SUM(Total), 0) AS total_income,
            IFNULL(SUM(Qty), 0) AS total_items
        FROM TbSale
    ");
    $summaryStmt->execute();
    $summary = $summaryStmt->fetch(PDO::FETCH_ASSOC);
    $totalOrders = $summary['total_orders'];
    $totalIncome = $summary['total_income'];
    $totalItemsSold = $summary['total_items'];

    // Fetch individual sales
    $salesStmt = $conn->prepare("
        SELECT SaleID, CustName, ProCode, Qty, Total
        FROM TbSale
        ORDER BY SaleID DESC
    ");
    $salesStmt->execute();
    $sales = $salesStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error fetching sales data: " . htmlspecialchars($e->getMessage()));
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Order History</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Optional: Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @media print {
      body { background: white; }
      .no-print { display: none !important; }
      .table { page-break-inside: avoid; }
      .container { padding: 0; }
    }
  </style>
</head>
<body class="bg-light">
  <div class="container py-5">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4 no-print">
      <div>
        <h1 class="h2 mb-1">Order History</h1>
        <p class="text-muted mb-0">Overview of sales, income, and items sold.</p>
      </div>
      <div class="mt-3 mt-md-0">
        <button id="export-btn" class="btn btn-outline-secondary me-2"><i class="bi bi-printer"></i> Export / Print</button>
        <button id="new-sale-btn" class="btn btn-primary"><i class="bi bi-plus-circle"></i> New Sale</button>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-uppercase fw-bold small mb-1">Total Orders</div>
              <div class="fs-3 fw-semibold"><?= htmlspecialchars($totalOrders) ?></div>
              <div class="text-muted small">Sales records</div>
            </div>
            <div class="text-primary fs-1">
              <i class="bi bi-basket3"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm border-0">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-uppercase fw-bold small mb-1">Total Income</div>
              <div class="fs-3 fw-semibold">$<?= number_format($totalIncome, 2) ?></div>
              <div class="text-muted small">Revenue</div>
            </div>
            <div class="text-success fs-1">
              <i class="bi bi-currency-dollar"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-uppercase fw-bold small mb-1">Items Sold</div>
              <div class="fs-3 fw-semibold"><?= htmlspecialchars($totalItemsSold) ?></div>
              <div class="text-muted small">Units</div>
            </div>
            <div class="text-warning fs-1">
              <i class="bi bi-box-seam"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Search + Table -->
    <div class="card shadow-sm">
      <div class="card-body">
        <div class="row mb-3 align-items-center">
          <div class="col-md-6 mb-2 mb-md-0">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-search"></i></span>
              <input type="text" id="order-search" class="form-control" placeholder="Search by customer, product code, sale ID...">
            </div>
          </div>
          <div class="col-md-6 text-md-end">
            <div class="text-muted small">Showing latest sales first</div>
          </div>
        </div>
        <div class="table-responsive" style="max-height:600px; overflow:auto;">
          <table class="table table-hover align-middle mb-0" id="orders-table">
            <thead class="table-light">
              <tr>
                <th>Sale ID</th>
                <th>Customer</th>
                <th>Product Code</th>
                <th>Quantity</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($sales)): ?>
                <?php foreach ($sales as $s): ?>
                  <tr>
                    <td class="fw-bold text-primary"><?= htmlspecialchars($s['SaleID']) ?></td>
                    <td><?= htmlspecialchars($s['CustName']) ?></td>
                    <td><?= htmlspecialchars($s['ProCode']) ?></td>
                    <td><?= htmlspecialchars($s['Qty']) ?></td>
                    <td>$<?= number_format($s['Total'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" class="text-center py-4 text-muted">No sales found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Search filter
    const searchInput = document.getElementById('order-search');
    const tbody = document.querySelector('#orders-table tbody');
    searchInput.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      Array.from(tbody.rows).forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    });

    // Export / Print button
    document.getElementById('export-btn').addEventListener('click', function () {
      window.print();
    });

    // New Sale redirect
    document.getElementById('new-sale-btn').addEventListener('click', function () {
      window.location.href = 'Homepage.php';
    });
  </script>
</body>
</html>
