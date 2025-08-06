<?php
$servername = "localhost";
$username = "yadavrtp_Data";
$password = "yadavrtp_Data";
$dbname = "yadavrtp_Data";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>