<?php
include("config.php");
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
$response = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $uniqueId = "S" . time();
    $schoolId = $_SESSION["school_id"];

    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $father = $_POST["father"];

    $dobString = $_POST["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp);

    $gender = $_POST["gender"];
    $class = $_POST["class"];
    $section = $_POST["section"];
    $imageName = "1701517055user.png";
    $allowedExtensions = ['png', 'jpeg', 'jpg'];

    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $zip = $_POST["zip"];
    $state = $_POST["state"];
    $guardian = $_POST["guardian"];
    $gphone = $_POST["gphone"];
    $gaddress = $_POST["gaddress"];
    $gcity = $_POST["gcity"];
    $gzip = $_POST["gzip"];
    $relation = $_POST["relation"];

    $uploadDone = true;
    $invalidFormat = false;

    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo 'Email already exists!';
    } else {

        // Handle image upload - either from file or camera capture
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            // Regular file upload
            $filename = $_FILES["image"]["name"];
            $tempname = $_FILES["image"]["tmp_name"];

            $fileInfo = pathinfo($filename);
            $fileExtension = strtolower($fileInfo['extension']);

            if (in_array($fileExtension, $allowedExtensions)) {
                $newName = $uniqueId . time() . "." . $fileExtension;

                $folder =  __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR .  $newName;

                if (move_uploaded_file($tempname, $folder)) {
                    $uploadDone = true;
                    $imageName = $newName;
                } else {
                    $uploadDone = false;
                }
                $invalidFormat = false;
            } else {
                $response =  "Invalid image format! (jpg, png, jpeg)";
                $invalidFormat = true;
            }
        } elseif (isset($_POST["capturedImageData"]) && !empty($_POST["capturedImageData"])) {
            // Camera capture - handle base64 image data
            $imageData = $_POST["capturedImageData"];
            
            // Remove data URL prefix if present
            if (strpos($imageData, 'data:image/') === 0) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }
            
            // Decode base64 image data
            $imageData = base64_decode($imageData);
            
            if ($imageData !== false) {
                $newName = $uniqueId . time() . ".jpg";
                $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $newName;
                
                // Ensure directory exists
                $uploadDir = dirname($folder);
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                if (file_put_contents($folder, $imageData)) {
                    $uploadDone = true;
                    $imageName = $newName;
                } else {
                    $uploadDone = false;
                }
                $invalidFormat = false;
            } else {
                $response = "Invalid image data from camera!";
                $invalidFormat = true;
            }
        }

        if (!$invalidFormat) {
            // Get current date and time
            $request_date = date('Y-m-d');
            $request_time = date('H:i:s');
            $request = 'approved'; // or 'pending' based on your workflow
            
            $addStudentDetailQuery = "INSERT INTO `students` (`s_no`, `id`, `school_id`, `fname`, `lname`, `father`, `gender`, `class`, `section`, `dob`, `image`, `phone`, `email`, `address`, `city`, `zip`, `state`, `request_date`, `request_time`, `request`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $addStudentDetailQuery);
            if (!$stmt) {
                die("Student prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, "sisssssssssssssssss", $uniqueId, $schoolId, $fname, $lname, $father, $gender, $class, $section, $dob, $imageName, $phone, $email, $address, $city, $zip, $state, $request_date, $request_time, $request);
            if (!mysqli_stmt_execute($stmt)) {
                die("Student execute failed: " . mysqli_stmt_error($stmt));
            }

            $addGuardianDetailQuery = "INSERT INTO `student_guardian` (`s_no`, `id`, `school_id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $addGuardianDetailQuery);
            if (!$stmt) {
                die("Guardian prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, "sissssss", $uniqueId, $schoolId, $guardian, $gphone, $gaddress, $gcity, $gzip, $relation);
            if (!mysqli_stmt_execute($stmt)) {
                die("Guardian execute failed: " . mysqli_stmt_error($stmt));
            }

            $password = str_replace("-", "", $dob);
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $addUserDetailQuery = "INSERT INTO `users` (`s_no`, `id`, `email`, `password_hash`, `role`, `theme`, `school_id`) VALUES (NULL, ?, ?, ?, 'student', 'light', ?)";

            $stmt = mysqli_prepare($conn, $addUserDetailQuery);
            if (!$stmt) {
                die("User prepare failed: " . mysqli_error($conn));
            }
            mysqli_stmt_bind_param($stmt, "sssi", $uniqueId, $email, $passwordHash, $schoolId);
            if (!mysqli_stmt_execute($stmt)) {
                die("User execute failed: " . mysqli_stmt_error($stmt));
            }

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                // $response = 'success';
                $response = "success: Student successfully added.  Password is $password";

                if (!$uploadDone) {
                    $response = "Image upload failed! (Student successfully added) Password is $password";
                }
            } else {
                $response = 'Error - Unable to add student';
            }
        }
    }
} else {
    $response  = "Invalid request!";
}

echo $response;
?>
