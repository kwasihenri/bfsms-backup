<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
$response = array();
include("assets/formatNameFunc.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
     http_response_code(404);
     die();
} else {
    if (isset($_POST['email']) && isset($_POST['password'])) {
        include("assets/config.php");

        if ($conn) {
            $email = mysqli_real_escape_string($conn, $_POST['email']);
            $password = mysqli_real_escape_string($conn, $_POST['password']);

            // Debug log
            error_log("Login attempt - Email: " . $email);

            // First check if this is a parent login (using student email)
            $check_student = "SELECT s.*, ps.parent_id 
                            FROM students s 
                            INNER JOIN parent_student ps ON s.id = ps.student_id 
                            WHERE s.email = ?";
            
            $stmt_check = mysqli_prepare($conn, $check_student);
            mysqli_stmt_bind_param($stmt_check, "s", $email);
            mysqli_stmt_execute($stmt_check);
            $student_result = mysqli_stmt_get_result($stmt_check);
            
            if ($student = mysqli_fetch_assoc($student_result)) {
                // This is a student's email, check if parent login
                $parent_id = $student['parent_id'];
                
                // Debug log
                error_log("Found student with parent ID: " . $parent_id);
                
                // Get parent user details
                $sql = "SELECT id, role, school_id, password_hash FROM users WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $parent_id);
            } else {
                // Regular login check
                $sql = "SELECT id, role, school_id, password_hash FROM users WHERE email = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "s", $email);
            }

            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);

            // Debug log
            error_log("User found: " . ($row ? "Yes" : "No"));
            if ($row) {
                error_log("User role: " . $row['role']);
            }

            if ($row) {
                if (password_verify($password, $row['password_hash'])) {
                    $_SESSION['uid'] = $row['id'];
                    $schoolId = $row['school_id'];
                    $_SESSION['school_id'] = $row['school_id'];
                    
                    // Debug log
                    error_log("Password verified successfully");
                    error_log("Setting session UID: " . $row['id']);
                    error_log("Setting session school_id: " . $schoolId);

                    if($schoolId != 'NULL') {
                        $sql2 = "SELECT name, logo FROM schools WHERE `id` = ?";
                        $stmt2 = mysqli_prepare($conn, $sql2);
                        mysqli_stmt_bind_param($stmt2, "i", $schoolId);
                        mysqli_stmt_execute($stmt2);
                        $q2 = mysqli_stmt_get_result($stmt2);
                        
                        if($q2 && $srow = mysqli_fetch_assoc($q2)) {
                            $_SESSION['school'] = formatSchoolName($srow["name"]);
                            $_SESSION['school']['logo'] = $srow['logo'];
                            error_log("School info set: " . $srow["name"]);
                        } else {
                            $_SESSION['school'] = formatSchoolName("Bright Future");
                            $_SESSION['school']['logo'] = "default-logo.png";
                            error_log("Using default school info");
                        }
                    }
                    
                    $response['status'] = 'success';
                    $response['role'] = $row['role'];
                    
                    // Debug log
                    error_log("Login successful - Role: " . $row['role']);
                } else {
                    $response['status'] = 'error';
                    $response['message'] = 'Invalid email or password!';
                    error_log("Password verification failed");
                }
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Invalid email or password!';
                error_log("No user found with email: " . $email);
            }

            mysqli_stmt_close($stmt);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Database connection error';
            error_log("Database connection failed");
        }
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Both fields are required';
        error_log("Missing email or password in POST data");
    }

    // Debug log
    error_log("Final response: " . json_encode($response));
    
    // Return the response
    echo json_encode($response);
}
?>