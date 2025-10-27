<?php
include('config.php');
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if session exists
    if (!isset($_SESSION['school_id'])) {
        $response['message'] = 'Session expired. Please login again.';
        echo json_encode($response);
        exit;
    }
    
    $schoolId = $_SESSION['school_id'];
    
    // Get form data
    $studentId = mysqli_real_escape_string($conn, $_POST['student_id'] ?? '');
    $month = mysqli_real_escape_string($conn, $_POST['month'] ?? '');
    $total = floatval($_POST['total'] ?? 0);
    $paid = floatval($_POST['paid'] ?? 0);
    $otherCollection = floatval($_POST['other_collection'] ?? 0);
    $balance = $total - $paid;
    
    // Validate required fields
    if (empty($studentId) || empty($month)) {
        $response['message'] = 'Student ID and Month are required';
        echo json_encode($response);
        exit;
    }
    
    // Validate student exists
    $checkStudent = "SELECT id FROM students WHERE id = ? AND school_id = ?";
    $stmt = mysqli_prepare($conn, $checkStudent);
    
    if (!$stmt) {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
        echo json_encode($response);
        exit;
    }
    
    mysqli_stmt_bind_param($stmt, "si", $studentId, $schoolId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) === 0) {
        $response['message'] = 'Student not found';
        echo json_encode($response);
        exit;
    }
    mysqli_stmt_close($stmt);
    
    try {
        // Insert fee record
        $query = "INSERT INTO fee_record (id, school_id, month, other_collection, total, paid, balance) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
            echo json_encode($response);
            exit;
        }
        
        mysqli_stmt_bind_param($stmt, "sisiddd", $studentId, $schoolId, $month, $otherCollection, $total, $paid, $balance);
        
        if (mysqli_stmt_execute($stmt)) {
            $response = [
                'status' => 'success',
                'message' => 'Fee record added successfully',
                'data' => [
                    'student_id' => $studentId,
                    'month' => $month,
                    'total' => $total,
                    'paid' => $paid,
                    'balance' => $balance
                ]
            ];
        } else {
            $response['message'] = 'Failed to add fee record: ' . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt);
    } catch (Exception $e) {
        $response['message'] = 'Error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
mysqli_close($conn);
?>

