<?php
// settings.php
require 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $budget = $_POST['monthly_budget'];
    $email = $_POST['email'];
    
    $stmt = $pdo->prepare("UPDATE settings SET monthly_budget=?, email=? WHERE id=1");
    $stmt->execute([$budget, $email]);
    $msg = "Settings updated successfully!";
}

$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Expense Tracker</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="add_expense.php">Add Transaction</a></li>
                <li class="nav-item"><a class="nav-link" href="report.php">Reports</a></li>
                <li class="nav-item"><a class="nav-link active" href="settings.php">Settings</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 500px;">
        <div class="card-header bg-white"><h5>App Settings</h5></div>
        <div class="card-body">
            <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Monthly Budget Limit ($)</label>
                    <input type="number" step="0.01" name="monthly_budget" class="form-control" value="<?= $settings['monthly_budget'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Notification Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $settings['email'] ?>" required>
                    <small class="text-muted">Requires XAMPP Sendmail configuration to work locally.</small>
                </div>
                <button type="submit" class="btn btn-primary w-100">Save Settings</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>