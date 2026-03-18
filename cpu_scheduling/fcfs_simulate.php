<?php
// fcfs_simulate.php - Fetches processes, applies FCFS, calculates metrics, and returns results

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow requests from any origin (for development)
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    // Respond to preflight requests
    exit(0);
}

include 'config.php'; // Include your database configuration

$response = ['success' => false, 'message' => '', 'data' => []];

try {
    // Fetch all processes from the database, ordered by arrival time (FCFS principle)
    $stmt = $pdo->query("SELECT pid, arrival_time, burst_time FROM processes ORDER BY arrival_time ASC, id ASC");
    $processes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($processes)) {
        $response['message'] = 'No processes found in the database. Please add some.';
        echo json_encode($response);
        exit;
    }

    $current_time = 0;
    $gantt_chart = [];
    $total_waiting_time = 0;
    $total_turnaround_time = 0;
    $processed_count = count($processes);

    $results = [];

    foreach ($processes as &$process) {
        // If current time is less than arrival time, the CPU is idle until the process arrives
        if ($current_time < $process['arrival_time']) {
            if ($current_time > 0 && ($process['arrival_time'] - $current_time) > 0) {
                // Add idle time to Gantt chart if there was a gap and not at start time 0
                $gantt_chart[] = [
                    'pid' => 'Idle',
                    'start_time' => $current_time,
                    'end_time' => $process['arrival_time']
                ];
            }
            $current_time = $process['arrival_time'];
        }

        // Calculate Completion Time
        $process['completion_time'] = $current_time + $process['burst_time'];

        // Calculate Turnaround Time
        $process['turnaround_time'] = $process['completion_time'] - $process['arrival_time'];

        // Calculate Waiting Time
        $process['waiting_time'] = $process['turnaround_time'] - $process['burst_time'];

        // Add to total times for average calculation
        $total_waiting_time += $process['waiting_time'];
        $total_turnaround_time += $process['turnaround_time'];

        // Add to Gantt Chart data
        $gantt_chart[] = [
            'pid' => $process['pid'],
            'start_time' => $current_time,
            'end_time' => $process['completion_time']
        ];

        // Update current time for the next process
        $current_time = $process['completion_time'];

        // Add processed data to results
        $results[] = $process;
    }

    $average_waiting_time = $processed_count > 0 ? $total_waiting_time / $processed_count : 0;
    $average_turnaround_time = $processed_count > 0 ? $total_turnaround_time / $processed_count : 0;

    $response['success'] = true;
    $response['message'] = 'FCFS simulation completed successfully.';
    $response['data'] = [
        'processes' => $results,
        'gantt_chart' => $gantt_chart,
        'averages' => [
            'avg_wt' => round($average_waiting_time, 2),
            'avg_tat' => round($average_turnaround_time, 2)
        ]
    ];

} catch (PDOException $e) {
    $response['message'] = "Database error: " . $e->getMessage();
}

echo json_encode($response);
?>