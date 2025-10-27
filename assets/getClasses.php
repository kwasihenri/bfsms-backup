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
    
    $query = "SELECT DISTINCT class FROM classes WHERE school_id = ? ORDER BY class";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $school_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    
    echo json_encode($classes);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>
