<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    if (empty($user_id) || empty($name) || empty($amount)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID, Name and Amount are required';
    } else {
        $query = "INSERT INTO chits (user_id, name, amount, status) VALUES ('$user_id', '$name', '$amount', '$status')";
        
        if (mysqli_query($conn, $query)) {
            $response['status'] = 'success';
            $response['message'] = 'Chit added successfully';
            $response['id'] = mysqli_insert_id($conn);
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to add chit: ' . mysqli_error($conn);
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
