<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Simple login (you can change username/password)
$admin_user = "admin";
$admin_pass = "12345";

if ($username === $admin_user && $password === $admin_pass) {
    $_SESSION['loggedin'] = true;
    header("Location: view_all.php");
    exit;
} else {
    echo "<h2 style='color:red; text-align:center; margin-top:100px;'>❌ Invalid Username or Password</h2>";
    echo "<p style='text-align:center;'><a href='login.html'>Go Back</a></p>";
}
?>
