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
$searchTerm = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

try {
    if (!empty($searchTerm)) {
        // Search by student ID or name (using COLLATE to fix collation mismatch)
        $query = "SELECT f.*, CONCAT(s.fname, ' ', s.lname) as student_name 
                  FROM fee_record f 
                  LEFT JOIN students s ON f.id COLLATE utf8mb4_general_ci = s.id 
                      AND f.school_id = s.school_id
                  WHERE f.school_id = ? 
                  AND (f.id LIKE ? OR s.fname LIKE ? OR s.lname LIKE ?)
                  ORDER BY f.timestamp DESC 
                  LIMIT 100";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
            echo json_encode($response);
            exit;
        }
        
        $searchPattern = "%$searchTerm%";
        mysqli_stmt_bind_param($stmt, "isss", $schoolId, $searchPattern, $searchPattern, $searchPattern);
    } else {
        // Get all records (using COLLATE to fix collation mismatch)
        $query = "SELECT f.*, CONCAT(s.fname, ' ', s.lname) as student_name 
                  FROM fee_record f 
                  LEFT JOIN students s ON f.id COLLATE utf8mb4_general_ci = s.id 
                      AND f.school_id = s.school_id
                  WHERE f.school_id = ? 
                  ORDER BY f.timestamp DESC 
                  LIMIT 100";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
            echo json_encode($response);
            exit;
        }
        
        mysqli_stmt_bind_param($stmt, "i", $schoolId);
    }
    
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        $records = [];
        
        while ($row = mysqli_fetch_assoc($result)) {
            $records[] = $row;
        }
        
        $response = [
            'status' => 'success',
            'data' => $records
        ];
    } else {
        $response['message'] = 'Failed to fetch fee records: ' . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
mysqli_close($conn);
?>

