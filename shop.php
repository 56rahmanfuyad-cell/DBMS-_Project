<?php
session_start(); 
include('db.php');

// 1. SECURITY & SESSION
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$uid = $_SESSION['id'];

// 2. NOTIFICATION BADGE LOGIC
$notif_count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM topup_requests WHERE user_id = $uid AND admin_message IS NOT NULL");
$notif_data = mysqli_fetch_assoc($notif_count_query);
$unread_count = $notif_data['total'];

// 3. SHOP STATUS
$shop = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM shop_settings WHERE id = 1"));

// 4. PURCHASE PROCESSING (Linked to orders.php)
if(isset($_POST['buy_now'])){
    $food_id = $_POST['food_id'];
    $user_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT tokens FROM users WHERE id = $uid"));
    $food_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM food_items WHERE id = $food_id"));
    
    if($food_data['stock'] > 0 && $user_data['tokens'] >= $food_data['price']) {
        $new_tokens = $user_data['tokens'] - $food_data['price'];
        $food_name = mysqli_real_escape_string($conn, $food_data['name']);
        
        // Update User & Food Stock
        mysqli_query($conn, "UPDATE users SET tokens = $new_tokens WHERE id = $uid");
        mysqli_query($conn, "UPDATE food_items SET stock = stock - 1 WHERE id = $food_id");
        
        // Create the Order Record
        mysqli_query($conn, "INSERT INTO orders (user_id, food_name, amount_paid, order_date) 
                             VALUES ($uid, '$food_name', {$food_data['price']}, NOW())");
        
        // Redirect to Orders Page
        header("Location: orders.php?order_success=1");
        exit();
    } else {
        echo "<script>alert('Error: Insufficient tokens or Out of Stock!');</script>";
    }
}

// 5. FETCH DATA FOR DISPLAY
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$uid"));
$foods = mysqli_query($conn, "SELECT * FROM food_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>craVe y@rd | Shop</title>
    <style>
        body { background:#111; color:white; font-family: 'Segoe UI', sans-serif; margin:0; }
        
        /* NAVBAR */
        .navbar { background:#000; padding:15px 50px; border-bottom:2px solid #ffcc00; display:flex; justify-content:space-between; align-items:center; position: sticky; top: 0; z-index: 100; }
        .nav-right { display: flex; align-items: center; gap: 20px; }
        .nav-link { color: white; text-decoration: none; font-size: 14px; font-weight: bold; transition: 0.2s; }
        .nav-link:hover { color: #ffcc00; }

        /* NOTIFICATION BELL */
        .notif-link { position: relative; text-decoration: none; font-size: 22px; }
        .badge { position: absolute; top: -8px; right: -8px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 11px; font-weight: bold; border: 1px solid black; }

        /* CARDS */
        .container { display:flex; flex-wrap:wrap; gap:30px; padding:40px; justify-content:center; }
        .food-card { background:#fff; color:#000; border-radius:15px; width:280px; overflow:hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.6); display: flex; flex-direction: column; transition: 0.3s; }
        .food-card:hover { transform: translateY(-8px); }
        
        .food-img { width: 100%; height: 180px; object-fit: cover; }
        .food-info { padding: 15px; text-align: center; }
        .food-info h3 { margin: 0 0 8px; font-size: 22px; }
        
        /* BUTTONS */
        .order-btn { background:#000; color:#ffcc00; border:none; padding:12px; width:100%; font-weight:bold; cursor:pointer; border-radius: 8px; transition: 0.2s; }
        .order-btn:hover:not(:disabled) { background: #ffcc00; color: #000; }
        .rate-btn { font-size: 12px; color: #777; text-decoration: none; font-weight: bold; display: block; margin-top: 10px; }

        /* REVIEWS */
        .review-box { background: #f4f4f4; border-top: 1px solid #ddd; padding: 10px; text-align: left; max-height: 120px; overflow-y: auto; }
        .review-item { border-bottom: 1px solid #ccc; padding: 5px 0; margin-bottom: 5px; font-size: 11px; }

        /* OVERLAY */
        .closed-overlay { position:fixed; width:100%; height:100%; background:rgba(0,0,0,0.97); z-index:999; display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; }
    </style>
</head>
<body>

    <?php if(!$shop['is_open']): ?>
        <div class="closed-overlay">
            <h1 style="color:#ffcc00; font-size: 60px;">KITCHEN CLOSED</h1>
            <p style="font-size: 20px;">We serve from <strong>11:00 AM to 9:00 PM</strong>.</p>
            <a href="logout.php" style="margin-top:30px; color:#ffcc00; border:2px solid #ffcc00; padding:12px 30px; text-decoration:none; border-radius:30px;">Logout</a>
        </div>
    <?php endif; ?>

    <div class="navbar">
        <h2 style="color:#ffcc00; margin:0;">craVe y@rd</h2>
        <div class="nav-right">
            <!-- NEW: ORDER HISTORY LINK -->
            <a href="orders.php" class="nav-link">My Orders 📋</a>
            
            <a href="notifications.php" class="notif-link">
                🔔 <?php if($unread_count > 0): ?><span class="badge"><?php echo $unread_count; ?></span><?php endif; ?>
            </a>
            <span style="color:#ffcc00; font-weight:bold;">🪙 <?php echo $user['tokens']; ?> Tokens</span>
            <a href="topup.php" style="background:#ffcc00; color:#000; text-decoration:none; font-weight:bold; padding:8px 16px; border-radius:8px;">+ Add Cash</a>
            <a href="logout.php" style="color:#666; text-decoration:none; font-size: 13px;">Logout</a>
        </div>
    </div>

    <div class="container">
        <?php while($row = mysqli_fetch_assoc($foods)){ ?>
            <div class="food-card">
                <img src="assets/<?php echo $row['image_name']; ?>" class="food-img">
                
                <div class="food-info">
                    <h3><?php echo $row['name']; ?></h3>
                    <p style="color:#666; font-size:14px; margin-bottom:5px;">
                        Tk <?php echo $row['price'] * 3; ?> (🪙 <?php echo $row['price']; ?>)
                    </p>
                    
                    <p style="font-size: 13px; font-weight: bold; color: <?php echo ($row['stock'] <= 3) ? 'red' : 'green'; ?>; margin-bottom: 10px;">
                        Stock Left: <?php echo $row['stock']; ?>
                    </p>
                    
                    <form method="POST">
                        <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="buy_now" class="order-btn" <?php echo ($row['stock'] <= 0) ? 'disabled' : ''; ?>>
                            <?php echo ($row['stock'] > 0) ? 'ORDER NOW' : 'SOLD OUT'; ?>
                        </button>
                    </form>
                    <a href="rate.php?food_id=<?php echo $row['id']; ?>" class="rate-btn">⭐ Rate Item</a>
                </div>

                <div class="review-box">
                    <p style="font-size: 11px; font-weight: bold; margin: 0 0 5px 0;">Customer Feedback:</p>
                    <?php
                    $fid = $row['id'];
                    $rev_res = mysqli_query($conn, "SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.food_id = $fid ORDER BY r.id DESC");
                    
                    if(mysqli_num_rows($rev_res) > 0) {
                        while($rev = mysqli_fetch_assoc($rev_res)) {
                            $stars = str_repeat("⭐", $rev['rating']);
                            echo "<div class='review-item'>";
                            echo "<b>{$rev['username']}</b> $stars<br>";
                            echo "<span>\"{$rev['comment']}\"</span>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p style='font-size: 10px; color: #999;'>No reviews yet.</p>";
                    }
                    ?>
                </div>
            </div>
        <?php } ?>
    </div>
</body>
</html>