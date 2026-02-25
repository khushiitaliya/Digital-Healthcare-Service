<?php
$keyId = 'rzp_test_TcUhBzuC9yA8ew';
$keySecret = 'pJl1eRGmdNbQWzux6HzBGoaX';
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'hms';

$con = new mysqli($host, $username, $password, $dbname);
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
