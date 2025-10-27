<?php
function handleParentAccess($student_data, $conn) {
    // Check if parent email exists (for existing parents)
    $parent_email = isset($_POST['parent_email']) ? $_POST['parent_email'] : $student_data['email'];
    
    // Check if this parent already exists
    $check_parent = "SELECT p.*, u.email as user_email 
                    FROM parents p 
                    LEFT JOIN users u ON p.id = u.id 
                    WHERE u.email = ?";
    
    $stmt = mysqli_prepare($conn, $check_parent);
    mysqli_stmt_bind_param($stmt, "s", $parent_email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($existing_parent = mysqli_fetch_assoc($result)) {
        // Parent exists - just link the new student
        linkStudentToParent($existing_parent['id'], $student_data['id'], $student_data['school_id'], $conn);
        return [
            'status' => 'success',
            'message' => 'Student linked to existing parent account',
            'parent_id' => $existing_parent['id']
        ];
    } else {
        // Create new parent account
        return createNewParentAccount($student_data, $parent_email, $conn);
    }
}

function createNewParentAccount($student_data, $parent_email, $conn) {
    // Generate parent ID
    $parent_id = 'P' . substr($student_data['id'], 1);
    
    // Create parent record
    $sql1 = "INSERT INTO parents (id, school_id, fname, lname, phone, email, address) 
             VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $parent_name = 'Parent of ' . $student_data['fname'];
    
    $stmt1 = mysqli_prepare($conn, $sql1);
    mysqli_stmt_bind_param($stmt1, "sisssss",
        $parent_id,
        $student_data['school_id'],
        $parent_name,
        $student_data['lname'],
        $student_data['phone'],
        $parent_email,
        $student_data['address']
    );
    
    if (!mysqli_stmt_execute($stmt1)) {
        return [
            'status' => 'error',
            'message' => 'Failed to create parent record: ' . mysqli_error($conn)
        ];
    }
    
    // Create user account for parent
    $password = $student_data['id']; // Using student ID as initial password
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    $sql2 = "INSERT INTO users (id, email, password_hash, role, school_id, theme) 
             VALUES (?, ?, ?, 'parent', ?, 'light')";
    
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "sssi",
        $parent_id,
        $parent_email,
        $password_hash,
        $student_data['school_id']
    );
    
    if (!mysqli_stmt_execute($stmt2)) {
        return [
            'status' => 'error',
            'message' => 'Failed to create user account: ' . mysqli_error($conn)
        ];
    }
    
    // Link parent to student
    if (!linkStudentToParent($parent_id, $student_data['id'], $student_data['school_id'], $conn)) {
        return [
            'status' => 'error',
            'message' => 'Failed to link parent to student: ' . mysqli_error($conn)
        ];
    }
    
    return [
        'status' => 'success',
        'message' => 'Parent account created successfully',
        'parent_id' => $parent_id,
        'login_details' => [
            'email' => $parent_email,
            'password' => $password
        ]
    ];
}

function linkStudentToParent($parent_id, $student_id, $school_id, $conn) {
    $sql = "INSERT INTO parent_student (parent_id, student_id, school_id, relation, primary_contact) 
            VALUES (?, ?, ?, 'Parent', 1)";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi",
        $parent_id,
        $student_id,
        $school_id
    );
    
    return mysqli_stmt_execute($stmt);
}

// Function to get all children for a parent
function getParentChildren($parent_id, $conn) {
    $sql = "SELECT s.* 
            FROM students s 
            INNER JOIN parent_student ps ON s.id = ps.student_id 
            WHERE ps.parent_id = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $parent_id);
    mysqli_stmt_execute($stmt);
    
    $result = mysqli_stmt_get_result($stmt);
    $children = [];
    
    while ($child = mysqli_fetch_assoc($result)) {
        $children[] = $child;
    }
    
    return $children;
}
?>
