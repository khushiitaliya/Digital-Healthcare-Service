<?php
include 'include/config.php';
require('connect.php');
require_once('tcpdf/tcpdf.php'); // Include TCPDF library

// Get order details using the order_id from the URL
$order_id = $_GET['order_id'];
$stmt = $con->prepare("SELECT * FROM payments WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$paymentResult = $stmt->get_result()->fetch_assoc();

// Fetch appointment details (replace with actual appointment data)
$stmt = $con->prepare("SELECT * FROM appointments WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$appointmentResult = $stmt->get_result()->fetch_assoc();

// Create PDF instance
$pdf = new TCPDF();
$pdf->AddPage();

// Set document title and font
$pdf->SetTitle('Invoice');
$pdf->SetFont('helvetica', '', 12);

// Add content to the invoice
$pdf->Cell(0, 10, 'Appointment Invoice', 0, 1, 'C');
$pdf->Cell(0, 10, '-----------------------------------------', 0, 1, 'C');
$pdf->Cell(100, 10, 'Patient Name: ' . $appointmentResult['patient_name'], 0, 1);
$pdf->Cell(100, 10, 'Doctor: ' . $appointmentResult['doctor_name'], 0, 1);
$pdf->Cell(100, 10, 'Specialization: ' . $appointmentResult['specialization'], 0, 1);
$pdf->Cell(100, 10, 'Appointment Date: ' . $appointmentResult['appointment_date'], 0, 1);

// Payment Details
$pdf->Cell(100, 10, 'Payment ID: ' . $paymentResult['payment_id'], 0, 1);
$pdf->Cell(100, 10, 'Amount Paid: ' . ($paymentResult['amount'] / 100) . ' INR', 0, 1);
$pdf->Cell(100, 10, 'Payment Status: ' . $paymentResult['status'], 0, 1);
$pdf->Cell(100, 10, 'Payment Date: ' . date('Y-m-d H:i:s', strtotime($paymentResult['payment_date'])), 0, 1);

// Footer
$pdf->Cell(0, 10, '-----------------------------------------', 0, 1, 'C');
$pdf->Cell(0, 10, 'Thank you for using our service!', 0, 1, 'C');

// Output PDF as download or save
$pdf->Output('invoice.pdf', 'I');  // This will open the PDF in the browser
?>
