<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../assets/config.php");

// Get JSON data from request
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid request data']);
    exit;
}

try {
    // Start transaction
    mysqli_begin_transaction($conn);

    // 1. Insert Student
    $student_id = generateStudentId($conn);
    
    // Get current date and time for request fields
    $request_date = date('Y-m-d');
    $request_time = date('H:i:s');
    $request = 'approved'; // Set to approved for admin-created students
    
    $sql_student = "INSERT INTO students (id, school_id, fname, lname, father, dob, gender, class, section, phone, email, address, city, zip, state, request_date, request_time, request) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt_student = mysqli_prepare($conn, $sql_student);
    mysqli_stmt_bind_param($stmt_student, "sissssssssssssssss", 
        $student_id,
        $_SESSION['school_id'],
        $data['student']['fname'],
        $data['student']['lname'],
        $data['student']['father'],
        $data['student']['dob'],
        $data['student']['gender'],
        $data['student']['class'],
        $data['student']['section'],
        $data['student']['phone'],
        $data['student']['email'],
        $data['student']['address'],
        $data['student']['city'],
        $data['student']['zip'],
        $data['student']['state'],
        $request_date,
        $request_time,
        $request
    );
    
    if (!mysqli_stmt_execute($stmt_student)) {
        throw new Exception("Error inserting student: " . mysqli_error($conn));
    }

    // 2. Insert Guardian
    $sql_guardian = "INSERT INTO student_guardian (id, school_id, gname, gphone, gaddress, gcity, gzip, relation) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt_guardian = mysqli_prepare($conn, $sql_guardian);
    mysqli_stmt_bind_param($stmt_guardian, "sissssss",
        $student_id,
        $_SESSION['school_id'],
        $data['guardian']['name'],
        $data['guardian']['phone'],
        $data['guardian']['address'],
        $data['guardian']['city'],
        $data['guardian']['zip'],
        $data['guardian']['relation']
    );
    
    if (!mysqli_stmt_execute($stmt_guardian)) {
        throw new Exception("Error inserting guardian: " . mysqli_error($conn));
    }

    // 3. Handle Parent Account
    $parent_id = '';
    $parent_email = '';
    $parent_password = '';

    if ($data['parent']['accountType'] === 'new') {
        // Create new parent account
        $parent_id = 'P' . $student_id;
        $parent_email = $data['student']['email']; // Using student's email
        $parent_password = $student_id; // Using student ID as initial password
        $password_hash = password_hash($parent_password, PASSWORD_BCRYPT);

        // Insert into parents table
        $sql_parent = "INSERT INTO parents (id, school_id, fname, lname, phone, email) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        
        $parent_fname = explode(' ', $data['parent']['name'])[0];
        $parent_lname = substr($data['parent']['name'], strlen($parent_fname) + 1);
        
        $stmt_parent = mysqli_prepare($conn, $sql_parent);
        mysqli_stmt_bind_param($stmt_parent, "sissss",
            $parent_id,
            $_SESSION['school_id'],
            $parent_fname,
            $parent_lname,
            $data['parent']['phone'],
            $parent_email
        );
        
        if (!mysqli_stmt_execute($stmt_parent)) {
            throw new Exception("Error creating parent account: " . mysqli_error($conn));
        }

        // Insert into users table for login
        $sql_user = "INSERT INTO users (id, email, password_hash, role, school_id) 
                     VALUES (?, ?, ?, 'parent', ?)";
        
        $stmt_user = mysqli_prepare($conn, $sql_user);
        mysqli_stmt_bind_param($stmt_user, "sssi",
            $parent_id,
            $parent_email,
            $password_hash,
            $_SESSION['school_id']
        );
        
        if (!mysqli_stmt_execute($stmt_user)) {
            throw new Exception("Error creating parent user account: " . mysqli_error($conn));
        }
    } else {
        // Link to existing parent account
        $parent_email = $data['parent']['email'];
        
        // Get parent ID from email
        $sql_get_parent = "SELECT id FROM parents WHERE email = ? AND school_id = ?";
        $stmt_get_parent = mysqli_prepare($conn, $sql_get_parent);
        mysqli_stmt_bind_param($stmt_get_parent, "si", $parent_email, $_SESSION['school_id']);
        mysqli_stmt_execute($stmt_get_parent);
        $result = mysqli_stmt_get_result($stmt_get_parent);
        
        if ($row = mysqli_fetch_assoc($result)) {
            $parent_id = $row['id'];
        } else {
            throw new Exception("Parent account not found with email: " . $parent_email);
        }
    }

    // 4. Link Parent to Student
    $sql_link = "INSERT INTO parent_student (parent_id, student_id, school_id, relation, primary_contact) 
                 VALUES (?, ?, ?, ?, 1)";
    
    $stmt_link = mysqli_prepare($conn, $sql_link);
    mysqli_stmt_bind_param($stmt_link, "ssis",
        $parent_id,
        $student_id,
        $_SESSION['school_id'],
        $data['parent']['relation']
    );
    
    if (!mysqli_stmt_execute($stmt_link)) {
        throw new Exception("Error linking parent to student: " . mysqli_error($conn));
    }

    // Commit transaction
    mysqli_commit($conn);

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Registration successful',
        'data' => [
            'student' => [
                'id' => $student_id,
                'name' => $data['student']['fname'] . ' ' . $data['student']['lname']
            ],
            'parent' => [
                'id' => $parent_id,
                'email' => $parent_email,
                'initialPassword' => $parent_password
            ]
        ]
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// Helper function to generate student ID
function generateStudentId($conn) {
    $prefix = 'S';
    $timestamp = time();
    $random = mt_rand(1000, 9999);
    $student_id = $prefix . $timestamp . $random;
    
    // Check if ID already exists
    $sql = "SELECT id FROM students WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $student_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    
    // If ID exists, try again
    if (mysqli_stmt_num_rows($stmt) > 0) {
        return generateStudentId($conn);
    }
    
    return $student_id;
}
?>