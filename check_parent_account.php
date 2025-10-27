<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include('assets/config.php');

echo "<!DOCTYPE html>
<html>
<head>
    <title>Check Parent Account</title>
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

echo "<h1>🔍 Parent Account Status Check</h1>";

// Check if tables exist
$tables = ['parents', 'parent_student', 'users'];
$missing_tables = [];

foreach ($tables as $table) {
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($check) == 0) {
        $missing_tables[] = $table;
    }
}

if (!empty($missing_tables)) {
    echo "<div class='error'><strong>Missing Tables:</strong> " . implode(", ", $missing_tables) . "</div>";
    echo "<div class='info'>Please run setup_parent_for_student.php first to create the necessary tables.</div>";
} else {
    echo "<div class='success'>✓ All required tables exist</div>";
}

// Check student
$student_id = 'S1760827190';
$student_query = "SELECT * FROM students WHERE id = '$student_id'";
$student_result = mysqli_query($conn, $student_query);

if ($student = mysqli_fetch_assoc($student_result)) {
    echo "<div class='info'><strong>Student Found:</strong><br>";
    echo "ID: " . htmlspecialchars($student['id']) . "<br>";
    echo "Name: " . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . "<br>";
    echo "Email: " . htmlspecialchars($student['email']) . "<br>";
    echo "Class: " . htmlspecialchars($student['class'] . '-' . $student['section']) . "</div>";

    // Check parent account
    $parent_id = 'P' . substr($student_id, 1);
    
    echo "<h2>Parent Account Details:</h2>";
    
    // Check in parents table
    $parent_query = "SELECT * FROM parents WHERE id = '$parent_id'";
    $parent_result = mysqli_query($conn, $parent_query);
    
    if ($parent = mysqli_fetch_assoc($parent_result)) {
        echo "<div class='success'>✓ Parent record exists</div>";
        echo "<table class='notranslate'
            <tr><th>Field</th><th>Value</th></tr>
            <tr><td>ID</td><td>" . htmlspecialchars($parent['id']) . "</td></tr>
            <tr><td>Name</td><td>" . htmlspecialchars($parent['fname'] . ' ' . $parent['lname']) . "</td></tr>
            <tr><td>Email</td><td>" . htmlspecialchars($parent['email']) . "</td></tr>
            </table>";
    } else {
        echo "<div class='error'>✗ No parent record found in parents table</div>";
    }

    // Check in users table
    $user_query = "SELECT * FROM users WHERE id = '$parent_id'";
    $user_result = mysqli_query($conn, $user_query);
    
    if ($user = mysqli_fetch_assoc($user_result)) {
        echo "<div class='success'>✓ User login exists</div>";
        echo "<table class='notranslate'
            <tr><th>Field</th><th>Value</th></tr>
            <tr><td>ID</td><td>" . htmlspecialchars($user['id']) . "</td></tr>
            <tr><td>Email</td><td>" . htmlspecialchars($user['email']) . "</td></tr>
            <tr><td>Role</td><td>" . htmlspecialchars($user['role']) . "</td></tr>
            </table>";
    } else {
        echo "<div class='error'>✗ No user login found in users table</div>";
    }

    // Check parent-student link
    $link_query = "SELECT * FROM parent_student WHERE parent_id = '$parent_id' AND student_id = '$student_id'";
    $link_result = mysqli_query($conn, $link_query);
    
    if ($link = mysqli_fetch_assoc($link_result)) {
        echo "<div class='success'>✓ Parent-Student link exists</div>";
    } else {
        echo "<div class='error'>✗ No parent-student link found</div>";
    }

    // Create Fix Button if needed
    if (!$parent || !$user || !$link) {
        echo "<div class='info' style='margin-top: 20px;'><strong>Action Required:</strong> Parent account needs to be created/fixed.</div>";
        echo "<a href='setup_parent_for_student.php' class='btn'>Create/Fix Parent Account</a>";
    } else {
        echo "<div class='info' style='margin-top: 20px;'><strong>✓ Parent Account Ready!</strong><br><br>
              Login Credentials:<br>
              Email: <code>" . htmlspecialchars($student['email']) . "</code><br>
              Password: <code>" . htmlspecialchars($student_id) . "</code></div>";
        
        echo "<a href='login.php' class='btn'>Go to Login Page</a>";
    }
} else {
    echo "<div class='error'>✗ Student not found with ID: $student_id</div>";
}

echo "</div></body></html>";
?>
