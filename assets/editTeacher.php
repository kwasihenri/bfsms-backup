<?php

include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Support JSON and form-data
    $contentType = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';
    $dataObject = null;
    if (stripos($contentType, 'application/json') !== false) {
    $json_data = file_get_contents("php://input");
    $dataObject = json_decode($json_data, true);
    } else {
        $dataObject = $_POST;
    }

    // Safely extract values
    $id = isset($dataObject["id"]) ? $dataObject["id"] : '';
    $fname = isset($dataObject["fname"]) ? $dataObject["fname"] : '';
    $lname = isset($dataObject["lname"]) ? $dataObject["lname"] : '';
    $_class = isset($dataObject["class"]) ? $dataObject["class"] : '';
    $_section = isset($dataObject["section"]) ? $dataObject["section"] : '';

    $subject = isset($dataObject["subject"]) ? $dataObject["subject"] : '';
    $gender = isset($dataObject["gender"]) ? $dataObject["gender"] : '';

    $dobString = isset($dataObject["dob"]) ? $dataObject["dob"] : '';
    $timestamp = $dobString !== '' ? strtotime($dobString) : false;
    $dob = $timestamp ? date('d-m-Y', $timestamp) : '';

    $phone = isset($dataObject["phone"]) ? $dataObject["phone"] : '';
    $email = isset($dataObject["email"]) ? $dataObject["email"] : '';
    $address = isset($dataObject["address"]) ? $dataObject["address"] : '';
    $city = isset($dataObject["city"]) ? $dataObject["city"] : '';
    $zip = isset($dataObject["zip"]) ? $dataObject["zip"] : '';
    $state = isset($dataObject["state"]) ? $dataObject["state"] : '';
    $guardian = isset($dataObject["guardian"]) ? $dataObject["guardian"] : '';
    $gphone = isset($dataObject["gphone"]) ? $dataObject["gphone"] : '';
    $gaddress = isset($dataObject["gaddress"]) ? $dataObject["gaddress"] : '';
    $gcity = isset($dataObject["gcity"]) ? $dataObject["gcity"] : '';
    $gzip = isset($dataObject["gzip"]) ? $dataObject["gzip"] : '';
    $relation = isset($dataObject["relation"]) ? $dataObject["relation"] : '';

    $sql = "SELECT * FROM teachers WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if(mysqli_num_rows($result) > 0){
        $query = "UPDATE teachers SET fname=?, lname=?, class=?, section=?, subject=?, gender=?, dob=?, phone=?, email=?, address=?, city=?, zip=?, state=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssssssss", $fname, $lname, $_class, $_section, $subject, $gender, $dob, $phone, $email, $address, $city, $zip, $state, $id);
      
        $query2 = "UPDATE teacher_guardian SET gname=?, gphone=?, gaddress=?, gcity=?, gzip=?, relation=? WHERE id=?";
        $stmt2 = mysqli_prepare($conn, $query2);
        mysqli_stmt_bind_param($stmt2, "sssssss", $guardian, $gphone, $gaddress, $gcity, $gzip, $relation, $id);
     

        $query3 = "UPDATE users SET email=? WHERE id=?";
        $stmt3 = mysqli_prepare($conn, $query3);
        mysqli_stmt_bind_param($stmt3, "ss", $email, $id);
        

        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_execute($stmt2) && mysqli_stmt_execute($stmt3);

        // Optional image update on edit (file or base64 captured)
        if ($ok) {
            $updatedImage = false;
            $newImageName = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $filename = $_FILES['image']['name'];
                $tempname = $_FILES['image']['tmp_name'];
                $fileExtension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                $allowedExtensions = ['png', 'jpeg', 'jpg'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newImageName = $id . time() . "." . $fileExtension;
                    $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "teacherUploads" . DIRECTORY_SEPARATOR . $newImageName;
                    if (!is_dir(dirname($folder))) { mkdir(dirname($folder), 0755, true); }
                    if (move_uploaded_file($tempname, $folder)) { $updatedImage = true; }
                }
            } elseif (isset($_POST['capturedImageData']) && !empty($_POST['capturedImageData'])) {
                $imageData = $_POST['capturedImageData'];
                if (strpos($imageData, 'data:image/') === 0) {
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                }
                $decoded = base64_decode($imageData);
                if ($decoded !== false) {
                    $newImageName = $id . time() . ".jpg";
                    $folder = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "teacherUploads" . DIRECTORY_SEPARATOR . $newImageName;
                    if (!is_dir(dirname($folder))) { mkdir(dirname($folder), 0755, true); }
                    if (file_put_contents($folder, $decoded)) { $updatedImage = true; }
                }
            }

            if ($updatedImage && $newImageName) {
                // delete previous teacher image if exists
                $prev = mysqli_prepare($conn, "SELECT image FROM teachers WHERE id=?");
                mysqli_stmt_bind_param($prev, "s", $id);
                mysqli_stmt_execute($prev);
                $resPrev = mysqli_stmt_get_result($prev);
                if ($resPrev && mysqli_num_rows($resPrev) > 0) {
                    $rowPrev = mysqli_fetch_assoc($resPrev);
                    if (!empty($rowPrev['image'])) {
                        $prevPath = __DIR__ . DIRECTORY_SEPARATOR . ".." . DIRECTORY_SEPARATOR . "teacherUploads" . DIRECTORY_SEPARATOR . $rowPrev['image'];
                        if (file_exists($prevPath)) { @unlink($prevPath); }
                    }
                }
                mysqli_stmt_close($prev);

                $u = mysqli_prepare($conn, "UPDATE teachers SET image=? WHERE id=?");
                mysqli_stmt_bind_param($u, "ss", $newImageName, $id);
                mysqli_stmt_execute($u);
                mysqli_stmt_close($u);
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

    mysqli_close($conn);

} else {
    echo "something went wrong!";
}
?>
