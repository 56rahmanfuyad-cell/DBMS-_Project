<?php
session_start();
include('db.php');

if(!isset($_SESSION['id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['id'];

// --- THE LOGIC: Clear the red dot the moment they open this page ---
// We do this by setting admin_message to NULL (emptying the inbox)
mysqli_query($conn, "UPDATE topup_requests SET admin_message = NULL WHERE user_id = $uid AND admin_message IS NOT NULL");

// Fetch the history of approved/rejected requests to show the user
$res = mysqli_query($conn, "SELECT * FROM topup_requests WHERE user_id = $uid AND status != 'pending' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Notifications | craVe y@rd</title>
    <style>
        body { background: #111; color: white; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: auto; }
        .notif-card { background: #222; padding: 20px; border-radius: 10px; margin-bottom: 15px; border-left: 5px solid #ffcc00; position: relative; }
        .status-badge { font-weight: bold; text-transform: uppercase; font-size: 11px; padding: 4px 10px; border-radius: 4px; margin-bottom: 10px; display: inline-block; }
        .approved { background: #28a745; color: white; }
        .rejected { background: #dc3545; color: white; }
        .date { font-size: 11px; color: #666; margin-top: 10px; display: block; }
        .back-btn { color: #ffcc00; text-decoration: none; font-weight: bold; margin-bottom: 20px; display: block; }
    </style>
</head>
<body>
    <div class="container">
        <a href="shop.php" class="back-btn">← Back to Shop</a>
        <h1>Notifications</h1>

        <?php if(mysqli_num_rows($res) == 0): ?>
            <p style="color: #444;">No history found.</p>
        <?php endif; ?>

        <?php while($row = mysqli_fetch_assoc($res)): ?>
            <div class="notif-card">
                <span class="status-badge <?php echo $row['status']; ?>">
                    <?php echo $row['status']; ?>
                </span>
                <p style="margin: 0; font-size: 15px;">Your top-up of <?php echo $row['amount']; ?> tokens was <?php echo $row['status']; ?>.</p>
                <small class="date">TXID: <?php echo $row['transaction_id']; ?> | Date: <?php echo $row['request_date']; ?></small>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>