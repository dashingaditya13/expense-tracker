<?php
// add_expense.php
require 'db.php';

$msg = '';

// Check if we are editing an existing transaction
$id = $_GET['edit'] ?? null;
$transaction = ['type' => 'Expense', 'date' => date('Y-m-d'), 'description' => '', 'category' => 'Food', 'amount' => ''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ?");
    $stmt->execute([$id]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type = $_POST['type'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    
    if (isset($_POST['id']) && $_POST['id'] != '') {
        // Update existing
        $stmt = $pdo->prepare("UPDATE transactions SET type=?, date=?, description=?, category=?, amount=? WHERE id=?");
        $stmt->execute([$type, $date, $description, $category, $amount, $_POST['id']]);
        header("Location: report.php");
        exit;
    } else {
        // Insert new
        $stmt = $pdo->prepare("INSERT INTO transactions (type, date, description, category, amount) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$type, $date, $description, $category, $amount]);
        
        // --- EMAIL NOTIFICATION LOGIC ---
        // Note: For mail() to work on localhost, you need to configure sendmail in XAMPP.
        if ($type === 'Expense') {
            $settings = $pdo->query("SELECT * FROM settings WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
            $email = $settings['email'];
            $budget = $settings['monthly_budget'];
            
            // Send new expense notification
            @mail($email, "New Expense Added", "An expense of $amount was added for $category.");
            
            // Check if budget exceeded
            $expStmt = $pdo->query("SELECT SUM(amount) AS total FROM transactions WHERE type='Expense'");
            $totalExp = $expStmt->fetch()['total'];
            
            if ($totalExp > $budget && $budget > 0) {
                @mail($email, "Budget Alert", "Warning! Total expenses ($totalExp) exceeded budget ($budget).");
            }
        }
        $msg = "Transaction added successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="index.php">Expense Tracker</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="add_expense.php">Add Transaction</a></li>
                <li class="nav-item"><a class="nav-link" href="report.php">Reports</a></li>
                <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-white"><h5><?= $id ? 'Edit' : 'Add' ?> Transaction</h5></div>
        <div class="card-body">
            <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $id ?? '' ?>">
                
                <div class="mb-3">
                    <label>Type</label>
                    <select name="type" class="form-select">
                        <option value="Expense" <?= $transaction['type'] == 'Expense' ? 'selected' : '' ?>>Expense</option>
                        <option value="Income" <?= $transaction['type'] == 'Income' ? 'selected' : '' ?>>Income</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required value="<?= $transaction['date'] ?>">
                </div>
                
                <div class="mb-3">
                    <label>Description</label>
                    <input type="text" name="description" class="form-control" required value="<?= htmlspecialchars($transaction['description']) ?>">
                </div>
                
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category" class="form-select">
                        <?php 
                        $categories = ['Food', 'Travel', 'Shopping', 'Utilities', 'Entertainment', 'Salary', 'Others'];
                        foreach($categories as $cat) {
                            $selected = ($transaction['category'] == $cat) ? 'selected' : '';
                            echo "<option value='$cat' $selected>$cat</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label>Amount</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required value="<?= $transaction['amount'] ?>">
                </div>
                
                <button type="submit" class="btn btn-primary w-100">Save Transaction</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>