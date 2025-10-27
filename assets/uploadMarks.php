<?php
include('config.php');
$schoolId = $_SESSION["school_id"];
$response = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $jsonData = file_get_contents('php://input');
    $decodedData = json_decode($jsonData, true);

    
    foreach ($decodedData as $studentId => $value) {
        // Clean student ID - remove any whitespace or HTML that might have slipped through
        $studentId = trim(strip_tags($studentId));
        
        // Validate student ID format (should start with a letter and contain alphanumeric characters)
        if (empty($studentId) || !preg_match('/^[A-Z][A-Z0-9]+$/i', $studentId)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid student ID format: ' . htmlspecialchars($studentId)
            ]);
            exit;
        }
        
        $examId = $value['examId'];
        $marks = $value['marks'];

        // I WANT TO DO MY LOGIC HERE 
        // Ah like tf?

        foreach ($marks as $subject => $mark) {
        
            $response = $studentId . " : ". $examId  . " : " . $subject . " : " . $mark;

            $query = "INSERT INTO `marks` (`s_no`, `exam_id`, `subject`,  `student_id`, `marks`,`school_id`) VALUES (NULL, ?, ?, ?, ?, ?);";

            $stmt = mysqli_prepare($conn, $query);
            // $nsid = "123";
            mysqli_stmt_bind_param($stmt, "sssss", $examId, $subject,  $studentId /* $nsid */, $mark, $schoolId);

            if(mysqli_stmt_execute($stmt)){
                $response = "success";
            }else{
                $response = "Something went wrong while saving: " . mysqli_error($conn);
                error_log("Failed to insert marks for student $studentId: " . mysqli_error($conn));
                break;
            }

        }
    }


} else {
    $response = "Something went wrong!";
}
echo $response;
?>