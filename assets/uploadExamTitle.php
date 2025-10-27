<?php
include("config.php");
$schoolId =  $_SESSION["school_id"];

$response = array();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $json_data = file_get_contents("php://input");
    $data = json_decode($json_data, true);

    if (
        isset($data['title']) &&
        isset($data['class']) &&
        isset($data['total']) &&
        isset($data['passing']) &&
        isset($data['subject']) &&
        isset($data['section'])
    ) {
        // Reason comment by henrique
        //@TODO be sure to check first later to avoid duplicate exams mark for the same exam title in the same year
        // Now include assessment_type, term, year, and optional weight
        $query = "INSERT INTO `exams` (`s_no`, `exam_id`, `exam_title`, `subject`, `class`, `section`, `total_marks`, `passing_marks`, `assessment_type`, `term`, `year`, `weight`, `timestamp`,`school_id`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP(),?);";

        $examId = "E" . time() . uniqid();

        $stmt = mysqli_prepare($conn, $query);

        $title = $data['title'] . "";
        $subject = $data['subject'] . "";
        $class = $data['class'] . "";
        $section = $data['section'] . "";
        $total = $data['total'] . "";
        $passing = $data['passing'] . "";
        // New fields with sane defaults
        $assessment_type = isset($data['assessment_type']) ? strtolower(trim($data['assessment_type']."")) : 'exam';
        if(!in_array($assessment_type, ['exam','classwork'])) $assessment_type = 'exam';
        $term = isset($data['term']) ? trim($data['term']."") : '';
        $year = isset($data['year']) ? (string)intval($data['year']) : (string)date('Y');
        $weight = isset($data['weight']) && $data['weight']!=='' ? (string)(floatval($data['weight'])) : null; // nullable

        if ($stmt) {
            // Bind all params (strings for simplicity; weight may be null which will be sent as null string)
            mysqli_stmt_bind_param($stmt, "ssssssssssss", $examId, $title, $subject, $class, $section, $total, $passing, $assessment_type, $term, $year, $weight, $schoolId);

            if (mysqli_stmt_execute($stmt)) {
                $response['status'] = 'success';
                $response['examId'] = $examId;
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Unable to create exam title.';
            }

            mysqli_stmt_close($stmt);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to prepare the statement.';
        }

    } else {
        $response['status']  = 'error';
        $response['message'] = 'Missing required parameters.';
    }

} else {
    $response['status']   = 'error';
    $response['message']  = 'Invalid request method.';
}

echo json_encode($response);
?>