<?php
function createParentAccount($student_id, $student_data, $conn) {
    // Create parent ID by replacing 'S' with 'P'
    $parent_id = 'P' . substr($student_id, 1);
    
    // Create parent record
    $sql1 = "INSERT INTO parents (id, school_id, fname, lname, phone, email, address) 
             VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt1 = mysqli_prepare($conn, $sql1);
    mysqli_stmt_bind_param($stmt1, "sisssss",
        $parent_id,
        $student_data['school_id'],
        $parent_name,
        $student_data['lname'],
        $student_data['phone'],
        $student_data['email'],
        $student_data['address']
    );
    
    $parent_name = 'Parent of ' . $student_data['fname'];
    mysqli_stmt_execute($stmt1);
    
    // Create user login (using student's email and ID as password)
    $password = $student_id; // Using student ID as initial password
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $sql2 = "INSERT INTO users (id, email, password_hash, role, school_id, theme) 
             VALUES (?, ?, ?, 'parent', ?, 'light')";
    
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "sssi",
        $parent_id,
        $student_data['email'],
        $password_hash,
        $student_data['school_id']
    );
    mysqli_stmt_execute($stmt2);
    
    // Link parent to student
    $sql3 = "INSERT INTO parent_student (parent_id, student_id, school_id, relation, primary_contact) 
             VALUES (?, ?, ?, 'Parent', 1)";
    
    $stmt3 = mysqli_prepare($conn, $sql3);
    mysqli_stmt_bind_param($stmt3, "ssi",
        $parent_id,
        $student_id,
        $student_data['school_id']
    );
    mysqli_stmt_execute($stmt3);
    
    return [
        'parent_id' => $parent_id,
        'email' => $student_data['email'],
        'password' => $student_id
    ];
}
?>
