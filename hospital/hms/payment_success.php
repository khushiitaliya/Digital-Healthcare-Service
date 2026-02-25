<?php
session_start();
include('include/config.php');

$payment_id = $_POST['payment_id'];
$upi_id = $_POST['upi_id'];
$userId = $_SESSION['id'];

$query = "UPDATE appointment SET paymentStatus='Paid', upiTransactionId='$payment_id', upiId='$upi_id' WHERE userId='$userId' ORDER BY id DESC LIMIT 1";
mysqli_query($con, $query);
?>
