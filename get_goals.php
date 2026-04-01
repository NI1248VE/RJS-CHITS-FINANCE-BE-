<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';

    if (empty($user_id)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID is required';
    } else {
        $query = "SELECT * FROM goals WHERE user_id = '$user_id'";
        $result = mysqli_query($conn, $query);

        $goals = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $goals[] = $row;
        }

        $response['status'] = 'success';
        $response['data'] = $goals;
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
