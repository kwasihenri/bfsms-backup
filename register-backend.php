<?php
// Prevent any output before headers
ob_start();

session_start();
require_once "assets/config.php";

// Clear any output buffer
ob_clean();

// Set content type to JSON
header('Content-Type: application/json');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Initialize response
$response = ['success' => false, 'message' => ''];

try {
    // Check database connection
    if (!$conn) {
        throw new Exception('Database connection failed: ' . mysqli_connect_error());
    }
    
    // Test database connection
    if (!mysqli_ping($conn)) {
        throw new Exception('Database connection lost');
    }
    
    // Check if schools table exists
    $table_check = "SHOW TABLES LIKE 'schools'";
    $result = mysqli_query($conn, $table_check);
    if (!$result || mysqli_num_rows($result) == 0) {
        throw new Exception('Schools table does not exist in the database');
    }
    
    // Get form data
    $school_name = trim($_POST['school_name'] ?? '');
    $school_email = trim($_POST['school_email'] ?? '');
    $school_address = trim($_POST['school_address'] ?? '');
    $school_phone = trim($_POST['school_phone'] ?? '');
    
    // Admin details
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Owner details
    $owner_fname = trim($_POST['owner_fname'] ?? '');
    $owner_lname = trim($_POST['owner_lname'] ?? '');
    $owner_dob = trim($_POST['owner_dob'] ?? '');
    $owner_gender = trim($_POST['owner_gender'] ?? '');
    $owner_phone = trim($_POST['owner_phone'] ?? '');
    $owner_email = trim($_POST['owner_email'] ?? '');
    $owner_address = trim($_POST['owner_address'] ?? '');
    $school_type = trim($_POST['school_type'] ?? '');
    
    // Validation
    if (empty($school_name)) {
        throw new Exception('School name is required');
    }
    if (empty($school_email) || !filter_var($school_email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Valid school email is required');
    }
    if (empty($fname)) {
        throw new Exception('Admin first name is required');
    }
    if (empty($lname)) {
        throw new Exception('Admin last name is required');
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Valid admin email is required');
    }
    if (empty($owner_fname)) {
        throw new Exception('Owner first name is required');
    }
    if (empty($owner_lname)) {
        throw new Exception('Owner last name is required');
    }
    if (empty($owner_email) || !filter_var($owner_email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Valid owner email is required');
    }
    if (empty($school_type)) {
        throw new Exception('School type is required');
    }
    
    // Check if school email already exists
    $check_school = "SELECT id FROM schools WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_school);
    mysqli_stmt_bind_param($stmt, "s", $school_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        throw new Exception('School with this email already exists');
    }
    mysqli_stmt_close($stmt);
    
    // Check if admin email already exists
    $check_admin = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_admin);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        throw new Exception('Admin with this email already exists');
    }
    mysqli_stmt_close($stmt);
    
    // Check if owner email already exists
    $check_owner = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $check_owner);
    mysqli_stmt_bind_param($stmt, "s", $owner_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_num_rows($result) > 0) {
        throw new Exception('Owner with this email already exists');
    }
    mysqli_stmt_close($stmt);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    // Insert school
    $school_logo = 'default_school_logo.png'; // Default logo
    if (isset($_FILES['school_logo']) && $_FILES['school_logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'schoolUploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = pathinfo($_FILES['school_logo']['name'], PATHINFO_EXTENSION);
        $school_logo = 'S' . time() . '.' . $file_extension;
        $upload_path = $upload_dir . $school_logo;
        
        if (!move_uploaded_file($_FILES['school_logo']['tmp_name'], $upload_path)) {
            throw new Exception('Failed to upload school logo');
        }
    }
    
    $insert_school = "INSERT INTO schools (name, address, phone, email) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_school);
    if (!$stmt) {
        throw new Exception('Failed to prepare school insert statement: ' . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "ssss", $school_name, $school_address, $school_phone, $school_email);
    $execute_result = mysqli_stmt_execute($stmt);
    
    if (!$execute_result) {
        mysqli_stmt_close($stmt);
        throw new Exception('Failed to execute school insert: ' . mysqli_stmt_error($stmt));
    }
    
    $school_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);
    
    if (!$school_id) {
        throw new Exception('Failed to get school ID after insert. MySQL Error: ' . mysqli_error($conn));
    }
    
    // Create admin user
    $admin_id = 'A' . time();
    $admin_password = 'admin123'; // Default password
    $admin_password_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    
    $insert_admin_user = "INSERT INTO users (id, email, password_hash, role, school_id) VALUES (?, ?, ?, 'admin', ?)";
    $stmt = mysqli_prepare($conn, $insert_admin_user);
    mysqli_stmt_bind_param($stmt, "sssi", $admin_id, $email, $admin_password_hash, $school_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Insert admin details
    $insert_admin = "INSERT INTO admins (id, fname, lname, dob, phone, gender, address, school_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_admin);
    mysqli_stmt_bind_param($stmt, "sssssssi", $admin_id, $fname, $lname, $dob, $phone, $gender, $address, $school_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Create owner user
    $owner_id = 'O' . time();
    $owner_password = 'owner123'; // Default password
    $owner_password_hash = password_hash($owner_password, PASSWORD_DEFAULT);
    
    $insert_owner_user = "INSERT INTO users (id, email, password_hash, role, school_id) VALUES (?, ?, ?, 'owner', ?)";
    $stmt = mysqli_prepare($conn, $insert_owner_user);
    mysqli_stmt_bind_param($stmt, "sssi", $owner_id, $owner_email, $owner_password_hash, $school_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Insert owner details (using admins table structure for now)
    $insert_owner = "INSERT INTO admins (id, fname, lname, dob, phone, gender, address, school_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_owner);
    mysqli_stmt_bind_param($stmt, "sssssssi", $owner_id, $owner_fname, $owner_lname, $owner_dob, $owner_phone, $owner_gender, $owner_address, $school_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Commit transaction
    mysqli_commit($conn);
    
    $response['success'] = true;
    $response['message'] = '<div class="success-box">
        <div class="title">🎉 Registration Successful!</div>
        <div class="content">
            <p><strong>School:</strong> ' . htmlspecialchars($school_name) . '</p>
            <p><strong>Admin Account:</strong> ' . htmlspecialchars($email) . ' (Password: ' . $admin_password . ')</p>
            <p><strong>Owner Account:</strong> ' . htmlspecialchars($owner_email) . ' (Password: ' . $owner_password . ')</p>
            <p>You can now <a href="login.php">login</a> with either account to access your school management system.</p>
        </div>
    </div>';
    
} catch (Exception $e) {
    // Rollback transaction on error
    if (isset($conn)) {
        mysqli_rollback($conn);
    }
    $response['success'] = false;
    $response['message'] = '<div class="alert alert-danger">' . htmlspecialchars($e->getMessage()) . '</div>';
    
    // Log the error for debugging
    error_log("Registration error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
}

// Close connection
mysqli_close($conn);

// Return JSON response
echo json_encode($response);
?>
