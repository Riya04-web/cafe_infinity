<?php
require "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$amount = $_POST['amount'];
$message = $_POST['message'];

$sql = "INSERT INTO giftcards (recipient_name,recipient_email,amount,message)
        VALUES ('$name','$email','$amount','$message')";

if(mysqli_query($conn,$sql)){
    echo "Gift Card Sent Successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>


