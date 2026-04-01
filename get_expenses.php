<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';

    if (empty($user_id)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID is required';
    } else {
        $query = "SELECT * FROM expenses WHERE user_id = '$user_id' ORDER BY date DESC";
        $result = mysqli_query($conn, $query);

        $expenses = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $expenses[] = $row;
        }

        $response['status'] = 'success';
        $response['data'] = $expenses;
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
