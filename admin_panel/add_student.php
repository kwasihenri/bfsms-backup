<?php
include("../assets/noSessionRedirect.php");
include("./verifyRoleRedirect.php");
include("parent_handler.php");

$successMsg = "";
$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    // Generate student ID
    $student_id = 'S' . time();
    
    // Basic student information
    $student_data = [
        'id' => $student_id,
        'school_id' => $_SESSION['school_id'],
        'fname' => mysqli_real_escape_string($conn, $_POST['fname']),
        'lname' => mysqli_real_escape_string($conn, $_POST['lname']),
        'email' => mysqli_real_escape_string($conn, $_POST['email']),
        'phone' => mysqli_real_escape_string($conn, $_POST['phone']),
        'address' => mysqli_real_escape_string($conn, $_POST['address']),
        'class' => mysqli_real_escape_string($conn, $_POST['class']),
        'section' => mysqli_real_escape_string($conn, $_POST['section'])
        // Add other student fields as needed
    ];

    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Get current date and time for request fields
        $request_date = date('Y-m-d');
        $request_time = date('H:i:s');
        $request = 'approved'; // Set to approved for admin-created students
        
        // Insert student record
        $sql = "INSERT INTO students (id, school_id, fname, lname, email, phone, address, class, section, request_date, request_time, request) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sissssssssss",
            $student_data['id'],
            $student_data['school_id'],
            $student_data['fname'],
            $student_data['lname'],
            $student_data['email'],
            $student_data['phone'],
            $student_data['address'],
            $student_data['class'],
            $student_data['section'],
            $request_date,
            $request_time,
            $request
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Failed to create student record");
        }

        // Handle parent access
        $parent_result = handleParentAccess($student_data, $conn);
        
        if ($parent_result['status'] === 'error') {
            throw new Exception($parent_result['message']);
        }

        // If everything is successful, commit the transaction
        mysqli_commit($conn);
        
        // Success message
        $successMsg = "Student added successfully!<br>";
        if (isset($parent_result['login_details'])) {
            $successMsg .= "<strong>Parent Login Details:</strong><br>";
            $successMsg .= "Email: " . $parent_result['login_details']['email'] . "<br>";
            $successMsg .= "Password: " . $parent_result['login_details']['password'] . "<br>";
            $successMsg .= "(Parent should change password after first login)";
        } else {
            $successMsg .= "Student linked to existing parent account.";
        }
        
    } catch (Exception $e) {
        // If there's an error, rollback the transaction
        mysqli_rollback($conn);
        $errorMsg = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Admin Panel</title>
    <!-- Add your CSS and other head elements -->
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        
        <?php if ($successMsg): ?>
            <div class="alert alert-success"><?php echo $successMsg; ?></div>
        <?php endif; ?>
        
        <?php if ($errorMsg): ?>
            <div class="alert alert-error"><?php echo $errorMsg; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <!-- Student Information -->
            <div class="section">
                <h2>Student Information</h2>
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="fname" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="lname" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" required></textarea>
                </div>
                <div class="form-group">
                    <label>Class</label>
                    <input type="text" name="class" required>
                </div>
                <div class="form-group">
                    <label>Section</label>
                    <input type="text" name="section" required>
                </div>
            </div>

            <!-- Parent Information -->
            <div class="section">
                <h2>Parent Information</h2>
                <div class="form-group">
                    <label>Does the student's parent already have an account?</label>
                    <select name="has_parent_account" id="hasParentAccount">
                        <option value="no">No - Create new parent account</option>
                        <option value="yes">Yes - Link to existing parent</option>
                    </select>
                </div>
                
                <div id="existingParentSection" style="display: none;">
                    <div class="form-group">
                        <label>Parent's Email</label>
                        <input type="email" name="parent_email" placeholder="Enter existing parent's email">
                    </div>
                </div>
                
                <div id="newParentSection">
                    <p class="info">A parent account will be created using the student's email address. 
                    The parent can log in using:</p>
                    <ul>
                        <li>Email: [Student's email]</li>
                        <li>Password: [Student's ID] (generated automatically)</li>
                    </ul>
                </div>
            </div>

            <button type="submit" name="add_student" class="btn btn-primary">
                Add Student
            </button>
        </form>
    </div>

    <script>
        // Toggle parent account sections
        document.getElementById('hasParentAccount').addEventListener('change', function() {
            const existingSection = document.getElementById('existingParentSection');
            const newSection = document.getElementById('newParentSection');
            
            if (this.value === 'yes') {
                existingSection.style.display = 'block';
                newSection.style.display = 'none';
            } else {
                existingSection.style.display = 'none';
                newSection.style.display = 'block';
            }
        });
    </script>
</body>
</html>
