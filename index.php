<?php
// index.php
require 'db.php';

// Fetch settings (Budget & Email)
$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
$budget = $settings['monthly_budget'];

// Calculate Totals
$incomeStmt = $pdo->query("SELECT SUM(amount) AS total FROM transactions WHERE type='Income'");
$totalIncome = $incomeStmt->fetch()['total'] ?? 0;

$expenseStmt = $pdo->query("SELECT SUM(amount) AS total FROM transactions WHERE type='Expense'");
$totalExpense = $expenseStmt->fetch()['total'] ?? 0;

$balance = $totalIncome - $totalExpense;

// Fetch Category Data for Pie Chart (Expenses only)
$catStmt = $pdo->query("SELECT category, SUM(amount) AS total FROM transactions WHERE type='Expense' GROUP BY category");
$catData = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Monthly Data for Bar Chart
$monthStmt = $pdo->query("SELECT DATE_FORMAT(date, '%b %Y') as month, SUM(amount) as total FROM transactions WHERE type='Expense' GROUP BY DATE_FORMAT(date, '%Y-%m') ORDER BY date ASC LIMIT 6");
$monthData = $monthStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Expense Tracker</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="add_expense.php">Add Transaction</a></li>
                <li class="nav-item"><a class="nav-link" href="report.php">Reports</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if ($totalExpense > $budget && $budget > 0): ?>
        <div class="alert alert-danger">
            <strong>Warning!</strong> Your total expenses ($<?= number_format($totalExpense, 2) ?>) have exceeded your monthly budget ($<?= number_format($budget, 2) ?>).
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-success mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Income</h5>
                    <h3>$<?= number_format($totalIncome, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-danger mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Total Expenses</h5>
                    <h3>$<?= number_format($totalExpense, 2) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Remaining Balance</h5>
                    <h3>$<?= number_format($balance, 2) ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">Expenses by Category</div>
                <div class="card-body">
                    <canvas id="categoryPieChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">Monthly Expenses</div>
                <div class="card-body">
                    <canvas id="monthlyBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const catData = <?= json_encode($catData) ?>;
    const monthData = <?= json_encode($monthData) ?>;
</script>
<script src="script.js"></script>
</body>
</html>