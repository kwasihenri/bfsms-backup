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
    $term = $_GET['term'] ?? '';
    $class = $_GET['class'] ?? '';

    // Build query for detailed report
    $query = "SELECT 
                s.class,
                s.section,
                COUNT(DISTINCT s.id) as total_students,
                COUNT(CASE WHEN fr.balance <= 0 THEN 1 END) as fully_paid,
                COUNT(CASE WHEN fr.paid > 0 AND fr.balance > 0 THEN 1 END) as partially_paid,
                COUNT(CASE WHEN fr.paid = 0 THEN 1 END) as unpaid,
                ROUND(
                    (COUNT(CASE WHEN fr.balance <= 0 THEN 1 END) * 100.0 / COUNT(DISTINCT s.id)), 2
                ) as collection_rate
              FROM students s
              LEFT JOIN fee_record fr ON s.id = fr.id AND s.school_id = fr.school_id";
    
    $params = [$school_id];
    $paramTypes = "i";
    $whereConditions = ["s.school_id = ?"];

    if (!empty($term)) {
        $whereConditions[] = "fr.month = ?";
        $params[] = $term;
        $paramTypes .= "s";
    }

    if (!empty($class)) {
        $whereConditions[] = "s.class = ?";
        $params[] = $class;
        $paramTypes .= "s";
    }

    if (!empty($whereConditions)) {
        $query .= " WHERE " . implode(" AND ", $whereConditions);
    }

    $query .= " GROUP BY s.class, s.section ORDER BY s.class, s.section";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($paramTypes, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $reports = [];
    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }
    
    echo json_encode($reports);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>
