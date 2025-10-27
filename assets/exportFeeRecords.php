<?php
session_start();
require_once '../includes/db_connection.php';

// Check if user is logged in and has admin privileges
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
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
                    WHEN fr.balance <= 0 THEN 'Fully Paid'
                    WHEN fr.paid > 0 THEN 'Partially Paid'
                    ELSE 'Unpaid'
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
    
    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="fee_records_' . date('Y-m-d') . '.csv"');
    
    // Create CSV output
    $output = fopen('php://output', 'w');
    
    // Write CSV headers
    fputcsv($output, [
        'Student ID',
        'Student Name',
        'Class',
        'Section',
        'Term',
        'Total Fee',
        'Paid Amount',
        'Balance',
        'Status',
        'Payment Date'
    ]);
    
    // Write data rows
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['student_id'],
            $row['student_name'],
            $row['class'],
            $row['section'],
            'Term ' . $row['term'],
            '₹' . $row['total_fee'],
            '₹' . $row['paid_amount'],
            '₹' . $row['balance'],
            $row['status'],
            $row['payment_date'] ?: '-'
        ]);
    }
    
    fclose($output);
    
} catch (Exception $e) {
    // If error, redirect back to fees page
    header('Location: ../admin_panel/fees.php?error=1');
    exit;
}
?>
