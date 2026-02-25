<?php
include('include/config.php');

if (isset($_POST['doctor_id']) && isset($_POST['date'])) {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $dayOfWeek = date('l', strtotime($date)); // e.g., 'Monday'

    // Fetch doctor's availability for that day
    $availabilityQuery = mysqli_query($con, "SELECT start_time, end_time FROM doctor_availability WHERE doctor_id='$doctor_id' AND day_of_week='$dayOfWeek'");
    
    if (mysqli_num_rows($availabilityQuery) > 0) {
        $row = mysqli_fetch_assoc($availabilityQuery);
        $start = strtotime($row['start_time']);
        $end = strtotime($row['end_time']);
        $interval = 30 * 60; // 30 minutes in seconds

        // Get already booked time slots for that doctor and date
        $bookedQuery = mysqli_query($con, "SELECT appointmentTime FROM appointment WHERE doctorId='$doctor_id' AND appointmentDate='$date'");
        $booked = [];
        while ($b = mysqli_fetch_assoc($bookedQuery)) {
            $booked[] = $b['appointmentTime'];
        }

        while ($start < $end) {
            $timeSlot = date('h:i A', $start);
            if (!in_array($timeSlot, $booked)) {
                echo "<option value='$timeSlot'>$timeSlot</option>";
            }
            $start += $interval;
        }
    } else {
        echo "<option value=''>Doctor not available on selected day</option>";
    }
}
?>