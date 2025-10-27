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
    $query = "SELECT * FROM classes WHERE school_id = ? ORDER BY class, section";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $schoolId);
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        $classes = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $classes[] = $row;
        }
        
        $response = [
            'status' => 'success',
            'data' => $classes
        ];
    } else {
        $response['message'] = 'Failed to fetch classes: ' . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
mysqli_close($conn);
?>

