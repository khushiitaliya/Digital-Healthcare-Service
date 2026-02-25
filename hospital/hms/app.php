<?php
session_start();
require 'vendor1/autoload.php';
include('include/config.php');

use Razorpay\Api\Api;

$keyId = 'rzp_test_TcUhBzuC9yA8ew';
$keySecret = 'pJl1eRGmdNbQWzux6HzBGoaX';

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit();
}

// Fetch latest appointment for current user
$sql = mysqli_query($con, "SELECT consultancyFees FROM appointment WHERE userId = '" . $_SESSION['id'] . "' ORDER BY id DESC LIMIT 1");
$row = mysqli_fetch_array($sql);
$docFees = $row ? $row['consultancyFees'] : 500;

$amount = $docFees * 100; // Razorpay amount in paise

$api = new Api($keyId, $keySecret);
$order = $api->order->create([
    'receipt' => uniqid(),
    'amount' => $amount,
    'currency' => 'INR'
]);
$orderId = $order['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General Body Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            color: #333;
            margin: 300px;
            margin-top: 100px;
            padding: 0px;
        }

        /* Container Styling */
        .container {
            margin-top: 50px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        /* Heading */
        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: rgba(89, 147, 144, 0.9);
            font-size: 30px;
        }

        /* Form Label Styling */
        .form-label {
            font-size: 16px;
            font-weight: bold;
            color: #555;
        }

        /* Form Input Styling */
        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .form-control:focus {
            border-color: rgba(95, 159, 156, 0.9);
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
        }

        /* Button Styling */
        .btn-primary {
            background-color: rgba(115, 184, 181, 0.9);
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 18px;
            text-align: center;
            width: 100%;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: rgba(98, 160, 157, 0.9);
        }

        /* Small screen responsiveness */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h2 {
                font-size: 24px;
            }
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Payment</h2>
    <form id="paymentForm">
        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input type="text" class="form-control" name="name" id="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" id="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Consultancy Fee (INR):</label>
            <input type="text" class="form-control" value="<?= $docFees ?>" readonly>
        </div>
        <input type="hidden" id="amount" value="<?= $docFees ?>">
        <button type="button" class="btn btn-primary" onclick="startPayment()">Pay with Razorpay</button>
    </form>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function startPayment() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const amount = document.getElementById("amount").value;

    if (!name || !email) {
        alert("Please fill in all required fields.");
        return;
    }

    const options = {
        key: "<?= $keyId ?>",
        amount: amount * 100,
        currency: "INR",
        name: "My Clinic",
        description: "Doctor Appointment",
        order_id: "<?= $orderId ?>",
        handler: function (response) {
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "verify.php";

            const fields = {
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id: response.razorpay_order_id,
                razorpay_signature: response.razorpay_signature,
                name: name,
                email: email,
                amount: amount
            };

            for (let key in fields) {
                const input = document.createElement("input");
                input.type = "hidden";
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        },
        prefill: {
            name: name,
            email: email
        },
        theme: {
            color: "#007bff"
        }
    };

    const rzp = new Razorpay(options);
    rzp.open();
}
</script>

</body>
</html>
