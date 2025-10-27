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
    $section = $_GET['section'] ?? '';
    $status = $_GET['status'] ?? '';

    // Build query with filters
    $query = "SELECT 
                fr.id as student_id,
                CONCAT(s.fname, ' ', s.lname) as student_name,
                s.class,
                s.section,
                fr.month as term,
                fr.total as total_fee,
                fr.paid as paid_amount,
                fr.balance,
                CASE 
                    WHEN fr.balance <= 0 THEN 'paid'
                    WHEN fr.paid > 0 THEN 'partial'
                    ELSE 'unpaid'
                END as status,
                DATE(fr.timestamp) as payment_date
              FROM fee_record fr
              LEFT JOIN students s ON fr.id = s.id AND fr.school_id = s.school_id
              WHERE fr.school_id = ?";
    
    $params = [$school_id];
    $paramTypes = "i";

    if (!empty($term)) {
        $query .= " AND fr.month = ?";
        $params[] = $term;
        $paramTypes .= "s";
    }

    if (!empty($class)) {
        $query .= " AND s.class = ?";
        $params[] = $class;
        $paramTypes .= "s";
    }

    if (!empty($section)) {
        $query .= " AND s.section = ?";
        $params[] = $section;
        $paramTypes .= "s";
    }

    if (!empty($status)) {
        if ($status === 'paid') {
            $query .= " AND fr.balance <= 0";
        } elseif ($status === 'partial') {
            $query .= " AND fr.paid > 0 AND fr.balance > 0";
        } elseif ($status === 'unpaid') {
            $query .= " AND fr.paid = 0";
        }
    }

    $query .= " ORDER BY s.class, s.section, s.fname, s.lname";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($paramTypes, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $records = [];
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
    
    echo json_encode($records);
    
} catch (Exception $e) {
    echo json_encode([]);
}
?>