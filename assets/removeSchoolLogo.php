<?php
include("config.php");
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
header('Content-Type: application/json');

if (!isset($_SESSION['school_id'])) {
    echo json_encode([ 'status' => 'error', 'message' => 'No school in session' ]);
    exit;
}
$schoolId = $_SESSION['school_id'];

$default = '../images/bright-future-logo.png';

// Try clearing DB column if exists
$columns = [];
$colsRes = mysqli_query($conn, "SHOW COLUMNS FROM schools");
if ($colsRes) { while($r = mysqli_fetch_assoc($colsRes)) { $columns[] = $r['Field']; } }
if (in_array('logo', $columns)) {
    $u = mysqli_prepare($conn, "UPDATE schools SET logo=NULL WHERE id=?");
    mysqli_stmt_bind_param($u, 's', $schoolId);
    mysqli_stmt_execute($u);
    mysqli_stmt_close($u);
}

if (!isset($_SESSION['school'])) { $_SESSION['school'] = []; }
$_SESSION['school']['logo'] = '';

echo json_encode([ 'status' => 'success', 'message' => 'Logo removed', 'logoUrl' => $default ]);
?>







