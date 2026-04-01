<?php
include 'config.php';

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'] ?? '';

    if (empty($user_id)) {
        $response['status'] = 'error';
        $response['message'] = 'User ID is required';
    } else {
        // Calculate Income
        $incomeQuery = "SELECT SUM(amount) as total FROM transactions WHERE user_id = '$user_id' AND type = 'credit'";
        $incomeResult = mysqli_query($conn, $incomeQuery);
        $incomeRow = mysqli_fetch_assoc($incomeResult);
        $income = $incomeRow['total'] ? $incomeRow['total'] : 0;

        // Calculate Expense
        $expenseQuery = "SELECT SUM(amount) as total FROM transactions WHERE user_id = '$user_id' AND type = 'debit'";
        $expenseResult = mysqli_query($conn, $expenseQuery);
        $expenseRow = mysqli_fetch_assoc($expenseResult);
        $expense = $expenseRow['total'] ? $expenseRow['total'] : 0;

        // Calculate Total Balance (Income - Expense)
        // Or if there is a specific 'initial balance', that should be considered.
        // For now, Balance = Income - Expense.
        $total_balance = $income - $expense;

        // Get Recent Activity (Last 5 transactions)
        $recentParams = array();
        $recentQuery = "SELECT * FROM transactions WHERE user_id = '$user_id' ORDER BY date DESC LIMIT 5";
        $recentResult = mysqli_query($conn, $recentQuery);
        
        while ($row = mysqli_fetch_assoc($recentResult)) {
            $recentParams[] = $row;
        }

        $response['status'] = 'success';
        $response['total_balance'] = $total_balance;
        $response['income'] = $income;
        $response['expense'] = $expense;
        $response['recent_activity'] = $recentParams;
    }
} else {
    $response['status'] = 'error';
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
?>
