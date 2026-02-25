<?php
require 'vendor1/autoload.php';
use Razorpay\Api\Api;

$keyId = 'rzp_test_ryeJc6zKaUgWHS';
$keySecret = 'yJsoWVTBfeyxC6zp0ZtmGA4v';

$api = new Api($keyId, $keySecret);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = $_POST['amount'] * 100; // convert to paise

    $order = $api->order->create([
        'receipt' => uniqid(),
        'amount' => $amount,
        'currency' => 'INR',
    ]);

    echo json_encode($order);
}
?>
