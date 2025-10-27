<?php
session_start();
require_once '../includes/db_connection.php';

header('Content-Type: application/json');

// Check if user is logged in and has admin privileges
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

try {
    $student_id = $_POST['student_id'];
    $term = $_POST['term'];
    $payment_amount = $_POST['payment_amount'];
    $payment_date = $_POST['payment_date'];
    $payment_method = $_POST['payment_method'] ?? 'cash';
    $payment_notes = $_POST['payment_notes'] ?? '';
    $school_id = $_SESSION['school_id'] ?? 1;

    // Validate input
    if (empty($student_id) || empty($term) || empty($payment_amount) || empty($payment_date)) {
        echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
        exit;
    }

    if (!is_numeric($payment_amount) || $payment_amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Payment amount must be a positive number']);
        exit;
    }

    // Get student details
    $studentQuery = "SELECT class, section FROM students WHERE id = ? AND school_id = ?";
    $studentStmt = $conn->prepare($studentQuery);
    $studentStmt->bind_param("si", $student_id, $school_id);
    $studentStmt->execute();
    $studentResult = $studentStmt->get_result();
    
    if ($studentResult->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit;
    }
    
    $student = $studentResult->fetch_assoc();
    $class = $student['class'];
    $section = $student['section'];

    // Get class fee for this term
    $feeQuery = "SELECT fees FROM classes WHERE school_id = ? AND class = ? AND section = ?";
    $feeStmt = $conn->prepare($feeQuery);
    $feeStmt->bind_param("iss", $school_id, $class, $section);
    $feeStmt->execute();
    $feeResult = $feeStmt->get_result();
    
    if ($feeResult->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'No fee set for this class and section']);
        exit;
    }
    
    $classFee = $feeResult->fetch_assoc()['fees'];
    $total_fee = $classFee;

    // Check existing payments for this student and term
    $existingQuery = "SELECT COALESCE(SUM(paid), 0) as total_paid FROM fee_record WHERE id = ? AND school_id = ? AND month = ?";
    $existingStmt = $conn->prepare($existingQuery);
    $existingStmt->bind_param("sis", $student_id, $school_id, $term);
    $existingStmt->execute();
    $existingResult = $existingStmt->get_result();
    $existingPaid = $existingResult->fetch_assoc()['total_paid'];

    $new_total_paid = $existingPaid + $payment_amount;
    $balance = $total_fee - $new_total_paid;

    // Insert payment record
    $insertQuery = "INSERT INTO fee_record (id, school_id, month, other_collection, total, paid, balance, timestamp) VALUES (?, ?, ?, 0, ?, ?, ?, NOW())";
    $insertStmt = $conn->prepare($insertQuery);
    $insertStmt->bind_param("siiii", $student_id, $school_id, $term, $total_fee, $payment_amount, $balance);
    
    if ($insertStmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Payment recorded successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error recording payment']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
