<?php
require 'vendor1/autoload.php'; // PHPMailer via Composer (optional)
require_once('tcpdf/tcpdf.php'); // TCPDF for PDF generation
include('include/config.php'); // DB connection

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'smtp/phpmailer/src/Exception.php';
require 'smtp/phpmailer/src/PHPMailer.php';
require 'smtp/phpmailer/src/SMTP.php';

// Validate payment_id
if (empty($_GET['payment_id'])) {
    die('Error: payment_id is required.');
}

$paymentId = $_GET['payment_id'];

// Fetch payment info
$stmt = $con->prepare("SELECT name, email, amount, payment_id, order_id, payment_status, created_at FROM payments WHERE payment_id = ? LIMIT 1");
$stmt->bind_param("s", $paymentId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    die("No payment found with ID $paymentId");
}
$payment = $result->fetch_assoc();
$stmt->close();

// HTML Invoice
$invoiceHtml = "
<h2 style='text-align:center;'>Payment Invoice</h2>
<table border='1' cellpadding='10' cellspacing='0' style='width:100%;border-collapse:collapse;'>
  <tr><th>Name</th><td>{$payment['name']}</td></tr>
  <tr><th>Email</th><td>{$payment['email']}</td></tr>
  <tr><th>Amount Paid</th><td> " . number_format($payment['amount']) . "</td></tr>
  <tr><th>Payment ID</th><td>{$payment['payment_id']}</td></tr>
  <tr><th>Order ID</th><td>{$payment['order_id']}</td></tr>
  <tr><th>Status</th><td>{$payment['payment_status']}</td></tr>
  <tr><th>Date</th><td>{$payment['created_at']}</td></tr>
</table>";

// Generate PDF with TCPDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->writeHTML($invoiceHtml, true, false, true, false, '');
$pdfData = $pdf->Output('', 'S'); // Generate PDF in memory

// SMTP settings
$smtpHost = 'smtp.gmail.com';
$smtpUsername = 'dharmisonani5@gmail.com'; // Your Gmail
$smtpPassword = 'oofk lyvg mmfh qydu';      // Gmail App Password
$smtpPort = 587;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $smtpHost;
    $mail->SMTPAuth = true;
    $mail->Username = $smtpUsername;
    $mail->Password = $smtpPassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $smtpPort;

    $mail->setFrom('no-reply@myclinic.com', 'My Clinic');
    $mail->addAddress($payment['email'], $payment['name']);

    $mail->isHTML(true);
    $mail->Subject = 'Your Appointment Invoice';
    $mail->Body = "Dear {$payment['name']},<br><br>Attached is your payment invoice.<br><br>Thank you.";

    // Attach PDF
    $mail->addStringAttachment($pdfData, 'Invoice.pdf');

    $mail->send();
    $sent = true;
} catch (Exception $e) {
    $sent = false;
    $error = $mail->ErrorInfo;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Send Invoice PDF</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Global styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            margin-top: 40px;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 30px;
        }

        .alert {
            font-size: 16px;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 16px;
        }

        table th, table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #f1f1f1;
            color: #333;
        }

        .btn-primary {
            background-color: rgba(115, 184, 181, 0.9);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            font-size: 16px;
            text-align: center;
        }

        .btn-primary:hover {
            background-color: rgba(115, 184, 181, 0.9);
        }

        .invoice-wrapper {
            margin-top: 30px;
        }

        .invoice-wrapper a {
            margin-top: 20px;
            display: block;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Invoice Email Status</h2>
    <?php if ($sent): ?>
        <div class="alert alert-success">PDF Invoice emailed successfully to <strong><?= htmlentities($payment['email']) ?></strong>.</div>
    <?php else: ?>
        <div class="alert alert-danger">Failed to send email: <?= htmlentities($error) ?></div>
    <?php endif; ?>

    <div class="invoice-wrapper">
        <?= $invoiceHtml ?>
    </div>
    <br>
    <a href="dashboard.php" class="btn btn-primary">Back to Home</a>
</div>

</body>
</html>
