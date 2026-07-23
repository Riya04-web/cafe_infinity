<?php
require "db.php";

$name = $_POST['name'];
$review = $_POST['review'];

$sql = "INSERT INTO reviews (name,review)
        VALUES ('$name','$review')";

if(mysqli_query($conn,$sql)){
    echo "Review Submitted!";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>


