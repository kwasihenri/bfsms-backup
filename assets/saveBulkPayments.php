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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolId = $_SESSION['school_id'];
    
    // Get JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!isset($data['payments']) || !is_array($data['payments']) || empty($data['payments'])) {
        $response['message'] = 'No payment data received';
        echo json_encode($response);
        exit;
    }
    
    $payments = $data['payments'];
    $savedCount = 0;
    $errors = [];
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Get term from request
        $term = mysqli_real_escape_string($conn, $data['term'] ?? '');
        
        if (empty($term)) {
            throw new Exception('Term is required for payment recording');
        }
        
        foreach ($payments as $payment) {
            // Validate required fields
            if (empty($payment['student_id'])) {
                $errors[] = "Missing student ID";
                continue;
            }
            
            $studentId = mysqli_real_escape_string($conn, $payment['student_id']);
            $classFee = floatval($payment['total'] ?? 0);
            $paidNow = floatval($payment['paid'] ?? 0);
            $otherCollection = floatval($payment['other_collection'] ?? 0);
            
            // Validate student exists
            $checkStudent = "SELECT id FROM students WHERE id = ? AND school_id = ?";
            $checkStmt = mysqli_prepare($conn, $checkStudent);
            
            if (!$checkStmt) {
                $errors[] = "Database error for student {$studentId}";
                continue;
            }
            
            mysqli_stmt_bind_param($checkStmt, "si", $studentId, $schoolId);
            mysqli_stmt_execute($checkStmt);
            $checkResult = mysqli_stmt_get_result($checkStmt);
            
            if (mysqli_num_rows($checkResult) === 0) {
                $errors[] = "Student {$studentId} not found";
                mysqli_stmt_close($checkStmt);
                continue;
            }
            mysqli_stmt_close($checkStmt);
            
            // Get existing record for this student and term
            $getExisting = "SELECT total, paid, other_collection FROM fee_record 
                           WHERE id = ? AND school_id = ? AND term = ? LIMIT 1";
            $getStmt = mysqli_prepare($conn, $getExisting);
            
            if (!$getStmt) {
                $errors[] = "Database error for student {$studentId}: " . mysqli_error($conn);
                continue;
            }
            
            mysqli_stmt_bind_param($getStmt, "sis", $studentId, $schoolId, $term);
            mysqli_stmt_execute($getStmt);
            $existingResult = mysqli_stmt_get_result($getStmt);
            
            // Calculate new totals
            if ($existingResult && mysqli_num_rows($existingResult) > 0) {
                // Update existing record
                $existing = mysqli_fetch_assoc($existingResult);
                // Total stays as the configured class fee (don't accumulate)
                $newTotal = $classFee;
                // Paid amount accumulates
                $newPaid = floatval($existing['paid']) + $paidNow;
                // Other charges accumulate
                $newOther = floatval($existing['other_collection']) + $otherCollection;
                // Balance is total (class fee) minus total paid
                $newBalance = $newTotal - $newPaid;
                
                mysqli_stmt_close($getStmt);
                
                // Update query
                $updateQuery = "UPDATE fee_record 
                               SET total = ?, paid = ?, other_collection = ?, balance = ?, 
                                   timestamp = CURRENT_TIMESTAMP
                               WHERE id = ? AND school_id = ? AND term = ?";
                $updateStmt = mysqli_prepare($conn, $updateQuery);
                
                if (!$updateStmt) {
                    $errors[] = "Failed to prepare update for student {$studentId}: " . mysqli_error($conn);
                    continue;
                }
                
                mysqli_stmt_bind_param($updateStmt, "ddddsiss", 
                    $newTotal, $newPaid, $newOther, $newBalance, $studentId, $schoolId, $term);
                
                if (mysqli_stmt_execute($updateStmt)) {
                    $savedCount++;
                } else {
                    $errors[] = "Failed to update payment for student {$studentId}: " . mysqli_error($conn);
                }
                mysqli_stmt_close($updateStmt);
                
            } else {
                // Insert new record
                mysqli_stmt_close($getStmt);
                
                $newBalance = $classFee - $paidNow;
                
                $insertQuery = "INSERT INTO fee_record (id, school_id, term, other_collection, total, paid, balance) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)";
                $insertStmt = mysqli_prepare($conn, $insertQuery);
                
                if (!$insertStmt) {
                    $errors[] = "Failed to prepare insert for student {$studentId}: " . mysqli_error($conn);
                    continue;
                }
                
                mysqli_stmt_bind_param($insertStmt, "sisdddd", 
                    $studentId, $schoolId, $term, $otherCollection, $classFee, $paidNow, $newBalance);
                
                if (mysqli_stmt_execute($insertStmt)) {
                    $savedCount++;
                } else {
                    $errors[] = "Failed to insert payment for student {$studentId}: " . mysqli_error($conn);
                }
                mysqli_stmt_close($insertStmt);
            }
        }
        
        // Commit transaction if at least one payment was saved
        if ($savedCount > 0) {
            mysqli_commit($conn);
            
            $message = "Successfully saved {$savedCount} payment(s)";
            if (!empty($errors)) {
                $message .= ". " . count($errors) . " error(s) occurred.";
            }
            
            $response = [
                'status' => 'success',
                'message' => $message,
                'saved_count' => $savedCount,
                'errors' => $errors
            ];
        } else {
            mysqli_rollback($conn);
            $response['message'] = 'No payments were saved. Errors: ' . implode('; ', $errors);
        }
        
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $response['message'] = 'Error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
mysqli_close($conn);
?>

