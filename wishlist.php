<?php
include 'connect.php';

$name = $_POST['name'];
$item = $_POST['item'];

$sql = "INSERT INTO wishlist (customer_name, item_name)
        VALUES ('$name', '$item')";

if (mysqli_query($conn, $sql)) {
  echo "<script>alert('💖 Added to Wishlist!'); window.location.href='index.html';</script>";
} else {
  echo "Error: " . mysqli_error($conn);
}
?>
