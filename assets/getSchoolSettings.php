<?php
include('config.php');
header('Content-Type: application/json');

$response = ['status' => 'error', 'message' => 'Unknown error'];

if ($_SERVER['REQUEST_METHOD'] === 'GET' || $_SERVER['REQUEST_METHOD'] === 'POST') {
    $schoolId = $_SESSION['school_id'];
    
    try {
        $query = "SELECT * FROM schools WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $schoolId);
        
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                $response = [
                    'status' => 'success',
                    'data' => [
                        'id' => $row['id'],
                        'name' => $row['name'],
                        'address' => $row['address'] ?? '',
                        'phone' => $row['phone'] ?? '',
                        'email' => $row['email'] ?? '',
                        'logo' => $row['logo'] ?? '',
                        'created_at' => $row['created_at'] ?? ''
                    ]
                ];
            } else {
                $response['message'] = 'School not found';
            }
        } else {
            $response['message'] = 'Failed to fetch school settings: ' . mysqli_error($conn);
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

