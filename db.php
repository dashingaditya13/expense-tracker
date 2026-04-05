<?php
// db.php - Database connection using PDO for security against SQL injection
$host = 'localhost';
$dbname = 'expense_tracker';
$user = 'root'; // Default XAMPP username
$pass = '';     // Default XAMPP password is empty

try {
    // Create a new PDO instance
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    // Set PDO error mode to exception for easier debugging
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>