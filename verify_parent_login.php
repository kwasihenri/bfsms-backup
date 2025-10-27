<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('assets/config.php');

echo "<!DOCTYPE html>
<html>
<head>
    <title>Verify Parent Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #6366f1; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; }
        .info { background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin: 10px 0; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
        .btn { background: #6366f1; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; display: inline-block; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        th { background: #f8fafc; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔍 Parent Login Verification</h1>";

// Test data
$student_id = 'S1760827190';
$student_email = 'demostudent1@gmail.com';
$parent_id = 'P' . substr($student_id, 1);

echo "<div class='info'><strong>Testing Login For:</strong><br>";
echo "Student ID: <code>$student_id</code><br>";
echo "Email: <code>$student_email</code><br>";
echo "Parent ID: <code>$parent_id</code></div>";

// Step 1: Check Student
$student_query = "SELECT * FROM students WHERE id = ? OR email = ?";
$stmt = mysqli_prepare($conn, $student_query);
mysqli_stmt_bind_param($stmt, "ss", $student_id, $student_email);
mysqli_stmt_execute($stmt);
$student_result = mysqli_stmt_get_result($stmt);

if ($student = mysqli_fetch_assoc($student_result)) {
    echo "<div class='success'>✓ Student Found<br>";
    echo "Name: " . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . "<br>";
    echo "Email: " . htmlspecialchars($student['email']) . "<br>";
    echo "Class: " . htmlspecialchars($student['class'] . '-' . $student['section']) . "</div>";
} else {
    echo "<div class='error'>✗ Student not found!</div>";
}

// Step 2: Check Parent Record
$parent_query = "SELECT * FROM parents WHERE id = ?";
$stmt = mysqli_prepare($conn, $parent_query);
mysqli_stmt_bind_param($stmt, "s", $parent_id);
mysqli_stmt_execute($stmt);
$parent_result = mysqli_stmt_get_result($stmt);

if ($parent = mysqli_fetch_assoc($parent_result)) {
    echo "<div class='success'>✓ Parent Record Found<br>";
    echo "Name: " . htmlspecialchars($parent['fname'] . ' ' . $parent['lname']) . "<br>";
    echo "Email: " . htmlspecialchars($parent['email']) . "</div>";
} else {
    echo "<div class='error'>✗ Parent record not found!</div>";
}

// Step 3: Check User Account
$user_query = "SELECT * FROM users WHERE id = ? OR email = ?";
$stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($stmt, "ss", $parent_id, $student_email);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($user_result)) {
    echo "<div class='success'>✓ User Account Found<br>";
    echo "ID: " . htmlspecialchars($user['id']) . "<br>";
    echo "Email: " . htmlspecialchars($user['email']) . "<br>";
    echo "Role: " . htmlspecialchars($user['role']) . "</div>";
    
    // Test password verification
    $test_password = $student_id;
    if (password_verify($test_password, $user['password_hash'])) {
        echo "<div class='success'>✓ Password verification works with student ID</div>";
    } else {
        echo "<div class='error'>✗ Password verification fails with student ID</div>";
        
        // Create new password hash
        $new_hash = password_hash($test_password, PASSWORD_BCRYPT);
        echo "<div class='info'>New password hash for '$test_password':<br><code>$new_hash</code></div>";
    }
} else {
    echo "<div class='error'>✗ User account not found!</div>";
}

// Step 4: Check Parent-Student Link
$link_query = "SELECT * FROM parent_student WHERE parent_id = ? AND student_id = ?";
$stmt = mysqli_prepare($conn, $link_query);
mysqli_stmt_bind_param($stmt, "ss", $parent_id, $student_id);
mysqli_stmt_execute($stmt);
$link_result = mysqli_stmt_get_result($stmt);

if ($link = mysqli_fetch_assoc($link_result)) {
    echo "<div class='success'>✓ Parent-Student Link Found</div>";
} else {
    echo "<div class='error'>✗ Parent-Student link not found!</div>";
}

// Summary and Fix Button
echo "<h2>Summary</h2>";
if (!$student || !$parent || !$user || !$link) {
    echo "<div class='error'><strong>Issues Found:</strong><br>";
    if (!$student) echo "- Student record missing<br>";
    if (!$parent) echo "- Parent record missing<br>";
    if (!$user) echo "- User account missing<br>";
    if (!$link) echo "- Parent-Student link missing<br>";
    echo "</div>";
    
    echo "<a href='setup_parent_for_student.php' class='btn'>Fix Parent Account</a>";
} else {
    echo "<div class='success'><strong>✓ All Required Records Found!</strong><br><br>";
    echo "You can login with:<br>";
    echo "Email: <code>" . htmlspecialchars($student_email) . "</code><br>";
    echo "Password: <code>" . htmlspecialchars($student_id) . "</code></div>";
    
    echo "<a href='login.php' class='btn'>Go to Login Page</a>";
}

echo "</div></body></html>";
?>
