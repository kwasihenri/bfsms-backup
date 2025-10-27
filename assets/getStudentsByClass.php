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
    $class = mysqli_real_escape_string($conn, $_POST['class'] ?? '');
    $section = mysqli_real_escape_string($conn, $_POST['section'] ?? '');
    $term = mysqli_real_escape_string($conn, $_POST['term'] ?? '');
    
    if (empty($class) || empty($section)) {
        $response['message'] = 'Class and Section are required';
        echo json_encode($response);
        exit;
    }
    
    if (empty($term)) {
        $response['message'] = 'Term is required. Please select a term before recording payments.';
        echo json_encode($response);
        exit;
    }
    
    // Determine which term fee column to use
    $termColumn = match($term) {
        'Term 1' => 'term1_fee',
        'Term 2' => 'term2_fee',
        'Term 3' => 'term3_fee',
        default => 'term1_fee'
    };
    
    try {
        // Join with classes table to get term-specific fee (using COLLATE to fix collation mismatch)
        $query = "SELECT s.*, c.{$termColumn} as class_fee, c.term1_fee, c.term2_fee, c.term3_fee
                 FROM students s 
                 LEFT JOIN classes c ON s.class COLLATE utf8mb4_unicode_ci = c.class 
                     AND s.section COLLATE utf8mb4_unicode_ci = c.section 
                     AND s.school_id = c.school_id
                 WHERE s.class = ? AND s.section = ? AND s.school_id = ? 
                 ORDER BY s.fname, s.lname";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
            echo json_encode($response);
            exit;
        }
        
        mysqli_stmt_bind_param($stmt, "ssi", $class, $section, $schoolId);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $students = [];
            
            while ($row = mysqli_fetch_assoc($result)) {
                $students[] = $row;
            }
            
            // Check if class fee is configured (NULL or 0 means not set)
            if (count($students) > 0 && ($students[0]['class_fee'] === null || $students[0]['class_fee'] <= 0)) {
                $response = [
                    'status' => 'error',
                    'message' => "Fee for {$term} is not configured for Class {$class}-{$section}. Please set the fee first in 'Set Class Fees' tab."
                ];
            } else {
                $response = [
                    'status' => 'success',
                    'data' => $students,
                    'term' => $term
                ];
            }
        } else {
            $response['message'] = 'Failed to fetch students: ' . mysqli_error($conn);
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

