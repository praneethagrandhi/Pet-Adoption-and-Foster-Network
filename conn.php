<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "paw_network");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

