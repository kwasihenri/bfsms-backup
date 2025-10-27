<?php

include("config.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $father = $_POST["father"];

    $class = $_POST["class"];
    $section = $_POST["section"];

    $gender = $_POST["gender"];

    $dobString = $_POST["dob"];
    $timestamp = strtotime($dobString);
    $dob = date('d-m-Y', $timestamp) . "";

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


    $sql = "SELECT * FROM students WHERE id='$id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $query = "UPDATE `students` SET `fname`=?, `lname`=?, `father`=?, `class`=?, `section`=?, `gender`=?, `dob`=?, `phone`=?, `email`=?, `address`=?, `city`=?, `zip`=?, `state`=? WHERE `id`=?";

        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssssssss", $fname, $lname, $father, $class, $section, $gender, $dob, $phone, $email, $address, $city, $zip, $state, $id);
     
        
        
        $query2 = "UPDATE student_guardian SET gname=?, gphone=?, gaddress=?, gcity=?, gzip=?, relation=? WHERE id=?";

        $stmt2 = mysqli_prepare($conn, $query2);
        mysqli_stmt_bind_param($stmt2, "sssssss", $guardian, $gphone, $gaddress, $gcity, $gzip, $relation, $id);
        
        
        $query3 = "UPDATE users SET email=? WHERE id=?";
        
        $stmt3 = mysqli_prepare($conn, $query3);
        mysqli_stmt_bind_param($stmt3, "ss", $email, $id);
        
        
        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_execute($stmt2) && mysqli_stmt_execute($stmt3);

        // Optional photo update: handle uploaded file or captured image data
        if ($ok) {
            $uploadDone = false;
            $newImageName = null;

            // If a new image file is provided
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $filename = $_FILES['image']['name'];
                $tempname = $_FILES['image']['tmp_name'];
                $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $allowedExtensions = ['png', 'jpeg', 'jpg'];

                if (in_array($fileExtension, $allowedExtensions)) {
                    $newImageName = $id . time() . "." . $fileExtension;
                    $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $newImageName;
                    if (!is_dir(dirname($folder))) {
                        mkdir(dirname($folder), 0755, true);
                    }
                    if (move_uploaded_file($tempname, $folder)) {
                        $uploadDone = true;
                    }
                }
            } elseif (isset($_POST['capturedImageData']) && !empty($_POST['capturedImageData'])) {
                $imageData = $_POST['capturedImageData'];
                if (strpos($imageData, 'data:image/') === 0) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                }
                $decoded = base64_decode($imageData);
                if ($decoded !== false) {
                    $newImageName = $id . time() . ".jpg";
                    $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $newImageName;
                    if (!is_dir(dirname($folder))) {
                        mkdir(dirname($folder), 0755, true);
                    }
                    if (file_put_contents($folder, $decoded)) {
                        $uploadDone = true;
                    }
                }
            }

            if ($uploadDone && $newImageName) {
                // Remove previous non-default image then update
                $prevQuery = "SELECT `image` FROM `students` WHERE `id`=?";
                $ps = mysqli_prepare($conn, $prevQuery);
                mysqli_stmt_bind_param($ps, "s", $id);
                mysqli_stmt_execute($ps);
                $prevResult = mysqli_stmt_get_result($ps);
                if ($prevResult && mysqli_num_rows($prevResult) > 0) {
                    $prev = mysqli_fetch_assoc($prevResult);
                    $prevImage = $prev['image'];
                    if (strtolower($prevImage) !== strtolower("1701517055user.png")) {
                        $prevPath = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "studentUploads" . DIRECTORY_SEPARATOR . $prevImage;
                        if (file_exists($prevPath)) { @unlink($prevPath); }
                    }
                }
                mysqli_stmt_close($ps);

                $upd = mysqli_prepare($conn, "UPDATE `students` SET `image`=? WHERE `id`=?");
                mysqli_stmt_bind_param($upd, "ss", $newImageName, $id);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }

            echo 'success';
        } else {
            echo "something went wrong! database";
        }
        
        mysqli_stmt_close($stmt);
        mysqli_stmt_close($stmt2);
        mysqli_stmt_close($stmt3);

    } else {
        echo 'something went wrong!';
    }

} else {
    echo "something went wrong!";
}


?>