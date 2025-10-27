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
    $class = $_GET['class'] ?? '';
    
    if (empty($class)) {
        echo json_encode([]);
        exit;
    }
    
    $query = "SELECT DISTINCT section FROM classes WHERE school_id = ? AND class = ? ORDER BY section";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $school_id, $class);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $sections = [];
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
    
    echo json_encode($sections);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>
