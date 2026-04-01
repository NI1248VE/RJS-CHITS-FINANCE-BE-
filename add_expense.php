<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';
    $title = $_POST['title'] ?? ''; // or category
    $amount = $_POST['amount'] ?? '';
    $date = $_POST['date'] ?? date('Y-m-d');
    $category = $_POST['category'] ?? 'General';

    if (empty($user_id) || empty($amount)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID and Amount are required';
    } else {
        // Add to expenses table
        $query = "INSERT INTO expenses (user_id, title, amount, date, category) VALUES ('$user_id', '$title', '$amount', '$date', '$category')";
        
        if (mysqli_query($conn, $query)) {
            // Also add to transactions table as a debit to reflect in balance
            $transQuery = "INSERT INTO transactions (user_id, type, amount, description, date) VALUES ('$user_id', 'debit', '$amount', '$title', '$date')";
            mysqli_query($conn, $transQuery);

            $response['status'] = 'success';
            $response['message'] = 'Expense added successfully';
        } else {
            $response['status'] = 'error';
            $response['message'] = 'Failed to add expense: ' . mysqli_error($conn);
        }
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
