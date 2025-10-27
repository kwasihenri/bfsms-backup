<?php
include('config.php');
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

// Check if session exists
if (!isset($_SESSION['school_id'])) {
    $response['message'] = 'Session expired. Please login again.';
    echo json_encode($response);
    exit;
}

$schoolId = $_SESSION['school_id'];

try {
    // Get fee summary
    $query = "SELECT 
                SUM(paid) as total_collected,
                SUM(balance) as total_pending,
                COUNT(DISTINCT id) as total_students,
                CASE 
                    WHEN SUM(total) > 0 THEN (SUM(paid) / SUM(total)) * 100 
                    ELSE 0 
                END as collection_rate
              FROM fee_record 
              WHERE school_id = ?";
    
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
        echo json_encode($response);
        exit;
    }
    
    mysqli_stmt_bind_param($stmt, "i", $schoolId);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        $summary = mysqli_fetch_assoc($result);
        
        $response = [
            'status' => 'success',
            'data' => [
                'total_collected' => $summary['total_collected'] ?? 0,
                'total_pending' => $summary['total_pending'] ?? 0,
                'total_students' => $summary['total_students'] ?? 0,
                'collection_rate' => $summary['collection_rate'] ?? 0
            ]
        ];
    } else {
        $response['message'] = 'Failed to fetch fee summary: ' . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
mysqli_close($conn);
?>

