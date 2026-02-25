<?php
require 'vendor1/autoload.php'; // Razorpay SDK
require 'vendor1/autoload.php';  // Composer for PHPMailer, Dompdf, etc.

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

$keyId = 'rzp_test_TcUhBzuC9yA8ew'; // Your Razorpay Key ID
$keySecret = 'pJl1eRGmdNbQWzux6HzBGoaX'; // Your Razorpay Key Secret

$api = new Api($keyId, $keySecret);

// Connect to database
$conn = new mysqli("localhost", "root", "", "hms");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if (!empty($_POST['razorpay_payment_id'])) {
    try {
        // Verify Razorpay signature
        $attributes = [
            'razorpay_order_id' => $_POST['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        ];
        $api->utility->verifyPaymentSignature($attributes);

        // Capture posted data
        $name = $_POST['name'];
        $email = $_POST['email'];
        $amount = $_POST['amount']; // Amount in paisa
        $payment_id = $_POST['razorpay_payment_id'];
        $order_id = $_POST['razorpay_order_id'];
        $status = 'Success';
        $created_at = date("Y-m-d H:i:s");

        // Save payment info to DB
        $stmt = $conn->prepare("INSERT INTO payments (name, email, amount, payment_id, order_id, payment_status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssissss", $name, $email, $amount, $payment_id, $order_id, $status, $created_at);
        $stmt->execute();
        $stmt->close();

        // Show success and invoice
        echo "<h2 class='success-message'>Payment Successful</h2>";
        echo "
        <div class='invoice-wrapper'>
            <h3>Payment Invoice</h3>
            <div class='invoice-detail'>
                <p><strong>Name:</strong> $name</p>
                <p><strong>Email:</strong> $email</p>
                <p><strong>Amount Paid:</strong> ₹" . number_format($amount) . "</p>
                <p><strong>Payment ID:</strong> $payment_id</p>
                <p><strong>Order ID:</strong> $order_id</p>
                <p><strong>Status:</strong> $status</p>
                <p><strong>Date:</strong> $created_at</p>
            </div>
            <div class='button-wrapper'>
                <a href='send_invoice.php?payment_id=$payment_id' class='btn btn-primary'>Send Email</a>
                <a href='index.php' class='btn btn-primary'>Home Page</a>
            </div>
        </div>";

    } catch (SignatureVerificationError $e) {
        echo "<div class='error-message'>Signature Verification Failed: " . $e->getMessage() . "</div>";
    }
} else {
    echo "Payment failed or canceled.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <style>
        body {
            font-family: 'Verdana', sans-serif;
            background-color: #f0f4f8;
            color: #2c3e50;
            margin: 0;
            padding: 20px;
        }

        .success-message {
            color:rgba(72, 132, 129, 0.9);
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-top: 50px;
        }

        .error-message {
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }

        h3 {
            font-size: 22px;
            color: #34495e;
            margin-top: 30px;
            border-bottom: 3px solid rgba(115, 184, 181, 0.9);
            padding-bottom: 10px;
            text-align: center;
        }

        .invoice-wrapper {
            width: 50%;
            margin: 40px auto;
            background-color: #ffffff;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 20px;
        }

        .invoice-detail {
            font-size: 16px;
            color: #34495e;
            padding: 15px;
            border-bottom: 2px solid #ecf0f1;
            margin-bottom: 20px;
        }

        .invoice-detail p {
            margin: 8px 0;
        }

        .btn-primary {
            background-color: rgba(115, 184, 181, 0.9);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            width: 220px;
            margin: 10px;
            text-align: center;
            font-size: 18px;
        }

        .btn-primary:hover {
            background-color: rgba(115, 184, 181, 0.9);
        }

        .button-wrapper {
            display: flex;
            justify-content: center;
            gap: 20px; /* Space between the buttons */
        }

        table {
            margin: 0 auto;
        }
    </style>
</head>
<body>
</body>
</html>
