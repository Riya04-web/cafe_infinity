<?php
$conn = mysqli_connect("localhost", "root", "", "mydatabase");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
