<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('assets/config.php');

echo "<!DOCTYPE html>
<html>
<head>
    <title>Parent Account Setup</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #6366f1; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .info { background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin: 10px 0; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
        .btn { background: #6366f1; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; display: inline-block; margin: 10px 0; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔧 Parent Account Setup</h1>";

// Step 1: Create necessary tables
echo "<h2>Step 1: Creating Database Tables</h2>";

// Create parents table
$create_parents_table = "CREATE TABLE IF NOT EXISTS `parents` (
    `s_no` int(20) NOT NULL AUTO_INCREMENT,
    `id` varchar(40) NOT NULL,
    `school_id` int(11) NOT NULL DEFAULT 1,
    `fname` varchar(100) NOT NULL,
    `lname` varchar(100) NOT NULL,
    `phone` varchar(20) NOT NULL,
    `email` varchar(100) NOT NULL,
    `address` varchar(500) DEFAULT NULL,
    `image` varchar(50) NOT NULL DEFAULT '1701517055user.png',
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`s_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if (mysqli_query($conn, $create_parents_table)) {
    echo "<div class='success'>✓ Parents table created successfully</div>";
} else {
    echo "<div class='error'>✗ Error creating parents table: " . mysqli_error($conn) . "</div>";
}

// Create parent_student table
$create_parent_student_table = "CREATE TABLE IF NOT EXISTS `parent_student` (
    `s_no` int(20) NOT NULL AUTO_INCREMENT,
    `parent_id` varchar(40) NOT NULL,
    `student_id` varchar(40) NOT NULL,
    `school_id` int(11) NOT NULL DEFAULT 1,
    `relation` varchar(50) NOT NULL DEFAULT 'Parent',
    `primary_contact` tinyint(1) NOT NULL DEFAULT 0,
    `created_at` datetime NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`s_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

if (mysqli_query($conn, $create_parent_student_table)) {
    echo "<div class='success'>✓ Parent-Student relationship table created successfully</div>";
} else {
    echo "<div class='error'>✗ Error creating parent-student table: " . mysqli_error($conn) . "</div>";
}

// Step 2: Get student details
echo "<h2>Step 2: Setting Up Parent Account</h2>";

$student_id = 'S1760827190';
$student_query = "SELECT * FROM students WHERE id = '$student_id'";
$student_result = mysqli_query($conn, $student_query);

if ($student = mysqli_fetch_assoc($student_result)) {
    echo "<div class='info'><strong>Found Student:</strong><br>";
    echo "Name: " . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . "<br>";
    echo "Class: " . htmlspecialchars($student['class']) . "-" . htmlspecialchars($student['section']) . "<br>";
    echo "Email: " . htmlspecialchars($student['email']) . "</div>";

    // Create parent ID using student ID
    $parent_id = 'P' . substr($student_id, 1); // Replace S with P

    // Remove any existing parent account
    mysqli_query($conn, "DELETE FROM users WHERE id = '$parent_id'");
    mysqli_query($conn, "DELETE FROM parents WHERE id = '$parent_id'");
    mysqli_query($conn, "DELETE FROM parent_student WHERE parent_id = '$parent_id'");

    // Create parent record
    $sql1 = "INSERT INTO parents (id, school_id, fname, lname, phone, email, address) 
             VALUES ('$parent_id', '{$student['school_id']}', 
             'Parent of {$student['fname']}', '{$student['lname']}', 
             '{$student['phone']}', '{$student['email']}', '{$student['address']}')";
    
    if (mysqli_query($conn, $sql1)) {
        echo "<div class='success'>✓ Created parent record</div>";
    } else {
        echo "<div class='error'>✗ Error creating parent record: " . mysqli_error($conn) . "</div>";
    }

    // Create user login (using student's email and ID as password)
    $password = $student_id; // Using student ID as password
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $sql2 = "INSERT INTO users (id, email, password_hash, role, school_id, theme) 
             VALUES ('$parent_id', '{$student['email']}', '$password_hash', 'parent', '{$student['school_id']}', 'light')";
    
    if (mysqli_query($conn, $sql2)) {
        echo "<div class='success'>✓ Created user login</div>";
    } else {
        echo "<div class='error'>✗ Error creating user login: " . mysqli_error($conn) . "</div>";
    }

    // Link parent to student
    $sql3 = "INSERT INTO parent_student (parent_id, student_id, school_id, relation, primary_contact) 
             VALUES ('$parent_id', '$student_id', '{$student['school_id']}', 'Parent', 1)";
    
    if (mysqli_query($conn, $sql3)) {
        echo "<div class='success'>✓ Linked parent to student</div>";
        
        echo "<div class='info' style='margin-top: 30px;'><strong>🎉 Parent Account Created!</strong><br><br>
              Parent can now login with:<br>
              Email: <code>" . htmlspecialchars($student['email']) . "</code><br>
              Password: <code>" . htmlspecialchars($student_id) . "</code><br><br>
              <strong>Note:</strong> Parent should change password after first login.</div>";
        
        echo "<a href='login.php' class='btn'>Go to Login Page</a>";
    } else {
        echo "<div class='error'>✗ Error linking parent to student: " . mysqli_error($conn) . "</div>";
    }
} else {
    echo "<div class='error'>✗ Student not found with ID: $student_id</div>";
}

echo "</div></body></html>";
?>