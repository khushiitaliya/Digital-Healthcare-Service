<?php
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_TcUhBzuC9yA8ew";
$keySecret = "pJl1eRGmdNbQWzux6HzBGoaX";
$api = new Api($keyId, $keySecret);

session_start();
include('include/config.php');

$amount = $_POST['amount']; // e.g. 500
$appointment_id = $_POST['appointment_id'];

$order = $api->order->create(array(
    'receipt' => 'rcptid_' . rand(10000, 99999),
    'amount' => $amount * 100, // Amount in paise
    'currency' => 'INR'
));

$_SESSION['razorpay_order_id'] = $order['id'];
echo json_encode(['order_id' => $order['id']]);
?>
