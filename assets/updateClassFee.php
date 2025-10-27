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
    $sno = intval($_POST['s_no'] ?? 0);
    $term1Fee = floatval($_POST['term1_fee'] ?? 0);
    $term2Fee = floatval($_POST['term2_fee'] ?? 0);
    $term3Fee = floatval($_POST['term3_fee'] ?? 0);
    
    if ($sno <= 0) {
        $response['message'] = 'Invalid class ID';
        echo json_encode($response);
        exit;
    }
    
    try {
        $query = "UPDATE classes SET term1_fee = ?, term2_fee = ?, term3_fee = ? WHERE s_no = ? AND school_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            $response['message'] = 'Database error: ' . mysqli_error($conn);
            echo json_encode($response);
            exit;
        }
        
        mysqli_stmt_bind_param($stmt, "dddii", $term1Fee, $term2Fee, $term3Fee, $sno, $schoolId);
        
        if (mysqli_stmt_execute($stmt)) {
            $response = [
                'status' => 'success',
                'message' => 'Class fee updated successfully'
            ];
        } else {
            $response['message'] = 'Failed to update class fee: ' . mysqli_error($conn);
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

