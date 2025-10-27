<?php
include("config.php");
if(session_status()===PHP_SESSION_NONE){
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Support both JSON (existing) and multipart/form-data submissions
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
    $dataObject = null;
    if (stripos($contentType, 'application/json') !== false) {
    $json_data = file_get_contents("php://input");
    $dataObject = json_decode($json_data, true);
    } else {
        // Build from POST fields
        $dataObject = $_POST;
    }

    $uniqueId = "T" . time(); 
    $schoolId=$_SESSION["school_id"];

    $fname = $dataObject["fname"];
    $lname = $dataObject["lname"];
    $_class = $dataObject["class"];
    $_section = $dataObject["section"];
    $subject = $dataObject["subject"];
    $gender = $dataObject["gender"];
    $father = isset($dataObject["father"]) ? $dataObject["father"] : "N/A"; // Add father field

    $dobString = $dataObject["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp);

    $phone = $dataObject["phone"];
    $email = $dataObject["email"];
    $address = $dataObject["address"];
    $city = $dataObject["city"];
    $zip = $dataObject["zip"];
    $state = $dataObject["state"];
    $guardian = $dataObject["guardian"];
    $gphone = $dataObject["gphone"];
    $gaddress = $dataObject["gaddress"];
    $gcity = $dataObject["gcity"];
    $gzip = $dataObject["gzip"];
    $relation = $dataObject["relation"];

    // Optional fields
    $id_card = isset($dataObject['id_card']) ? $dataObject['id_card'] : null;
    $imageName = "1701517055user.png";

    // Use prepared statement to check if the email already exists
    $sql = "SELECT * FROM users WHERE email=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        echo 'Email already exists!';
    } else {

        // Optional: handle photo upload (file or captured base64)
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $filename = $_FILES['image']['name'];
            $tempname = $_FILES['image']['tmp_name'];
            $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $allowedExtensions = ['png', 'jpeg', 'jpg'];
            if (in_array($fileExtension, $allowedExtensions)) {
                $imageName = $uniqueId . time() . "." . $fileExtension;
                $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "teacherUploads" . DIRECTORY_SEPARATOR . $imageName;
                if (!is_dir(dirname($folder))) { mkdir(dirname($folder), 0755, true); }
                move_uploaded_file($tempname, $folder);
            }
        } elseif (isset($_POST['capturedImageData']) && !empty($_POST['capturedImageData'])) {
            $imageData = $_POST['capturedImageData'];
            if (strpos($imageData, 'data:image/') === 0) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }
            $decoded = base64_decode($imageData);
            if ($decoded !== false) {
                $imageName = $uniqueId . time() . ".jpg";
                $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "teacherUploads" . DIRECTORY_SEPARATOR . $imageName;
                if (!is_dir(dirname($folder))) { mkdir(dirname($folder), 0755, true); }
                file_put_contents($folder, $decoded);
            }
        }

        // Insert teacher details (with optional id_card and image if columns exist)
        // First, detect if columns exist
        $columns = [];
        $resCols = mysqli_query($conn, "SHOW COLUMNS FROM `teachers`");
        while ($resCols && $rowC = mysqli_fetch_assoc($resCols)) { $columns[] = $rowC['Field']; }
        $hasIdCard = in_array('id_card', $columns);
        $hasImage = in_array('image', $columns);

        // Insert teacher with correct column order matching the database structure
        // Table structure: s_no, id, school_id, fname, lname, father, subject, gender, dob, image, phone, email, address, city, zip, state, class, section
        if ($hasIdCard && $hasImage) {
            // 18 params: id(s), school_id(i), fname(s), lname(s), father(s), subject(s), gender(s), dob(s), image(s), phone(s), email(s), address(s), city(s), zip(s), state(s), class(s), section(s), id_card(s)
            $addTeacherDetailQuery = "INSERT INTO `teachers` (`s_no`, `id`, `school_id`, `fname`, `lname`, `father`, `subject`, `gender`, `dob`, `image`, `phone`, `email`, `address`, `city`, `zip`, `state`, `class`, `section`, `id_card`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $addTeacherDetailQuery);
            mysqli_stmt_bind_param($stmt, "sisssssssssssssss", $uniqueId, $schoolId, $fname, $lname, $father, $subject, $gender, $dob, $imageName, $phone, $email, $address, $city, $zip, $state, $_class, $_section, $id_card);
        } elseif ($hasImage) {
            // 17 params: id(s), school_id(i), fname(s), lname(s), father(s), subject(s), gender(s), dob(s), image(s), phone(s), email(s), address(s), city(s), zip(s), state(s), class(s), section(s)
            $addTeacherDetailQuery = "INSERT INTO `teachers` (`s_no`, `id`, `school_id`, `fname`, `lname`, `father`, `subject`, `gender`, `dob`, `image`, `phone`, `email`, `address`, `city`, `zip`, `state`, `class`, `section`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $addTeacherDetailQuery);
            mysqli_stmt_bind_param($stmt, "sisssssssssssssss", $uniqueId, $schoolId, $fname, $lname, $father, $subject, $gender, $dob, $imageName, $phone, $email, $address, $city, $zip, $state, $_class, $_section);
        } elseif ($hasIdCard) {
            // 17 params: id(s), school_id(i), fname(s), lname(s), father(s), subject(s), gender(s), dob(s), phone(s), email(s), address(s), city(s), zip(s), state(s), class(s), section(s), id_card(s)
            $addTeacherDetailQuery = "INSERT INTO `teachers` (`s_no`, `id`, `school_id`, `fname`, `lname`, `father`, `subject`, `gender`, `dob`, `phone`, `email`, `address`, `city`, `zip`, `state`, `class`, `section`, `id_card`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $addTeacherDetailQuery);
            mysqli_stmt_bind_param($stmt, "sissssssssssssss", $uniqueId, $schoolId, $fname, $lname, $father, $subject, $gender, $dob, $phone, $email, $address, $city, $zip, $state, $_class, $_section, $id_card);
        } else {
        // 16 params: id(s), school_id(i), fname(s), lname(s), father(s), subject(s), gender(s), dob(s), phone(s), email(s), address(s), city(s), zip(s), state(s), class(s), section(s)
        $addTeacherDetailQuery = "INSERT INTO `teachers` (`s_no`, `id`, `school_id`, `fname`, `lname`, `father`, `subject`, `gender`, `dob`, `phone`, `email`, `address`, `city`, `zip`, `state`, `class`, `section`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $addTeacherDetailQuery);
        mysqli_stmt_bind_param($stmt, "sissssssssssssss", $uniqueId, $schoolId, $fname, $lname, $father, $subject, $gender, $dob, $phone, $email, $address, $city, $zip, $state, $_class, $_section);
        }
        mysqli_stmt_execute($stmt);

        // Use prepared statements for inserting guardian details
        // Table structure: s_no, id, school_id, gname, gphone, gaddress, gcity, gzip, relation
        $addGuardianDetailQuery = "INSERT INTO `teacher_guardian` (`s_no`, `id`, `school_id`, `gname`, `gphone`, `gaddress`, `gcity`, `gzip`, `relation`) VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $addGuardianDetailQuery);
        if (!$stmt) {
            die("Teacher guardian prepare failed: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "sissssss", $uniqueId, $schoolId, $guardian, $gphone, $gaddress, $gcity, $gzip, $relation);
        if (!mysqli_stmt_execute($stmt)) {
            die("Teacher guardian execute failed: " . mysqli_stmt_error($stmt));
        }

        // Use prepared statements for inserting user details
        $password = str_replace("-", "", $dob); 
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $addUserDetailQuery = "INSERT INTO `users` (`s_no`, `id`, `email`, `password_hash`, `role`, `theme`, `school_id`) VALUES (NULL, ?, ?, ?, 'teacher', 'light', ?)";
        $stmt = mysqli_prepare($conn, $addUserDetailQuery);
        if (!$stmt) {
            die("Teacher user prepare failed: " . mysqli_error($conn));
        }
        mysqli_stmt_bind_param($stmt, "sssi", $uniqueId, $email, $passwordHash, $schoolId);
        if (!mysqli_stmt_execute($stmt)) {
            die("Teacher user execute failed: " . mysqli_stmt_error($stmt));
        }

        echo 'success';
    }

} else {
    echo "Invalid request!";
}
?>
