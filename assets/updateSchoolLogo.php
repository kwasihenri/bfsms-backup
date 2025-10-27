<?php
include("config.php");
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
header('Content-Type: application/json');
$resp = [ 'status' => 'error', 'message' => 'Invalid request' ];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['school_id'])) {
        echo json_encode([ 'status' => 'error', 'message' => 'No school in session' ]);
        exit;
    }
    $schoolId = $_SESSION['school_id'];

    // Support both 'logo' and 'image' field names
    $fileField = isset($_FILES['logo']) ? 'logo' : 'image';
    
    if (isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] === 0) {
        $fileName = $_FILES[$fileField]['name'];
        $tmpName = $_FILES[$fileField]['tmp_name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['png','jpg','jpeg'];
        if (!in_array($ext, $allowed)) {
            echo json_encode([ 'status' => 'error', 'message' => 'Invalid file type' ]);
            exit;
        }
        $newName = 'logo_' . $schoolId . '_' . time() . '.' . $ext;
        $folder = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'schoolUploads' . DIRECTORY_SEPARATOR . $newName;
        if (!is_dir(dirname($folder))) { mkdir(dirname($folder), 0755, true); }
        if (move_uploaded_file($tmpName, $folder)) {
            // Save path (relative for web) e.g., ../schoolUploads/filename
            $relative = '../schoolUploads/' . $newName;

            // Persist to DB if schools table has logo column; otherwise keep in session
            $columns = [];
            $colsRes = mysqli_query($conn, "SHOW COLUMNS FROM schools");
            if ($colsRes) { while($r = mysqli_fetch_assoc($colsRes)) { $columns[] = $r['Field']; } }
            if (in_array('logo', $columns)) {
                $u = mysqli_prepare($conn, "UPDATE schools SET logo=? WHERE id=?");
                mysqli_stmt_bind_param($u, 'si', $relative, $schoolId);
                mysqli_stmt_execute($u);
                mysqli_stmt_close($u);
            }

            if (!isset($_SESSION['school'])) { $_SESSION['school'] = []; }
            $_SESSION['school']['logo'] = $relative;

            echo json_encode([ 'status' => 'success', 'message' => 'Logo updated', 'path' => $relative, 'logoUrl' => $relative ]);
            exit;
        } else {
            echo json_encode([ 'status' => 'error', 'message' => 'Upload failed' ]);
            exit;
        }
    } else {
        echo json_encode([ 'status' => 'error', 'message' => 'No file provided' ]);
        exit;
    }
}

echo json_encode($resp);
?>


