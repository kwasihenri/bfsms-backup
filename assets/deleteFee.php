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
    $input = json_decode(file_get_contents('php://input'), true);
    $fee_id = $input['fee_id'] ?? '';
    $school_id = $_SESSION['school_id'] ?? 1;

    if (empty($fee_id) || !is_numeric($fee_id)) {
        echo json_encode(['success' => false, 'message' => 'Invalid fee ID']);
        exit;
    }

    // Check if fee exists and belongs to this school
    $checkQuery = "SELECT s_no FROM classes WHERE s_no = ? AND school_id = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("ii", $fee_id, $school_id);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Fee not found']);
        exit;
    }

    // Delete the fee
    $deleteQuery = "DELETE FROM classes WHERE s_no = ? AND school_id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("ii", $fee_id, $school_id);
    
    if ($deleteStmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Fee deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting fee']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
