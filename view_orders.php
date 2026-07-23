<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.html");
    exit;
}
include 'connect.php'; // connect to database

// delete order if delete button clicked
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM orders WHERE id=$id";
    mysqli_query($conn, $sql);
    header("Location: view_orders.php");
    exit;
}

// fetch all orders
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café Infinity | Admin Dashboard</title>
    <style>
        /* 🌿 General Styling */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f4ef;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: #4B2E05;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .container {
            width: 90%;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #4B2E05;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* 🧭 Navigation Buttons */
        .nav-buttons {
            text-align: center;
            margin-bottom: 30px;
        }

        .nav-buttons a {
            background: #4B2E05;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            margin: 5px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .nav-buttons a:hover {
            background: #6B3D09;
        }

        /* 📊 Orders Table */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: center;
        }

        th {
            background-color: #4B2E05;
            color: white;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background-color: #f8f1e9;
        }

        tr:hover {
            background-color: #f0e1d3;
            transition: 0.3s;
        }

        td a.delete-btn {
            color: #e63946;
            text-decoration: none;
            font-weight: 600;
        }

        td a.delete-btn:hover {
            color: #a4161a;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #555;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <header>☕ Café Infinity Admin Dashboard</header>

    <div class="container">
        <div class="nav-buttons">
            <a href="index.html">🏠 Back to Website</a>
            <a href="view_orders.php">🔄 Refresh</a>
            <a href="logout.php" style="background:#E63946; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">🚪 Logout</a>
        </div>

        <h2>📋 All Orders</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Food Item</th>
                <th>Quantity</th>
                <th>Address</th>
                <th>Order Date</th>
                <th>Action</th>
            </tr>

            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['customer_name']}</td>
                            <td>{$row['food_item']}</td>
                            <td>{$row['quantity']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['order_date']}</td>
                            <td><a class='delete-btn' href='view_orders.php?delete={$row['id']}'>Delete</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No orders placed yet 💤</td></tr>";
            }
            ?>
        </table>
    </div>

    <footer>© 2025 Café Infinity </footer>
</body>
</html>
