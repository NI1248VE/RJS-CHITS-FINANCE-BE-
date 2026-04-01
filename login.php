<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? ''; // Can be email or phone
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $response['status'] = 'error';
        $response['message'] = 'Email/Phone and Password are required';
    } else {
        // Allow login by email or phone
        $query = "SELECT id, full_name, password, role FROM users WHERE email = '$email' OR phone = '$email'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $hashed_password = $row['password'];

            if (password_verify($password, $hashed_password)) {
                $response['status'] = 'success';
                $response['message'] = 'Login successful';
                $response['user_id'] = $row['id'];
                $response['full_name'] = $row['full_name'];
                $response['role'] = $row['role']; // Return the role
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Invalid password';
            }
        } else {
            $response['status'] = 'error';
            $response['message'] = 'User not found';
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
