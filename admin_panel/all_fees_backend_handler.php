<?php
// Set content type to JSON
header('Content-Type: application/json');
if(session_status()===PHP_SESSION_NONE){
    session_start();
$schoolId = $_SESSION["school_id"];
}
if(!isset($_SESSION["school_id"])){
    echo json_encode(["success" => false, "message" => "School ID not found"]);
    exit;
}
// Start output buffering to catch any unwanted output
ob_start();

// Helper function to create fee records for all students in a class
function createFeeRecordsForClass($class, $section, $term, $fee_amount, $schoolId, $conn) {
    // Get all students in this class and section
    $students_sql = "SELECT id FROM students WHERE class = '$class' AND section = '$section' AND school_id = $schoolId";
    $students_query = mysqli_query($conn, $students_sql);
    
    if ($students_query && mysqli_num_rows($students_query) > 0) {
        while ($student = mysqli_fetch_assoc($students_query)) {
            $student_id = $student['id'];
            
            // Check if fee record already exists
            $check_sql = "SELECT id FROM fee_record WHERE id = '$student_id' AND term = '$term' AND school_id = $schoolId";
            $check_query = mysqli_query($conn, $check_sql);
            
            if (!$check_query || mysqli_num_rows($check_query) == 0) {
                // Create fee record for this student
                $insert_sql = "INSERT INTO fee_record (id, school_id, term, total, paid, balance, timestamp) 
                              VALUES ('$student_id', $schoolId, '$term', $fee_amount, 0, $fee_amount, NOW())";
                mysqli_query($conn, $insert_sql);
            }
        }
    }
}

