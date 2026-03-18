<?php
// config.php - Database connection settings

$host = 'localhost'; // Your database host
$db_name = 'cpu_scheduling'; // The database we created
$username = 'root'; // Your MySQL username (default for XAMPP)
$password = ''; // Your MySQL password (default for XAMPP is empty)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // Set the PDO error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>