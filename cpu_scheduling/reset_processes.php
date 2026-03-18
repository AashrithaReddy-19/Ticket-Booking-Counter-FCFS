<?php
// reset_processes.php - Clears all data from the processes table

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow requests from any origin (for development)
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Respond to preflight requests
    exit(0);
}

include 'config.php'; // Include your database configuration

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("DELETE FROM processes");
        if ($stmt->execute()) {
            // Reset auto-increment counter as well for clean PIDs
            $pdo->exec("ALTER TABLE processes AUTO_INCREMENT = 1");
            $response['success'] = true;
            $response['message'] = 'All customer data has been reset successfully!';
        } else {
            $response['message'] = 'Failed to reset customer data.';
        }
    } catch (PDOException $e) {
        $response['message'] = "Database error: " . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>
