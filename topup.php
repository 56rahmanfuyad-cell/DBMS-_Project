<?php
session_start();
include('db.php');
if(!isset($_SESSION['id'])) { header("Location: login.php"); exit(); }
$uid = $_SESSION['id'];

if(isset($_POST['request_tokens'])){
    $tokens_requested = mysqli_real_escape_string($conn, $_POST['amount']);
    $txid = mysqli_real_escape_string($conn, $_POST['txid']);
    
    // Insert request with Transaction ID
    mysqli_query($conn, "INSERT INTO topup_requests (user_id, amount, transaction_id) VALUES ($uid, $tokens_requested, '$txid')");
    echo "<script>alert('Request Sent! Admin will verify Transaction ID: $txid'); window.location='shop.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Buy Tokens | craVe y@rd</title>
    <style>
        body { background: #111; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #1a1a1a; padding: 35px; border-radius: 15px; border: 1px solid #ffcc00; width: 320px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .price-tag { color: #ffcc00; font-size: 13px; font-weight: bold; display: block; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #222; border: 1px solid #333; color: white; border-radius: 8px; box-sizing: border-box; }
        button { background: #ffcc00; border: none; padding: 15px; width: 100%; font-weight: bold; cursor: pointer; border-radius: 8px; margin-top: 10px; transition: 0.3s; color: #000; }
        button:hover { background: #fff; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Buy Tokens</h2>
        <span class="price-tag">( 1 Token = 3 Tk )</span>
        
        <form method="POST">
            <label style="font-size:12px; color:#888; display:block; text-align:left;">How many tokens?</label>
            <input type="number" name="amount" placeholder="e.g. 100" required min="1">
            
            <label style="font-size:12px; color:#888; display:block; text-align:left; margin-top:10px;">Bkash/Nagad Transaction ID</label>
            <input type="text" name="txid" placeholder="Enter TXID" required>
            
            <button type="submit" name="request_tokens">SUBMIT REQUEST</button>
        </form>
        <br><a href="shop.php" style="color: #666; text-decoration: none; font-size: 13px;">Cancel and Go Back</a>
    </div>
</body>
</html>