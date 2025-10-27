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
    $term = $_POST['term'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $fee_amount = $_POST['fee_amount'];
    $school_id = $_SESSION['school_id'] ?? 1;

    // Validate input
    if (empty($term) || empty($class) || empty($section) || empty($fee_amount)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    if (!is_numeric($fee_amount) || $fee_amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Fee amount must be a positive number']);
        exit;
    }

    // Check if fee already exists for this term, class, and section
    $checkQuery = "SELECT s_no FROM classes WHERE school_id = ? AND class = ? AND section = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("iss", $school_id, $class, $section);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        // Update existing fee
        $updateQuery = "UPDATE classes SET fees = ? WHERE school_id = ? AND class = ? AND section = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param("iiss", $fee_amount, $school_id, $class, $section);
        
        if ($updateStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Fee updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error updating fee']);
        }
    } else {
        // Insert new fee
        $insertQuery = "INSERT INTO classes (school_id, class, section, fees) VALUES (?, ?, ?, ?)";
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param("issi", $school_id, $class, $section, $fee_amount);
        
        if ($insertStmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Fee set successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error setting fee']);
        }
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
