<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
include 'connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Café Infinity | Admin Dashboard</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f9f4ef;
        margin: 0;
        padding: 0;
    }
    header {
        background: #4B2E05;
        color: #fff;
        text-align: center;
        padding: 20px;
        font-size: 24px;
        font-weight: 600;
    }
    section {
        width: 90%;
        margin: 30px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        padding: 20px;
    }
    h2 {
        text-align: center;
        color: #4B2E05;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        padding: 10px;
        border: 1px solid #ccc;
        text-align: center;
    }
    th {
        background: #4B2E05;
        color: #fff;
    }
    tr:nth-child(even) {
        background: #f8f1e9;
    }
    a.logout {
        background: #E63946;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        text-decoration: none;
        float: right;
        margin-top: -40px;
        margin-right: 20px;
    }
</style>
</head>
<body>
<header>
    ☕ Café Infinity — Admin Dashboard
    <a class="logout" href="logout.php">🚪 Logout</a>
</header>

<!-- 🛒 ORDERS -->
<section>
    <h2>🛒 Orders</h2>
    <table>
        <tr><th>ID</th><th>Customer</th><th>Food</th><th>Qty</th><th>Address</th><th>Date</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0){
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['id']}</td><td>{$r['customer_name']}</td><td>{$r['food_item']}</td><td>{$r['quantity']}</td><td>{$r['address']}</td><td>{$r['order_date']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No Orders Found</td></tr>";
        }
        ?>
    </table>
</section>

<!-- 💖 WISHLIST -->
<section>
    <h2>💖 Wishlist</h2>
    <table>
        <tr><th>ID</th><th>Customer</th><th>Item</th><th>Added On</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM wishlist ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0){
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['id']}</td><td>{$r['customer_name']}</td><td>{$r['item_name']}</td><td>{$r['added_on']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Wishlist Items Found</td></tr>";
        }
        ?>
    </table>
</section>

<!-- 💬 REVIEWS -->
<section>
    <h2>💬 Reviews</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Review</th><th>Date</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0){
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['review']}</td><td>{$r['review_date']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No Reviews Found</td></tr>";
        }
        ?>
    </table>
</section>

<!-- 📅 BOOKINGS -->
<section>
    <h2>📅 Bookings</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Date</th><th>Time</th><th>People</th><th>Booked On</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0){
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['email']}</td><td>{$r['date']}</td><td>{$r['time']}</td><td>{$r['people']}</td><td>{$r['booked_on']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No Bookings Found</td></tr>";
        }
        ?>
    </table>
</section>

<!-- 🎁 GIFT CARDS -->
<section>
    <h2>🎁 Gift Cards</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Amount</th><th>Message</th><th>Sent On</th></tr>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM gift_cards ORDER BY id DESC");
        if(mysqli_num_rows($res) > 0){
            while($r = mysqli_fetch_assoc($res)) {
                echo "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['email']}</td><td>{$r['amount']}</td><td>{$r['message']}</td><td>{$r['sent_on']}</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No Gift Cards Found</td></tr>";
        }
        ?>
    </table>
</section>

</body>
</html>
