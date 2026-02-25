<?php
session_start();
include('include/config.php');
require 'PHPMailer/PHPMailerAutoload.php'; // Ensure this is included

if(strlen($_SESSION['id'])==0){
    header('location:logout.php');
} else {
    if(isset($_POST['submit'])){
        $appointmentId = $_POST['appointmentId'];
        $prescription = $_POST['prescription'];

        // Store in DB (optional)
        mysqli_query($con,"UPDATE appointment SET prescription='".mysqli_real_escape_string($con, $prescription)."' WHERE id='$appointmentId'");

        // Fetch patient email
        $query = mysqli_query($con, "SELECT users.email, users.fullName FROM appointment JOIN users ON users.id=appointment.userId WHERE appointment.id='$appointmentId'");
        $data = mysqli_fetch_assoc($query);
        $patientEmail = $data['email'];
        $patientName = $data['fullName'];

        // Send email using PHPMailer
        $mail = new PHPMailer;
        $mail->isSMTP();
        $mail->Host = 'smtp.yourhost.com'; // e.g., smtp.gmail.com
        $mail->SMTPAuth = true;
        $mail->Username = 'your-email@example.com';
        $mail->Password = 'your-email-password';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('your-email@example.com', 'Hospital System');
        $mail->addAddress($patientEmail, $patientName);
        $mail->isHTML(true);

        $mail->Subject = 'Your Prescription';
        $mail->Body    = "<p>Dear $patientName,</p><p>Your doctor has sent you the following prescription:</p><p><strong>$prescription</strong></p><p>Best regards,<br>Hospital Team</p>";

        if(!$mail->send()) {
            $_SESSION['msg'] = 'Prescription could not be sent. Mailer Error: ' . $mail->ErrorInfo;
        } else {
            $_SESSION['msg'] = 'Prescription sent successfully to patient email.';
        }

        header("location:appointment-history.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Prescription</title>
    <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2>Send Prescription</h2>
    <form method="post">
        <div class="form-group">
            <label>Prescription</label>
            <textarea name="prescription" class="form-control" rows="6" required></textarea>
        </div>
        <input type="hidden" name="appointmentId" value="<?php echo $_GET['id']; ?>">
        <button type="submit" name="submit" class="btn btn-primary">Send to Patient</button>
    </form>
</div>
</body>
</html>