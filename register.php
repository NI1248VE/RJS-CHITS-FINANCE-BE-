<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
        $response['status'] = 'error';
        $response['message'] = 'All fields are required';
    } else {
        // Check if user exists
        $checkQuery = "SELECT id FROM users WHERE email = '$email' OR phone = '$phone'";
        $checkResult = mysqli_query($conn, $checkQuery);

        if (mysqli_num_rows($checkResult) > 0) {
            $response['status'] = 'error';
            $response['message'] = 'User already exists with this email or phone';
        } else {
            // Hash password
            // For simplicity in this demo, we might use plain text or simple hash, 
            // but password_hash() is best practice.
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insertQuery = "INSERT INTO users (full_name, email, phone, password) VALUES ('$full_name', '$email', '$phone', '$hashed_password')";
            
            if (mysqli_query($conn, $insertQuery)) {
                $user_id = mysqli_insert_id($conn);
                $response['status'] = 'success';
                $response['message'] = 'Registration successful';
                $response['user_id'] = $user_id;
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Registration failed: ' . mysqli_error($conn);
            }
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
