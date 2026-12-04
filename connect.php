<?php
mysqli_report(MYSQLI_REPORT_OFF);
$connect = mysqli_connect("localhost","root","","pharmacy_db");
if (!$connect) {
    die("Connection failed" . mysqli_connect_error());
}
?>