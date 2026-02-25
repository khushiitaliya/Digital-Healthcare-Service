<?php
session_start();
error_reporting(0);
include('include/config.php');

if (strlen($_SESSION['id']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_GET['cancel'])) {
        mysqli_query($con, "update appointment set userStatus='0' where id = '" . $_GET['id'] . "'");
        $_SESSION['msg'] = "Your appointment canceled !!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" ng-app="calcApp">
<head>
    <title>User | Appointment Receipt</title>
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.6.9/angular.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
        var app = angular.module("calcApp", []);
        app.controller("calcCntrl", function ($scope, $timeout) {
            $scope.amount = 50000; // in paise, i.e., ₹500
            $scope.paymentDone = false;
            $scope.fullName = "<?php
                $query1 = mysqli_query($con, "SELECT fullName FROM users WHERE id='" . $_SESSION['id'] . "'");
                $row1 = mysqli_fetch_array($query1);
                echo $row1['fullName'];
            ?>";

            $scope.payWithRazorpay = function () {
                var options = {
                    "key": "YOUR_RAZORPAY_KEY_ID",
                    "amount": $scope.amount,
                    "currency": "INR",
                    "name": "Doctor Appointment",
                    "description": "Appointment Payment",
                    "handler": function (response) {
                        $scope.$apply(function () {
                            $scope.paymentDone = true;
                            $scope.razorpay_payment_id = response.razorpay_payment_id;
                        });
                    },
                    "prefill": {
                        "name": $scope.fullName,
                        "email": "<?php echo $_SESSION['email']; ?>"
                    },
                    "theme": {
                        "color": "#528FF0"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            };
        });
    </script>
</head>
<body ng-controller="calcCntrl">

<div class="container">
    <h2>Appointment Receipt</h2>
    <p>Patient: {{ fullName }}</p>
    <p>Amount: ₹{{ amount / 100 }}</p>

    <button ng-click="payWithRazorpay()" class="btn btn-success">Pay with Razorpay</button>

    <div ng-show="paymentDone" style="margin-top: 20px;">
        <h4 style="color: green;">Payment Successful!</h4>
        <p><strong>Payment ID:</strong> {{ razorpay_payment_id }}</p>
    </div>
</div>

</body>
</html>
