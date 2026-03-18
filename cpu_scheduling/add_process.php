<?php
// add_process.php - Handles adding new processes to the database

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow requests from any origin (for development)
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Respond to preflight requests
    exit(0);
}

include 'config.php'; // Include your database configuration

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        $response['message'] = 'Invalid JSON input.';
        echo json_encode($response);
        exit;
    }

    $pid = $data['pid'] ?? '';
    $arrivalTime = $data['arrival_time'] ?? '';
    $burstTime = $data['burst_time'] ?? '';

    // Basic validation
    if (empty($pid) || !is_numeric($arrivalTime) || !is_numeric($burstTime)) {
        $response['message'] = 'Invalid input. All fields are required and times must be numbers.';
        echo json_encode($response);
        exit;
    }

    try {
        // Check if PID already exists
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM processes WHERE pid = :pid");
        $stmt->bindParam(':pid', $pid);
        $stmt->execute();
        if ($stmt->fetchColumn() > 0) {
            $response['message'] = 'Process ID already exists. Please use a unique ID.';
            echo json_encode($response);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO processes (pid, arrival_time, burst_time) VALUES (:pid, :arrival_time, :burst_time)");
        $stmt->bindParam(':pid', $pid);
        $stmt->bindParam(':arrival_time', $arrivalTime, PDO::PARAM_INT);
        $stmt->bindParam(':burst_time', $burstTime, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Process added successfully!';
        } else {
            $response['message'] = 'Failed to add process.';
        }
    } catch (PDOException $e) {
        $response['message'] = "Database error: " . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method.';
}

echo json_encode($response);
?>