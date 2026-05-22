<?php
session_start();
include('db.php');
if(!isset($_SESSION['id'])) header("Location: login.php");
$uid = $_SESSION['id'];

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = $uid ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders | craVe y@rd</title>
    <style>
        body { background: #111; color: white; font-family: sans-serif; padding: 40px; }
        .box { max-width: 800px; margin: auto; background: #222; padding: 20px; border-radius: 15px; border: 1px solid #ffcc00; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; color: #ffcc00; border-bottom: 2px solid #333; padding: 10px; }
        td { padding: 15px; border-bottom: 1px solid #333; }
        .back-link { color: #ffcc00; text-decoration: none; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="box">
        <a href="shop.php" class="back-link">← Back to Menu</a>
        <h2>Your Order History</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Item Name</th>
                    <th>Paid</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($orders)){ ?>
                <tr>
                    <td><?php echo date('M d, Y | h:i A', strtotime($row['order_date'])); ?></td>
                    <td><?php echo $row['food_name']; ?></td>
                    <td>🪙 <?php echo $row['amount_paid']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>