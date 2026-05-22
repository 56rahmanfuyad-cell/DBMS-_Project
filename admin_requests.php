<?php
session_start();
include('db.php');
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }

// APPROVE LOGIC
if(isset($_GET['approve'])){
    $req_id = $_GET['approve'];
    $req = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM topup_requests WHERE id = $req_id"));
    
    if($req['status'] == 'pending'){
        $user_id = $req['user_id'];
        $token_amount = $req['amount'];
        $msg = "Success! Your request for $token_amount tokens has been approved. Enjoy your meal!";

        mysqli_query($conn, "UPDATE users SET tokens = tokens + $token_amount WHERE id = $user_id");
        mysqli_query($conn, "UPDATE topup_requests SET status = 'approved', admin_message = '$msg' WHERE id = $req_id");
    }
    header("Location: admin_requests.php");
}

// REJECT LOGIC
if(isset($_GET['reject'])){
    $req_id = $_GET['reject'];
    $msg = "Your request was rejected. Please check your Transaction ID and try again. Your money is safe.";
    
    mysqli_query($conn, "UPDATE topup_requests SET status = 'rejected', admin_message = '$msg' WHERE id = $req_id");
    header("Location: admin_requests.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verify Transactions | Admin</title>
    <style>
        body { background: #0f0f0f; color: white; font-family: sans-serif; padding: 40px; }
        .container { max-width: 950px; margin: auto; }
        table { width: 100%; border-collapse: collapse; background: #1a1a1a; border-radius: 10px; }
        th { background: #222; color: #ffcc00; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #333; }
        .txid-badge { background: #333; color: #ffcc00; padding: 4px 8px; border-radius: 5px; font-family: monospace; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 12px; }
        .btn-app { background: #00c851; color: white; }
        .btn-rej { background: #ff4444; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Token Requests <span style="color:#888; font-size:16px;">(1 Token = 3 Tk)</span></h1>
        <a href="admin.php" style="color: #ffcc00; text-decoration: none;">← Dashboard</a><br><br>
        
        <table>
            <tr>
                <th>User ID</th>
                <th>Tokens Requested</th>
                <th>Expected Cash</th>
                <th>Transaction ID</th>
                <th>Actions</th>
            </tr>
            <?php
            $res = mysqli_query($conn, "SELECT * FROM topup_requests WHERE status = 'pending' ORDER BY request_date DESC");
            while($row = mysqli_fetch_assoc($res)){
                $expected_tk = $row['amount'] * 3;
                echo "<tr>
                    <td>User #{$row['user_id']}</td>
                    <td><strong>{$row['amount']} Tokens</strong></td>
                    <td style='color:#00c851; font-weight:bold;'>Tk $expected_tk</td>
                    <td><span class='txid-badge'>{$row['transaction_id']}</span></td>
                    <td>
                        <a href='admin_requests.php?approve={$row['id']}' class='btn btn-app'>APPROVE</a>
                        <a href='admin_requests.php?reject={$row['id']}' class='btn btn-rej'>REJECT</a>
                    </td>
                </tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>