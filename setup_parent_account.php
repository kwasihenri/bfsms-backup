<?php
/**
 * Parent Account Setup Helper
 * This script helps create the test parent account
 */

include('assets/config.php');

// Set to true to create the account, false to just check
$CREATE_ACCOUNT = true;

echo "<!DOCTYPE html>
<html>
<head>
    <title>Parent Account Setup</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #6366f1; }
        .success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #10b981; }
        .error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #ef4444; }
        .info { background: #dbeafe; color: #1e40af; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #3b82f6; }
        .warning { background: #fef3c7; color: #92400e; padding: 15px; border-radius: 8px; margin: 10px 0; border-left: 4px solid #f59e0b; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #6366f1; color: white; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
        .btn { background: #6366f1; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; display: inline-block; margin: 10px 0; }
        .step { background: #f8fafc; padding: 15px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #6366f1; }
    </style>
</head>
<body>
    <div class='container'>";

echo "<h1>🔧 Parent Account Setup Helper</h1>";

// Step 1: Check if parents table exists
echo "<div class='step'><h3>Step 1: Checking Database Tables</h3>";

$tables_ok = true;

// Check parents table
$check_parents = mysqli_query($conn, "SHOW TABLES LIKE 'parents'");
if (mysqli_num_rows($check_parents) > 0) {
    echo "<div class='success'>✓ Parents table exists</div>";
} else {
    echo "<div class='error'>✗ Parents table does not exist</div>";
    $tables_ok = false;
}

// Check parent_student table
$check_parent_student = mysqli_query($conn, "SHOW TABLES LIKE 'parent_student'");
if (mysqli_num_rows($check_parent_student) > 0) {
    echo "<div class='success'>✓ Parent-Student relationship table exists</div>";
} else {
    echo "<div class='error'>✗ Parent-Student relationship table does not exist</div>";
    $tables_ok = false;
}

if (!$tables_ok) {
    echo "<div class='warning'>
        <strong>Action Required:</strong> Run the database migration first!<br><br>
        1. Open phpMyAdmin<br>
        2. Select database: <code>brightfuturesms</code><br>
        3. Click 'SQL' tab<br>
        4. Paste the contents of <code>database/parent_portal_migration.sql</code><br>
        5. Click 'Go'<br>
        6. Refresh this page
    </div>";
    echo "</div></div></body></html>";
    exit();
}

echo "</div>";

// Step 2: Get available students
echo "<div class='step'><h3>Step 2: Available Students</h3>";

$students_query = mysqli_query($conn, "SELECT id, fname, lname, class, section, school_id FROM students LIMIT 10");

if (mysqli_num_rows($students_query) > 0) {
    echo "<div class='info'>Found " . mysqli_num_rows($students_query) . " students. You can link the test parent to any of these:</div>";
    echo "<table class='notranslate'";
    echo "<tr><th>Student ID</th><th>Name</th><th>Class</th><th>Section</th></tr>";
    
    $first_student_id = '';
    while ($student = mysqli_fetch_assoc($students_query)) {
        if (empty($first_student_id)) {
            $first_student_id = $student['id'];
        }
        echo "<tr>";
        echo "<td><code>" . htmlspecialchars($student['id']) . "</code></td>";
        echo "<td>" . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . "</td>";
        echo "<td>" . htmlspecialchars($student['class']) . "</td>";
        echo "<td>" . htmlspecialchars($student['section']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<div class='error'>No students found in database. Please add students first!</div>";
    echo "</div></div></body></html>";
    exit();
}

echo "</div>";

// Step 3: Check if test parent already exists
echo "<div class='step'><h3>Step 3: Checking Test Parent Account</h3>";

$check_parent = mysqli_query($conn, "SELECT * FROM parents WHERE id = 'P1729000001'");
$parent_exists = mysqli_num_rows($check_parent) > 0;

$check_user = mysqli_query($conn, "SELECT * FROM users WHERE id = 'P1729000001'");
$user_exists = mysqli_num_rows($check_user) > 0;

$check_link = mysqli_query($conn, "SELECT * FROM parent_student WHERE parent_id = 'P1729000001'");
$link_exists = mysqli_num_rows($check_link) > 0;

if ($parent_exists && $user_exists && $link_exists) {
    echo "<div class='success'>✓ Test parent account already exists!</div>";
    
    $parent_data = mysqli_fetch_assoc($check_parent);
    $user_data = mysqli_fetch_assoc($check_user);
    mysqli_data_seek($check_link, 0);
    
    echo "<div class='info'>";
    echo "<strong>Login Credentials:</strong><br>";
    echo "Email: <code>" . htmlspecialchars($user_data['email']) . "</code><br>";
    echo "Password: <code>parent123</code><br><br>";
    
    echo "<strong>Linked Children:</strong><br>";
    while ($link = mysqli_fetch_assoc($check_link)) {
        $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT fname, lname, class FROM students WHERE id = '{$link['student_id']}'"));
        echo "• " . htmlspecialchars($student['fname'] . ' ' . $student['lname']) . " - " . htmlspecialchars($student['class']) . "<br>";
    }
    echo "</div>";
    
    echo "<div class='success'><strong>✓ You can now login!</strong><br>";
    echo "<a href='login.php' class='btn'>Go to Login Page</a></div>";
    
} else {
    echo "<div class='warning'>Test parent account does not exist yet.</div>";
    
    if ($CREATE_ACCOUNT && !empty($first_student_id)) {
        echo "<div class='info'>Creating test parent account...</div>";
        
        $errors = [];
        
        // Create parent record
        if (!$parent_exists) {
            $sql1 = "INSERT INTO parents (id, school_id, fname, lname, phone, email, address, image) 
                     VALUES ('P1729000001', 1, 'Test', 'Parent', '9876543210', 'parent@test.com', '123 Test Street', '1701517055user.png')";
            if (mysqli_query($conn, $sql1)) {
                echo "<div class='success'>✓ Created parent record</div>";
            } else {
                $errors[] = "Failed to create parent record: " . mysqli_error($conn);
            }
        }
        
        // Create user login
        if (!$user_exists) {
            $password_hash = '$2y$10$E7gKWz8QXvYXJqH.yKQStuLKJGvFZGPKxnO5c5v5xLhWNqp7c.bF6'; // parent123
            $sql2 = "INSERT INTO users (id, email, password_hash, role, school_id, theme) 
                     VALUES ('P1729000001', 'parent@test.com', '$password_hash', 'parent', 1, 'light')";
            if (mysqli_query($conn, $sql2)) {
                echo "<div class='success'>✓ Created user login</div>";
            } else {
                $errors[] = "Failed to create user login: " . mysqli_error($conn);
            }
        }
        
        // Link to first student
        if (!$link_exists) {
            $sql3 = "INSERT INTO parent_student (parent_id, student_id, school_id, relation, primary_contact) 
                     VALUES ('P1729000001', '$first_student_id', 1, 'Parent', 1)";
            if (mysqli_query($conn, $sql3)) {
                $student_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT fname, lname FROM students WHERE id = '$first_student_id'"));
                echo "<div class='success'>✓ Linked to student: " . htmlspecialchars($student_info['fname'] . ' ' . $student_info['lname']) . "</div>";
            } else {
                $errors[] = "Failed to link to student: " . mysqli_error($conn);
            }
        }
        
        if (empty($errors)) {
            echo "<div class='success'><strong>🎉 Success! Test parent account created!</strong><br><br>";
            echo "<strong>Login Credentials:</strong><br>";
            echo "Email: <code>parent@test.com</code><br>";
            echo "Password: <code>parent123</code><br><br>";
            echo "<a href='login.php' class='btn'>Go to Login Page</a>";
            echo "</div>";
        } else {
            echo "<div class='error'><strong>Errors occurred:</strong><br>";
            foreach ($errors as $error) {
                echo "• " . htmlspecialchars($error) . "<br>";
            }
            echo "</div>";
        }
    }
}

echo "</div>";

echo "</div></body></html>";

mysqli_close($conn);
?>

