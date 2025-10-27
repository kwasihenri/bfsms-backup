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
    $class = mysqli_real_escape_string($conn, trim($_POST['class'] ?? ''));
    $section = mysqli_real_escape_string($conn, trim($_POST['section'] ?? ''));
    $term = mysqli_real_escape_string($conn, trim($_POST['term'] ?? ''));
    $feeAmount = floatval($_POST['fee_amount'] ?? 0);
    
    // Validate required fields
    if (empty($class) || empty($section)) {
        $response['message'] = 'Class and Section are required';
        echo json_encode($response);
        exit;
    }
    
    if (empty($term)) {
        $response['message'] = 'Term is required';
        echo json_encode($response);
        exit;
    }
    
    if ($feeAmount <= 0) {
        $response['message'] = 'Fee amount must be greater than 0';
        echo json_encode($response);
        exit;
    }
    
    // Determine which column to update based on term
    $termColumn = match($term) {
        'Term 1' => 'term1_fee',
        'Term 2' => 'term2_fee',
        'Term 3' => 'term3_fee',
        default => null
    };
    
    if (!$termColumn) {
        $response['message'] = 'Invalid term selected';
        echo json_encode($response);
        exit;
    }
    
    // Check if this class-section combination already exists
    $checkQuery = "SELECT s_no, term1_fee, term2_fee, term3_fee FROM classes WHERE school_id = ? AND class = ? AND section = ?";
    $checkStmt = mysqli_prepare($conn, $checkQuery);
    
    if (!$checkStmt) {
        $response['message'] = 'Database error: ' . mysqli_error($conn);
        echo json_encode($response);
        exit;
    }
    
    mysqli_stmt_bind_param($checkStmt, "iss", $schoolId, $class, $section);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);
    
    try {
        if (mysqli_num_rows($checkResult) > 0) {
            // Class exists - UPDATE the specific term fee
            $existing = mysqli_fetch_assoc($checkResult);
            $sno = $existing['s_no'];
            mysqli_stmt_close($checkStmt);
            
            $updateQuery = "UPDATE classes SET {$termColumn} = ? WHERE s_no = ? AND school_id = ?";
            $updateStmt = mysqli_prepare($conn, $updateQuery);
            
            if (!$updateStmt) {
                $response['message'] = 'Database error: ' . mysqli_error($conn);
                echo json_encode($response);
                exit;
            }
            
            mysqli_stmt_bind_param($updateStmt, "dii", $feeAmount, $sno, $schoolId);
            
            if (mysqli_stmt_execute($updateStmt)) {
                $response = [
                    'status' => 'success',
                    'message' => "{$term} fee updated successfully for {$class}-{$section}",
                    'data' => [
                        's_no' => $sno,
                        'class' => $class,
                        'section' => $section,
                        'term' => $term,
                        'fee' => $feeAmount
                    ]
                ];
            } else {
                $response['message'] = 'Failed to update fee: ' . mysqli_error($conn);
            }
            
            mysqli_stmt_close($updateStmt);
        } else {
            // Class doesn't exist - INSERT new record with the specific term fee
            mysqli_stmt_close($checkStmt);
            
            $insertQuery = "INSERT INTO classes (school_id, class, section, term1_fee, term2_fee, term3_fee) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $insertStmt = mysqli_prepare($conn, $insertQuery);
            
            if (!$insertStmt) {
                $response['message'] = 'Database error: ' . mysqli_error($conn);
                echo json_encode($response);
                exit;
            }
            
            // Set only the selected term, others remain NULL
            $term1 = ($term === 'Term 1') ? $feeAmount : null;
            $term2 = ($term === 'Term 2') ? $feeAmount : null;
            $term3 = ($term === 'Term 3') ? $feeAmount : null;
            
            mysqli_stmt_bind_param($insertStmt, "issddd", $schoolId, $class, $section, $term1, $term2, $term3);
            
            if (mysqli_stmt_execute($insertStmt)) {
                $newId = mysqli_insert_id($conn);
                $response = [
                    'status' => 'success',
                    'message' => "{$term} fee set successfully for {$class}-{$section}",
                    'data' => [
                        's_no' => $newId,
                        'class' => $class,
                        'section' => $section,
                        'term' => $term,
                        'fee' => $feeAmount
                    ]
                ];
            } else {
                $response['message'] = 'Failed to add class fee: ' . mysqli_error($conn);
            }
            
            mysqli_stmt_close($insertStmt);
        }
    } catch (Exception $e) {
        $response['message'] = 'Error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
mysqli_close($conn);
?>

