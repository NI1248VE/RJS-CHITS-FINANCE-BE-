<?php
include "config.php";

$user_id = $_POST['user_id'];
$payment_id = $_POST['payment_id'];
$order_id = $_POST['order_id'];
$amount = $_POST['amount'];
$status = $_POST['status'];

$sql = "INSERT INTO payments (user_id, payment_id, order_id, amount, status)
        VALUES ('$user_id', '$payment_id', '$order_id', '$amount', '$status')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false]);
}
?>
