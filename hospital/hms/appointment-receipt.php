<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointment Receipt</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 30px;
    }

    .receipt-box {
        background: #ffffff;
        max-width: 800px;
        margin: auto;
        padding: 40px;
        border: 1px solid #e1e1e1;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    }

    h2.text-center {
        color: #2c3e50;
        font-weight: 600;
        margin-bottom: 30px;
        text-align: center;
    }

    p {
        font-size: 16px;
        line-height: 1.6;
        color: #333;
        margin-bottom: 15px;
    }

    strong {
        color: #000;
    }

    hr {
        border-top: 1px solid #ccc;
        margin: 20px 0;
    }

    .print-btn {
        text-align: center;
        margin-top: 30px;
    }

    .print-btn button {
        background-color: rgba(102, 159, 156, 0.9);
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        padding: 12px 35px;
        transition: background-color 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
    }

    .print-btn button:hover {
        background-color: #0056b3;
    }

    @media print {
        .print-btn {
            display: none;
        }

        body {
            background: white;
        }

        .receipt-box {
            box-shadow: none;
            border: none;
        }
    }
</style>
<style>
    .center-button-container {
        text-align: center;
        margin-top: 20px;
    }

    .payment-button {
        background-color: #4CAF50;
        border: none;
        color: white;
        padding: 10px 24px;
        font-size: 16px;
        cursor: pointer;
        border-radius: 12px;
        transition: background-color 0.3s ease;
    }

    .payment-button:hover {
        background-color: #45a049;
    }
</style>

    <!-- <script>
        function printReceipt() {
            window.print();
        }
    </script> -->
</head>
<body>
    <div class="receipt-box">
        <h2 class="text-center">Appointment Receipt</h2>
        <hr>

        <?php
        $sql = mysqli_query($con, "SELECT doctors.doctorName AS docname, appointment.*
            FROM appointment
            JOIN doctors ON doctors.id = appointment.doctorId
            WHERE appointment.userId = '" . $_SESSION['id'] . "'
            ORDER BY appointment.id DESC LIMIT 1");

        if ($row = mysqli_fetch_array($sql)) {
            $query1 = mysqli_query($con, "SELECT fullName FROM users WHERE id = '" . $_SESSION['id'] . "'");
            $user = mysqli_fetch_array($query1);

            // Set default payment status as Pending
            $paymentStatus = "Pending";
        ?>
            <p><strong>Patient Name:</strong> <?php echo htmlentities($user['fullName']); ?></p>
            <p><strong>Doctor Name:</strong> <?php echo htmlentities($row['docname']); ?></p>
            <p><strong>Specialization:</strong> <?php echo htmlentities($row['doctorSpecialization']); ?></p>
            <p><strong>Consultancy Fee:</strong> ₹<?php echo htmlentities($row['consultancyFees']); ?></p>
            <p><strong>Appointment Date & Time:</strong> <?php echo htmlentities($row['appointmentDate'] . ' / ' . $row['appointmentTime']); ?></p>
            <p><strong>Booking Date:</strong> <?php echo htmlentities($row['postingDate']); ?></p>
            <p><strong>Payment Status:</strong> <?php echo htmlentities($paymentStatus); ?></p>
        <?php
        } else {
            echo "<p>No appointment found.</p>";
        }
        ?>
    </div>

    <!-- <div class="print-btn">
        <button onclick="printReceipt()">Print Receipt</button>
    </div> -->
    <div class="center-button-container">
  <button class="payment-button" onclick="window.location.href='app.php'">
    Payment
  </button>
</div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
