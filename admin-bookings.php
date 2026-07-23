<?php
require "db.php";

// Fetch all bookings
$confirmed_query = "SELECT * FROM bookings WHERE status='confirmed' ORDER BY created_at DESC";
$waiting_query = "SELECT * FROM bookings WHERE status='waiting' ORDER BY created_at DESC";

$confirmed_result = mysqli_query($conn, $confirmed_query);
$waiting_result = mysqli_query($conn, $waiting_query);

// Count bookings
$count_confirmed = mysqli_num_rows($confirmed_result);
$count_waiting = mysqli_num_rows($waiting_result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Cafe Infinity</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f0f0f0;
            margin: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .stats {
            background: yellow;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid black;
        }
        .stats h2 {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 30px;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            text-align: left;
        }
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .section-title {
            background: orange;
            padding: 10px;
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
        }
        .back-btn {
            background: blue;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            margin: 20px 0;
        }
        .no-data {
            padding: 20px;
            text-align: center;
            background: #ffcccc;
            border: 2px dashed red;
        }
    </style>
</head>
<body>
    <h1>🍕 Cafe Infinity - Admin Panel 🍕</h1>
    
    <div class="stats">
        <h2>�� Booking Stats</h2>
        <p><b>Total Confirmed:</b> <?php echo $count_confirmed; ?> / 20</p>
        <p><b>Waiting List:</b> <?php echo $count_waiting; ?></p>
        <p><b>Total:</b> <?php echo $count_confirmed + $count_waiting; ?></p>
    </div>

    <div class="section-title">✅ Confirmed Bookings</div>
    <?php if ($count_confirmed > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>People</th>
                <th>Booked On</th>
            </tr>
            <?php 
            mysqli_data_seek($confirmed_result, 0);
            while ($row = mysqli_fetch_assoc($confirmed_result)): 
            ?>
                <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['booking_date']; ?></td>
                    <td><?php echo $row['booking_time']; ?></td>
                    <td><?php echo $row['people']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="no-data">No bookings yet!</div>
    <?php endif; ?>

    <div class="section-title">⏳ Waiting List</div>
    <?php if ($count_waiting > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Time</th>
                <th>People</th>
                <th>Added On</th>
            </tr>
            <?php 
            mysqli_data_seek($waiting_result, 0);
            while ($row = mysqli_fetch_assoc($waiting_result)): 
            ?>
                <tr>
                    <td>#WL<?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['booking_date']; ?></td>
                    <td><?php echo $row['booking_time']; ?></td>
                    <td><?php echo $row['people']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="no-data">No one in waiting list</div>
    <?php endif; ?>

    <center>
        <a href="index.php" class="back-btn">Back to Home</a>
    </center>
</body>
</html>