// Error handling
try {
    include('../assets/config.php');
    $schoolId = $_SESSION["school_id"];
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    if ($action == 'getExistingFees') {

        $sql = "SELECT * FROM classes WHERE school_id = $schoolId ORDER BY class, section";
        $query = mysqli_query($conn, $sql);
        $html = "";
        
        if ($query) {
            if (mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_assoc($query)) {
                    if ($row['term1_fee'] != null) {
                        $html .= "
                    <tr>
                        <td>Term 1</td>
                        <td>{$row['class']}</td>
                        <td>{$row['section']}</td>
                        <td>GHS {$row['term1_fee']}</td>
                        <td>
                            <button class='btn btn-sm btn-danger' onclick='deleteFee({$row['s_no']}, 1)'>
                                <i class='bx bx-trash'></i> Delete
                            </button>
                        </td>
                    </tr>";
                    }
                    if ($row['term2_fee'] != null) {
                        $html .= "
                    <tr>
                        <td>Term 2</td>
                        <td>{$row['class']}</td>
                        <td>{$row['section']}</td>
                        <td>GHS {$row['term2_fee']}</td>
                        <td>
                            <button class='btn btn-sm btn-danger' onclick='deleteFee({$row['s_no']}, 2)'>
                                <i class='bx bx-trash'></i> Delete
                            </button>
                        </td>
                    </tr>";
                    }
                    if ($row['term3_fee'] != null) {
                        $html .= "
                    <tr>
                        <td>Term 3</td>
                        <td>{$row['class']}</td>
                        <td>{$row['section']}</td>
                        <td>GHS {$row['term3_fee']}</td>
                        <td>
                            <button class='btn btn-sm btn-danger' onclick='deleteFee({$row['s_no']}, 3)'>
                                <i class='bx bx-trash'></i> Delete
                            </button>
                        </td>
                    </tr>";
                    }
                }
                if ($html == "") {
                    $html = "<tr><td colspan='5' class='text-center'>No fees set yet</td></tr>";
                }
                ob_clean();
                echo json_encode(["success" => true, "data" => $html]);
                exit;
            } else {
                $html = "<tr><td colspan='5' class='text-center'>No Classes Record Found</td></tr>";
                ob_clean();
                echo json_encode(["success" => true, "data" => $html]);
                exit;
            }
        } else {
            ob_clean();
            echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
            exit;
        }
    } else if ($action == 'setFees') {
        // Receive POST data in variables
        $term = isset($_POST['term']) ? trim($_POST['term']) : '';
        $class = isset($_POST['class']) ? trim($_POST['class']) : '';
        $section = isset($_POST['section']) ? trim($_POST['section']) : '';
        $fee_amount = isset($_POST['fee_amount']) ? trim($_POST['fee_amount']) : '';
        $description = isset($_POST['description']) ? trim($_POST['description']) : '';
        
        // Basic validation
        if (empty($term) || empty($class) || empty($section) || empty($fee_amount)) {
            echo json_encode([
                "success" => false, 
                "message" => "All required fields must be filled"
            ]);
            exit;
        }
        
        // Validate term
        if (!in_array($term, ['1', '2', '3'])) {
            echo json_encode([
                "success" => false, 
                "message" => "Invalid term selected"
            ]);
            exit;
        }
        
        // Validate fee amount
        if (!is_numeric($fee_amount) || $fee_amount <= 0) {
            echo json_encode([
                "success" => false, 
                "message" => "Fee amount must be a positive number"
            ]);
            exit;
        }
        
        // Validate section
        if (!in_array($section, ['A', 'B', 'C'])) {
            echo json_encode([
                "success" => false, 
                "message" => "Invalid section selected"
            ]);
            exit;
        }
        
         
        $checkIfClassExists = "SELECT * FROM classes WHERE class = '$class' AND section = '$section' AND school_id = '$schoolId'";
        $query = mysqli_query($conn, $checkIfClassExists);
        if($query){
            if (mysqli_num_rows($query) > 0) {
                $row = mysqli_fetch_assoc($query);
                if($term=='1'){
                    $updateQuery = "UPDATE classes SET term1_fee = '$fee_amount' WHERE class = '$class' AND section = '$section' AND school_id = '$schoolId'";
                    $query = mysqli_query($conn, $updateQuery);
                    if($row['term1_fee'] == null){
                        // Create fee records for all students in this class
                        createFeeRecordsForClass($class, $section, '1', $fee_amount, $schoolId, $conn);
                        ob_clean();
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 1 Has successfully been set"]);
                        exit;
                    }else{
                        ob_clean();
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 1 Has successfully been updated"]);
                        exit;
                    }
                }else if($term=='2'){
                    if($row['term2_fee'] == null){
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 2 Has successfully been set"]);
                        exit;
                    }else{
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 2 Has successfully been updated"]);
                        exit;
                    }
                }else if($term=='3'){
                    if($row['term3_fee'] == null){
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 3 Has successfully been set"]);
                        exit;
                    }else{
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 3 Has successfully been updated"]);
                        exit;
                    }
                }else{
                    echo json_encode(["success" => false, "message" => "Invalid term selected"]);
                    exit;
    }

}else{
                if($term == '1'){
                    $insertQuery = "INSERT INTO classes (class, section, term1_fee, school_id) VALUES ('$class', '$section', '$fee_amount', '$schoolId')";
                    $query = mysqli_query($conn, $insertQuery);
                    if ($query) {
                        // Create fee records for all students in this class
                        createFeeRecordsForClass($class, $section, '1', $fee_amount, $schoolId, $conn);
                        ob_clean();
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 1 Fees set successfully"]);
                        exit;
                    }
                }
                if($term == '2'){
                    $insertQuery = "INSERT INTO classes (class, section, term2_fee, school_id) VALUES ('$class', '$section', '$fee_amount', '$schoolId')";
                    $query = mysqli_query($conn, $insertQuery);
                    if ($query) {
                        // Create fee records for all students in this class
                        createFeeRecordsForClass($class, $section, '2', $fee_amount, $schoolId, $conn);
                        ob_clean();
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 2 Fees set successfully"]);
                        exit;
                    }
                }
                if($term == '3'){
                    $insertQuery = "INSERT INTO classes (class, section, term3_fee, school_id) VALUES ('$class', '$section', '$fee_amount', '$schoolId')";
                    $query = mysqli_query($conn, $insertQuery);
                    if ($query) {
                        // Create fee records for all students in this class
                        createFeeRecordsForClass($class, $section, '3', $fee_amount, $schoolId, $conn);
                        ob_clean();
                        echo json_encode(["success" => true, "message" => "Class $class $section Term 3 Fees set successfully"]);
                        exit;
                    }
                }
            }
        }else{
            echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($conn)]);
            exit;
        }
    } else if ($action == 'getFeePayments') {
        $term = isset($_GET['term']) ? $_GET['term'] : 'all';
        $class = isset($_GET['class']) ? $_GET['class'] : 'all';
        $section = isset($_GET['section']) ? $_GET['section'] : 'all';
        
        // First, get all students that match the criteria
        $student_sql = "SELECT s.id, s.fname, s.lname, s.class, s.section 
                       FROM students s 
                       WHERE s.school_id = $schoolId";
        
        if ($class != 'all') {
            $student_sql .= " AND s.class = '$class'";
        }
        if ($section != 'all') {
            $student_sql .= " AND s.section = '$section'";
        }
        
        $student_sql .= " ORDER BY s.class, s.section, s.fname";
        
        $student_query = mysqli_query($conn, $student_sql);
        error_log("Student query: " . $student_sql);
        error_log("Student query rows: " . ($student_query ? mysqli_num_rows($student_query) : "Query failed"));
        
        $html = "";
        
        if ($student_query && mysqli_num_rows($student_query) > 0) {
            while ($student = mysqli_fetch_assoc($student_query)) {
                $student_id = $student['id'];
                
                // Get fee records for this student
                $fee_sql = "SELECT term, total, paid, balance, timestamp FROM fee_record 
                           WHERE id = '$student_id' AND school_id = $schoolId";
                
                if ($term != 'all') {
                    $fee_sql .= " AND term = '$term'";
                }
                
                $fee_sql .= " ORDER BY term";
                $fee_query = mysqli_query($conn, $fee_sql);
                
                if ($fee_query && mysqli_num_rows($fee_query) > 0) {
                    // Student has fee records
                    while ($fee_row = mysqli_fetch_assoc($fee_query)) {
                        $total = $fee_row['total'] ?: 0;
                        $paid = $fee_row['paid'] ?: 0;
                        $balance = $fee_row['balance'] ?: 0;
                        $term_display = "Term {$fee_row['term']}";
                        $timestamp = $fee_row['timestamp'] ? date('Y-m-d', strtotime($fee_row['timestamp'])) : "N/A";
                        
                        if ($balance < 0) {
                            $status = '<span class="status-badge overpaid">Over-Paid</span>';
                        } else if ($balance == 0 && $total > 0) {
                            $status = '<span class="status-badge paid">Paid</span>';
                        } else if ($balance > 0) {
                            $status = '<span class="status-badge owing">Owing</span>';
                        } else {
                            $status = '<span class="status-badge unpaid">Unpaid</span>';
                        }
                        
                        $html .= "
                        <tr>
                            <td>{$student['id']}</td>
                            <td>{$student['fname']} {$student['lname']}</td>
                            <td>{$student['class']}</td>
                            <td>{$student['section']}</td>
                            <td>{$term_display}</td>
                            <td>GHS {$total}</td>
                            <td>GHS {$paid}</td>
                            <td>GHS {$balance}</td>
                            <td>{$status}</td>
                            <td>{$timestamp}</td>
                            <td>
                                <button class='btn btn-sm btn-primary' onclick='viewStudentDetails(\"{$student['id']}\")'>
                                    <i class='bx bx-show'></i> View
                                </button>
                            </td>
                        </tr>";
                    }
                } else {
                    // Student has no fee records
                    $html .= "
                    <tr>
                        <td>{$student['id']}</td>
                        <td>{$student['fname']} {$student['lname']}</td>
                        <td>{$student['class']}</td>
                        <td>{$student['section']}</td>
                        <td>No Fee Record</td>
                        <td>GHS 0</td>
                        <td>GHS 0</td>
                        <td>GHS 0</td>
                        <td><span class='status-badge no-record'>No Fee Record</span></td>
                        <td>N/A</td>
                        <td>
                            <button class='btn btn-sm btn-primary' onclick='viewStudentDetails(\"{$student['id']}\")'>
                                <i class='bx bx-show'></i> View
                            </button>
                        </td>
                    </tr>";
                }
            }
        } else {
            $html = "<tr><td colspan='11' class='text-center'>No students found</td></tr>";
        }
        
        echo json_encode(["success" => true, "data" => $html]);
        exit;
        
    } else if ($action == 'searchStudents') {
        $class = isset($_GET['class']) ? $_GET['class'] : 'all';
        $section = isset($_GET['section']) ? $_GET['section'] : 'all';
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        $sql = "SELECT id, fname, lname, class, section FROM students WHERE school_id = $schoolId";
        
        if ($class != 'all') {
            $sql .= " AND class = '$class'";
        }
        if ($section != 'all') {
            $sql .= " AND section = '$section'";
        }
        if (!empty($search)) {
            $sql .= " AND (fname LIKE '%$search%' OR lname LIKE '%$search%' OR id LIKE '%$search%')";
        }
        
        $sql .= " ORDER BY class, section, fname LIMIT 20";
        
        $query = mysqli_query($conn, $sql);
        $html = "";
        
        if ($query && mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                $html .= "
                <div class='studentItem' onclick='selectStudent(\"{$row['id']}\", \"{$row['fname']} {$row['lname']}\", \"{$row['class']}\", \"{$row['section']}\")'>
                    <div class='student-info'>
                        <h4>{$row['fname']} {$row['lname']}</h4>
                        <p>ID: {$row['id']} | Class: {$row['class']} {$row['section']}</p>
                    </div>
                    <i class='bx bx-chevron-right'></i>
                </div>";
            }
        } else {
            $html = "<div class='empty-state'><i class='bx bx-user-x'></i><h3>No Students Found</h3><p>Try adjusting your search criteria</p></div>";
        }
        
        echo json_encode(["success" => true, "data" => $html]);
        exit;
        
    } else if ($action == 'getStudentFeeSummary') {
        $student_id = isset($_GET['student_id']) ? $_GET['student_id'] : '';
        
        if (empty($student_id)) {
            ob_clean();
            echo json_encode(["success" => false, "message" => "Student ID required"]);
            exit;
        }
        
        $sql = "SELECT SUM(total) as total_fees, SUM(paid) as total_paid, SUM(balance) as total_balance 
                FROM fee_record WHERE id = '$student_id' AND school_id = $schoolId";
        
        $query = mysqli_query($conn, $sql);
        
        if ($query && $row = mysqli_fetch_assoc($query)) {
            // If no fee records exist, return 0 values
            $total_fees = $row['total_fees'] ?: 0;
            $total_paid = $row['total_paid'] ?: 0;
            $balance = $row['total_balance'] ?: 0;
            
            ob_clean();
            echo json_encode([
                "success" => true,
                "total_fees" => $total_fees,
                "total_paid" => $total_paid,
                "balance" => $balance
            ]);
        } else {
            ob_clean();
            echo json_encode([
                "success" => true,
                "total_fees" => 0,
                "total_paid" => 0,
                "balance" => 0
            ]);
        }
        exit;
        
    } else if ($action == 'recordPayment') {
        $student_id = isset($_POST['student_id']) ? trim($_POST['student_id']) : '';
        $term = isset($_POST['term']) ? trim($_POST['term']) : '';
        $amount = isset($_POST['amount']) ? trim($_POST['amount']) : '';
        $date = isset($_POST['date']) ? trim($_POST['date']) : '';
        $method = isset($_POST['method']) ? trim($_POST['method']) : 'cash';
        $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
        
        // Validation
        if (empty($student_id) || empty($term) || empty($amount) || empty($date)) {
            echo json_encode(["success" => false, "message" => "All required fields must be filled"]);
            exit;
        }
        
        if (!is_numeric($amount) || $amount <= 0) {
            echo json_encode(["success" => false, "message" => "Amount must be a positive number"]);
            exit;
        }
        
        // Get existing fee record
        $sql = "SELECT * FROM fee_record WHERE id = '$student_id' AND term = '$term' AND school_id = $schoolId";
        $query = mysqli_query($conn, $sql);
        
        if ($query && mysqli_num_rows($query) > 0) {
            // Update existing record
            $row = mysqli_fetch_assoc($query);
            $new_paid = $row['paid'] + $amount;
            $new_balance = $row['total'] - $new_paid;
            
            $update_sql = "UPDATE fee_record SET paid = $new_paid, balance = $new_balance WHERE id = '$student_id' AND term = '$term' AND school_id = $schoolId";
            
            if (mysqli_query($conn, $update_sql)) {
                echo json_encode(["success" => true, "message" => "Payment recorded successfully"]);
            } else {
                echo json_encode(["success" => false, "message" => "Failed to record payment"]);
            }
        } else {
            // Create new fee record for this student
            // First, get student's class and section
            $student_sql = "SELECT class, section FROM students WHERE id = '$student_id' AND school_id = $schoolId";
            $student_query = mysqli_query($conn, $student_sql);
            
            if ($student_query && mysqli_num_rows($student_query) > 0) {
                $student_row = mysqli_fetch_assoc($student_query);
                $student_class = $student_row['class'];
                $student_section = $student_row['section'];
                
                // Get fee amount from classes table
                $fee_column = 'term' . $term . '_fee';
                $fee_sql = "SELECT $fee_column FROM classes WHERE class = '$student_class' AND section = '$student_section' AND school_id = $schoolId";
                $fee_query = mysqli_query($conn, $fee_sql);
                
                if ($fee_query && mysqli_num_rows($fee_query) > 0) {
                    $fee_row = mysqli_fetch_assoc($fee_query);
                    $fee_amount = $fee_row[$fee_column];
                    
                    if ($fee_amount && $fee_amount > 0) {
                        // Create new fee record
                        $insert_sql = "INSERT INTO fee_record (id, school_id, term, total, paid, balance, timestamp) 
                                      VALUES ('$student_id', $schoolId, '$term', $fee_amount, $amount, " . ($fee_amount - $amount) . ", NOW())";
                        
                        if (mysqli_query($conn, $insert_sql)) {
                            ob_clean();
                            echo json_encode(["success" => true, "message" => "Payment recorded successfully"]);
                        } else {
                            ob_clean();
                            echo json_encode(["success" => false, "message" => "Failed to create fee record: " . mysqli_error($conn)]);
                        }
                    } else {
                        ob_clean();
                        echo json_encode(["success" => false, "message" => "No fee amount set for Class $student_class $student_section Term $term"]);
                    }
                } else {
                    ob_clean();
                    echo json_encode(["success" => false, "message" => "Fee structure not found for Class $student_class $student_section"]);
                }
            } else {
                ob_clean();
                echo json_encode(["success" => false, "message" => "Student not found"]);
            }
        }
        exit;
        
    } else if ($action == 'getInsights') {
        // Get comprehensive insights data
        $insights = [];
        
        // 1. Basic Statistics
        $basic_sql = "SELECT 
                        COUNT(DISTINCT s.id) as total_students,
                        COALESCE(SUM(fr.total), 0) as total_revenue,
                        COALESCE(SUM(fr.paid), 0) as total_collected,
                        COALESCE(SUM(fr.balance), 0) as total_outstanding
                      FROM students s 
                      LEFT JOIN fee_record fr ON s.id COLLATE utf8mb4_unicode_ci = fr.id AND fr.school_id = $schoolId
                      WHERE s.school_id = $schoolId";
        
        $basic_query = mysqli_query($conn, $basic_sql);
        if ($basic_query && $basic_row = mysqli_fetch_assoc($basic_query)) {
            // Convert string values to numbers
            $insights['basic'] = [
                'total_students' => (int)$basic_row['total_students'],
                'total_revenue' => (float)$basic_row['total_revenue'],
                'total_collected' => (float)$basic_row['total_collected'],
                'total_outstanding' => (float)$basic_row['total_outstanding']
            ];
            // Add raw data for debugging
            $insights['debug']['basic_raw'] = $basic_row;
        } else {
            $insights['basic'] = [
                'total_students' => 0,
                'total_revenue' => 0,
                'total_collected' => 0,
                'total_outstanding' => 0
            ];
            $insights['debug']['basic_error'] = mysqli_error($conn);
        }
        
        // 2. Payment Status Counts
        $status_sql = "SELECT 
                        COUNT(CASE WHEN fr.balance <= 0 AND fr.total > 0 THEN 1 END) as fully_paid,
                        COUNT(CASE WHEN fr.paid > 0 AND fr.balance > 0 THEN 1 END) as partially_paid,
                        COUNT(CASE WHEN fr.paid = 0 AND fr.total > 0 THEN 1 END) as unpaid,
                        COUNT(CASE WHEN fr.balance < 0 THEN 1 END) as overpaid
                       FROM fee_record fr 
                       WHERE fr.school_id = $schoolId";
        
        $status_query = mysqli_query($conn, $status_sql);
        if ($status_query && $status_row = mysqli_fetch_assoc($status_query)) {
            $insights['status'] = $status_row;
        } else {
            $insights['status'] = [
                'fully_paid' => 0,
                'partially_paid' => 0,
                'unpaid' => 0,
                'overpaid' => 0
            ];
        }
        
        // 3. Monthly Revenue (Last 12 months)
        $monthly_sql = "SELECT 
                        DATE_FORMAT(timestamp, '%Y-%m') as month,
                        SUM(paid) as revenue
                       FROM fee_record 
                       WHERE school_id = $schoolId 
                       AND timestamp >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                       GROUP BY DATE_FORMAT(timestamp, '%Y-%m')
                       ORDER BY month";
        
        $monthly_query = mysqli_query($conn, $monthly_sql);
        $monthly_data = ['labels' => [], 'values' => []];
        if ($monthly_query) {
            while ($month_row = mysqli_fetch_assoc($monthly_query)) {
                $monthly_data['labels'][] = $month_row['month'];
                $monthly_data['values'][] = (float)$month_row['revenue'];
            }
        }
        $insights['monthly'] = $monthly_data;
        
        // 4. Class-wise Performance
        $class_sql = "SELECT 
                        s.class,
                        s.section,
                        COUNT(DISTINCT s.id) as total_students,
                        COALESCE(SUM(fr.total), 0) as total_fees,
                        COALESCE(SUM(fr.paid), 0) as total_paid,
                        COALESCE(SUM(fr.balance), 0) as total_balance
                      FROM students s 
                      LEFT JOIN fee_record fr ON s.id COLLATE utf8mb4_unicode_ci = fr.id AND fr.school_id = $schoolId
                      WHERE s.school_id = $schoolId
                      GROUP BY s.class, s.section
                      ORDER BY s.class, s.section";
        
        $class_query = mysqli_query($conn, $class_sql);
        $class_data = [];
        if ($class_query) {
            while ($class_row = mysqli_fetch_assoc($class_query)) {
                $collection_rate = $class_row['total_fees'] > 0 ? 
                    round(($class_row['total_paid'] / $class_row['total_fees']) * 100, 1) : 0;
                $class_row['collection_rate'] = $collection_rate;
                $class_data[] = $class_row;
            }
        }
        $insights['class_performance'] = $class_data;
        
        // 5. Recent Payments (Last 10)
        $recent_sql = "SELECT 
                        fr.id,
                        CONCAT(s.fname, ' ', s.lname) as student_name,
                        s.class,
                        s.section,
                        fr.term,
                        fr.paid,
                        fr.timestamp
                      FROM fee_record fr
                      JOIN students s ON fr.id = s.id
                      WHERE fr.school_id = $schoolId
                      AND fr.paid > 0
                      ORDER BY fr.timestamp DESC
                      LIMIT 10";
        
        $recent_query = mysqli_query($conn, $recent_sql);
        $recent_data = [];
        if ($recent_query) {
            while ($recent_row = mysqli_fetch_assoc($recent_query)) {
                $recent_data[] = $recent_row;
            }
        }
        $insights['recent_payments'] = $recent_data;
        
        
        ob_clean();
        echo json_encode(["success" => true, "data" => $insights]);
        exit;
        
    } else if ($action == 'generateReport') {
        $term = isset($_GET['term']) ? $_GET['term'] : '';
        $class = isset($_GET['class']) ? $_GET['class'] : '';
        
        $sql = "SELECT s.class, s.section, 
                       COUNT(DISTINCT s.id) as total_students,
                       COUNT(CASE WHEN fr.balance = 0 THEN 1 END) as fully_paid,
                       COUNT(CASE WHEN fr.paid > 0 AND fr.balance > 0 THEN 1 END) as partially_paid,
                       COUNT(CASE WHEN fr.paid = 0 THEN 1 END) as unpaid
                FROM students s 
                LEFT JOIN fee_record fr ON s.id = fr.id 
                WHERE s.school_id = $schoolId";
        
        if ($term) {
            $sql .= " AND fr.term = '$term'";
        }
        if ($class) {
            $sql .= " AND s.class = '$class'";
        }
        
        $sql .= " GROUP BY s.class, s.section ORDER BY s.class, s.section";
        
        $query = mysqli_query($conn, $sql);
        $html = "";
        
        if ($query && mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                $collection_rate = $row['total_students'] > 0 ? 
                    round((($row['fully_paid'] + $row['partially_paid']) / $row['total_students']) * 100, 1) : 0;
                
                $html .= "
                <tr>
                    <td>{$row['class']}</td>
                    <td>{$row['section']}</td>
                    <td>{$row['total_students']}</td>
                    <td>{$row['fully_paid']}</td>
                    <td>{$row['partially_paid']}</td>
                    <td>{$row['unpaid']}</td>
                    <td>{$collection_rate}%</td>
                </tr>";
            }
        } else {
            $html = "<tr><td colspan='7' class='text-center'>No data found</td></tr>";
        }
        
        echo json_encode(["success" => true, "data" => $html]);
        exit;
        
    } else {
        ob_clean();
        echo json_encode(["success" => false, "message" => "Invalid action"]);
        exit;
    }
} else {
    // Clear any output buffer
    ob_clean();
    echo json_encode(["success" => false, "message" => "Invalid request"]);
}

} catch (Exception $e) {
    // Clear any output buffer
    ob_clean();
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}

// Clean any output buffer and ensure only JSON is sent
ob_end_clean();
