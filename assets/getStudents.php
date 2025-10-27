<?php
session_start();
require_once '../includes/db_connection.php';

header('Content-Type: application/json');

// Check if user is logged in and has admin privileges
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([]);
    exit;
}

try {
    $school_id = $_SESSION['school_id'] ?? 1;
    
    $query = "SELECT id, fname, lname, class, section FROM students WHERE school_id = ? ORDER BY class, section, fname, lname";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $school_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    
    echo json_encode($students);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>
