<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $bank_name = $_POST['bank_name'] ?? '';
    $account_number = $_POST['account_number'] ?? '';
    $ifsc_code = $_POST['ifsc_code'] ?? '';
    // Optional password update
    $password = $_POST['password'] ?? '';

    if (empty($user_id)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID is required';
    } else {
        $updateFields = "full_name = '$full_name', email = '$email', phone = '$phone', bank_name = '$bank_name', account_number = '$account_number', ifsc_code = '$ifsc_code'";
        
        if (!empty($password)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $updateFields .= ", password = '$hashed_password'";
        }

        $updateQuery = "UPDATE users SET $updateFields WHERE id = '$user_id'";
        
        if (mysqli_query($conn, $updateQuery)) {
            $response['status'] = 'success';
            $response['message'] = 'Profile updated successfully';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Update failed: ' . mysqli_error($conn);
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
