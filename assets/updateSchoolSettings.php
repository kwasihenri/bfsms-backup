<?php
include('config.php');
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolId = $_SESSION['school_id'];
    
    // Get form data
    $schoolName = mysqli_real_escape_string($conn, $_POST['school_name'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    
    // Validate required fields
    if (empty($schoolName)) {
        $response['message'] = 'School name is required';
        echo json_encode($response);
        exit;
    }
    
    try {
        // Update school information
        $query = "UPDATE schools SET 
                    name = ?,
                    address = ?,
                    phone = ?,
                    email = ?
                  WHERE id = ?";
        
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssi", $schoolName, $address, $phone, $email, $schoolId);
        
        if (mysqli_stmt_execute($stmt)) {
            $response = [
                'status' => 'success',
                'message' => 'School settings updated successfully',
                'data' => [
                    'name' => $schoolName,
                    'address' => $address,
                    'phone' => $phone,
                    'email' => $email
                ]
            ];
        } else {
            $response['message'] = 'Failed to update school settings: ' . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt);
    } catch (Exception $e) {
        $response['message'] = 'Error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
mysqli_close($conn);
?>

