<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']);
    $people = mysqli_real_escape_string($conn, $_POST['people']);
    
    // Calculate payment (₹200 per person as booking advance)
    $payment_amount = $people * 200;
    
    // Count current confirmed bookings
    $count_query = "SELECT COUNT(*) as total FROM bookings WHERE status='confirmed'";
    $count_result = mysqli_query($conn, $count_query);
    $count_row = mysqli_fetch_assoc($count_result);
    $total_bookings = $count_row['total'];
    
    if ($total_bookings < 20) {
        // Confirm booking
        $status = 'confirmed';
        $sql = "INSERT INTO bookings (name, email, booking_date, booking_time, people, status, created_at) 
                VALUES ('$name', '$email', '$date', '$time', '$people', '$status', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $booking_id = mysqli_insert_id($conn);
            $message = "confirmed";
            $id = $booking_id;
        } else {
            $error = mysqli_error($conn);
        }
    } else {
        // Add to waiting list
        $status = 'waiting';
        $sql = "INSERT INTO bookings (name, email, booking_date, booking_time, people, status, created_at) 
                VALUES ('$name', '$email', '$date', '$time', '$people', '$status', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $waiting_id = mysqli_insert_id($conn);
            $message = "waiting";
            $id = $waiting_id;
        } else {
            $error = mysqli_error($conn);
        }
    }
}
?>
<html>
<head>
    <title>Booking Status</title>
    <style>
        body {
            font-family: Arial;
            background-color: #f0f0f0;
            padding: 20px;
        }
        .box {
            background: white;
            border: 3px solid black;
            padding: 30px;
            max-width: 600px;
            margin: 50px auto;
        }
        h1 {
            text-align: center;
            color: green;
        }
        .booking-id {
            background: yellow;
            padding: 15px;
            border: 2px dashed black;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
        }
        .info {
            background: #e0e0e0;
            padding: 15px;
            margin: 15px 0;
            border-left: 5px solid blue;
        }
        .payment {
            background: lightyellow;
            border: 3px solid orange;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .payment-amount {
            font-size: 40px;
            color: red;
            font-weight: bold;
            margin: 10px 0;
        }
        .pay-note {
            background: lightgreen;
            border: 2px solid green;
            padding: 15px;
            margin-top: 10px;
            font-weight: bold;
        }
        .waiting-box {
            background: #fff3cd;
            border: 3px solid orange;
            padding: 30px;
            max-width: 600px;
            margin: 50px auto;
        }
        .error-box {
            background: #ffcccc;
            border: 3px solid red;
            padding: 30px;
            max-width: 600px;
            margin: 50px auto;
        }
        .btn {
            background: blue;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<?php if (isset($error)): ?>
    <div class="error-box">
        <h1 style="color: red;">❌ Error!</h1>
        <p><b>Booking Failed:</b> <?php echo $error; ?></p>
        <div class="center">
            <a href="index.php#booking" class="btn">Try Again</a>
        </div>
    </div>

<?php elseif (isset($message) && $message == 'confirmed'): ?>
    <div class="box">
        <h1>✓ BOOKING CONFIRMED ✓</h1>
        
        <div class="booking-id">
            Booking ID: #<?php echo str_pad($id, 6, '0', STR_PAD_LEFT); ?>
        </div>
        
        <div class="info">
            <p><b>Name:</b> <?php echo $name; ?></p>
            <p><b>Email:</b> <?php echo $email; ?></p>
            <p><b>Date:</b> <?php echo date('F j, Y', strtotime($date)); ?></p>
            <p><b>Time:</b> <?php echo date('g:i A', strtotime($time)); ?></p>
            <p><b>Number of People:</b> <?php echo $people; ?></p>
        </div>
        
        <div class="payment">
            <h2>💰 PAYMENT DUE</h2>
            <div class="payment-amount">₹<?php echo $payment_amount; ?></div>
            <p>(₹200 per person)</p>
            
            <div class="pay-note">
                💳 PAY AT COUNTER<br>
                Show your Booking ID when you arrive!
            </div>
        </div>
        
        <p style="text-align: center; margin-top: 20px;">
            <b>Thank you for booking with Cafe Infinity!</b>
        </p>
        
        <div class="center">
            <a href="index.php" class="btn">Back to Home</a>
        </div>
    </div>

<?php elseif (isset($message) && $message == 'waiting'): ?>
    <div class="waiting-box">
        <h1 style="color: orange; text-align: center;">⏳ WAITING LIST</h1>
        
        <div class="booking-id">
            Waiting List ID: #WL<?php echo str_pad($id, 6, '0', STR_PAD_LEFT); ?>
        </div>
        
        <div class="info">
            <p><b>Name:</b> <?php echo $name; ?></p>
            <p><b>Email:</b> <?php echo $email; ?></p>
            <p><b>Date Requested:</b> <?php echo date('F j, Y', strtotime($date)); ?></p>
            <p><b>Time Requested:</b> <?php echo date('g:i A', strtotime($time)); ?></p>
            <p><b>Number of People:</b> <?php echo $people; ?></p>
        </div>
        
        <p style="margin-top: 20px;">
            <b>Sorry!</b> All 20 slots are booked. You are now on the waiting list.
            We will email you at <b><?php echo $email; ?></b> if a slot opens up.
        </p>
        
        <div class="center">
            <a href="index.php" class="btn">Back to Home</a>
        </div>
    </div>
<?php endif; ?>

</body>
</html>
