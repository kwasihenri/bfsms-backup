<?php
include_once("verifyRoleRedirect.php");
header('Content-Type: application/json');

$uid = $_SESSION["uid"] ?? null;
$schoolId = $_SESSION["school_id"] ?? null;
if(!$schoolId){ echo json_encode(["success"=>false, "message"=>"not authenticated"]); exit; }

// Expect JSON body: { sid, term, year, subjects: [...], remarks: {...} }
$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
if(!is_array($body)){
    echo json_encode(["success"=>false, "message"=>"invalid json body"]); exit;
}

$sid = isset($body['sid']) ? trim($body['sid']) : '';
$term = isset($body['term']) ? trim($body['term']) : '';
$year = isset($body['year']) ? intval($body['year']) : intval(date('Y'));
$subjects = isset($body['subjects']) && is_array($body['subjects']) ? $body['subjects'] : [];
$remarks = isset($body['remarks']) && is_array($body['remarks']) ? $body['remarks'] : ["interests"=>"","teacher"=>"","principal"=>""];

if($sid===''){
    echo json_encode(["success"=>false, "message"=>"sid is required"]); exit;
}

// ensure student belongs to this school
$sidEsc = mysqli_real_escape_string($conn, $sid);
$chk = mysqli_query($conn, "SELECT id FROM students WHERE id='".$sidEsc."' AND school_id='".$schoolId."' LIMIT 1");
if(!$chk || mysqli_num_rows($chk)===0){ echo json_encode(["success"=>false, "message"=>"student not found in this school"]); exit; }

// create table if not exists (safe no-op if already created)
$createSql = "CREATE TABLE IF NOT EXISTS report_overrides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    student_id VARCHAR(40) NOT NULL,
    term VARCHAR(10) NULL,
    year INT NOT NULL,
    data LONGTEXT NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_ro_scope (school_id, student_id, term, year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
mysqli_query($conn, $createSql);

$payload = [
    'subjects' => $subjects,
    'remarks' => $remarks
];
$jsonData = mysqli_real_escape_string($conn, json_encode($payload));
$termEsc = ($term!=='' ? "'".mysqli_real_escape_string($conn, $term)."'" : "NULL");

// upsert emulation: try update; if 0 affected rows, insert
$updateSql = "UPDATE report_overrides SET data='".$jsonData."' WHERE school_id='".$schoolId."' AND student_id='".$sidEsc."' AND ".($term!==''?"term='".mysqli_real_escape_string($conn,$term)."'":"term IS NULL")." AND year='".$year."'";
mysqli_query($conn, $updateSql);
if(mysqli_affected_rows($conn)===0){
    $insertSql = "INSERT INTO report_overrides (school_id, student_id, term, year, data) VALUES ('".$schoolId."', '".$sidEsc."', ".$termEsc.", '".$year."', '".$jsonData."')";
    if(!mysqli_query($conn, $insertSql)){
        echo json_encode(["success"=>false, "message"=>"failed to save overrides"]); exit;
    }
}

echo json_encode(["success"=>true]);
