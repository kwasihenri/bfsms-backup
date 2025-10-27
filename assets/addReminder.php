<?php
if (isset($_POST["msg"])) {
    if(session_status()===PHP_SESSION_NONE){
        session_start();
    }
    include("config.php");

    $schoolId =  $_SESSION["school_id"];
    $msg = $_POST["msg"];
    $uid = $_SESSION['uid'];

    // Use prepared statement to prevent SQL injection
    $sql = "INSERT INTO `reminders` (`id`, `message`, `status`,`school_id`) VALUES (?, ?, 'pending',?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $uid, $msg, $schoolId);

        if (mysqli_stmt_execute($stmt)) {
            echo "success";
        } else {
            echo "Something went wrong while inserting!";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing statement!";
    }
} else {
    echo "Message is empty";
}
?>
