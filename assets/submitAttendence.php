<?php
include('config.php');
$schoolId = $_SESSION["school_id"];
$response = "";
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $jsonData = file_get_contents('php://input');
    $decodedData = json_decode($jsonData, true);
    // var_dump($decodedData);

    foreach ($decodedData as $key => $value) {
      
        $class = $value['class'];
        $section = $value['section'];
        $attendence = $value['attendence'];
        
        if(str_contains($key, '<font style="vertical-align: inherit;"><')){
            //Noticed that its <font style="vertical-align: inherit;">< in db and from main.js
            // its getting <font><font>student id actual</font></font> from td.student_id which 
            // I updated to temporarily fix this by rather getting innerHTML of td.student font font in querySelector expression
            // ope this makes sense..... henrik 360
            echo "Invalid Student ids, Kindly contact developers for support. Code FLAW s = $key";
            exit;
        }

        $query = "INSERT INTO `attendence` (`s_no`, `student_id`, `attendence`, `class`, `section`, `date`,`school_id`) VALUES (NULL, ?, ?, ?, ?, current_timestamp(),?);";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $key, $attendence, $class, $section, $schoolId);

        if(mysqli_stmt_execute($stmt)){
            $response = "success";
        }else{
            $response = "Something went wrong while saving!!";
        }


    }


} else {
    $response = "Something went wrong!";
}
echo $response;
?>