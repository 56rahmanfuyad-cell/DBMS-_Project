<?php
session_start();
include('db.php');

// 1. SECURITY: Only admins allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. LOGIC: Fetch Shop Settings (used for the toggle button)
$shop_query = mysqli_query($conn, "SELECT * FROM shop_settings WHERE id = 1");
$shop = mysqli_fetch_assoc($shop_query);

// 3. LOGIC: Toggle Shop Status (Open/Close)
if(isset($_GET['toggle_shop'])){
    $new_status = ($shop['is_open'] == 1) ? 0 : 1;
    mysqli_query($conn, "UPDATE shop_settings SET is_open = $new_status WHERE id = 1");
    header("Location: admin.php");
}

// 4. LOGIC: Add New Item to Menu
if(isset($_POST['add_food'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $cat = $_POST['category'];
    $img = mysqli_real_escape_string($conn, $_POST['image']);

    mysqli_query($conn, "INSERT INTO food_items (name, price, stock, image_name, category) VALUES ('$name', $price, $stock, '$img', '$cat')");
    header("Location: admin.php");
}

// 5. LOGIC: Update Price OR Stock
if(isset($_POST['update_item'])){
    $fid = $_POST['food_id'];
    $new_price = $_POST['new_price'];
    $added_qty = $_POST['added_qty'];
    
    mysqli_query($conn, "UPDATE food_items SET price = $new_price, stock = stock + $added_qty WHERE id = $fid");
    header("Location: admin.php");
}

// 6. ANALYTICS QUERIES
$rev_query = mysqli_query($conn, "SELECT SUM(amount_paid) as total FROM orders");
$rev_res = mysqli_fetch_assoc($rev_query);
$total_revenue = $rev_res['total'] ?? 0;

$top_cust_query = mysqli_query($conn, "SELECT u.username, SUM(o.amount_paid) as spent 
    FROM users u JOIN orders o ON u.id = o.user_id 
    GROUP BY u.id ORDER BY spent DESC LIMIT 1");
$top_cust_res = mysqli_fetch_assoc($top_cust_query);
$top_customer = $top_cust_res['username'] ?? "No Sales";

// New: Count pending token requests
$pending_req_query = mysqli_query($conn, "SELECT COUNT(id) as count FROM topup_requests WHERE status = 'pending'");
$pending_req_res = mysqli_fetch_assoc($pending_req_query);
$pending_count = $pending_req_res['count'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | craVe y@rd</title>
    <style>
        :root { --primary: #ffcc00; --bg: #0f0f0f; --card: #1a1a1a; --text: #ffffff; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 30px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid #333; padding-bottom: 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: var(--card); padding: 20px; border-radius: 12px; border-left: 4px solid var(--primary); transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card h3 { margin: 0; font-size: 12px; color: #888; text-transform: uppercase; }
        .stat-card p { margin: 10px 0 0; font-size: 22px; font-weight: bold; color: var(--primary); }

        .main-content { display: grid; grid-template-columns: 320px 1fr; gap: 30px; }
        .box { background: var(--card); padding: 25px; border-radius: 15px; height: fit-content; }
        
        input, select { width: 100%; padding: 10px; margin: 8px 0; background: #222; border: 1px solid #333; color: white; border-radius: 8px; box-sizing: border-box; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; text-decoration: none; display: inline-block; text-align: center; }
        .btn-primary { background: var(--primary); color: #000; width: 100%; }
        .btn-toggle { background: <?php echo ($shop['is_open']) ? '#ff4444' : '#00c851'; ?>; color: white; }
        .btn-update { background: #00c851; color: white; padding: 8px 12px; font-size: 11px; width: 100%; margin-top: 5px; }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #222; padding: 15px; color: var(--primary); font-size: 13px; }
        td { padding: 15px; border-bottom: 1px solid #222; vertical-align: middle; }
        .low-stock-row { background: rgba(255, 68, 68, 0.05); }
        .inline-input { width: 80px !important; margin: 0 !important; padding: 5px !important; font-size: 13px; text-align: center; }
        label { font-size: 10px; color: #888; display: block; }
        .alert-badge { background: #ff4444; color: white; padding: 2px 8px; border-radius: 20px; font-size: 12px; margin-left: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>craVe y@rd <span style="color:var(--primary)">Control Center</span></h1>
        <div>
            <a href="admin.php?toggle_shop=1" class="btn btn-toggle">
                <?php echo ($shop['is_open']) ? '● CLOSE KITCHEN' : '● OPEN KITCHEN'; ?>
            </a>
            <a href="logout.php" style="color:#888; margin-left:20px; text-decoration:none">Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Revenue</h3>
            <p>Tk <?php echo number_format($total_revenue); ?></p>
        </div>
        <div class="stat-card">
            <h3>Top Customer</h3>
            <p><?php echo $top_customer; ?></p>
        </div>
        <div class="stat-card" style="<?php echo ($pending_count > 0) ? 'border-left-color: #ff4444;' : ''; ?>">
            <h3>Pending Requests</h3>
            <p>
                <?php echo $pending_count; ?> 
                <a href="admin_requests.php" style="font-size: 12px; color: var(--primary); text-decoration: none; margin-left: 10px;">Review →</a>
            </p>
        </div>
        <div class="stat-card">
            <h3>Kitchen Status</h3>
            <p><?php echo ($shop['is_open']) ? 'ONLINE' : 'OFFLINE'; ?></p>
        </div>
    </div>

    <div class="main-content">
        <!-- ADD FOOD FORM -->
        <div class="box">
            <h2 style="margin-top:0; font-size:18px;">Add New Item</h2>
            <form method="POST">
                <input type="text" name="name" placeholder="Item Name" required>
                <input type="number" name="price" placeholder="Price (Tk)" required>
                <input type="number" name="stock" placeholder="Initial Stock" required>
                <select name="category">
                    <option value="Fast Food">Fast Food</option>
                    <option value="Snacks">Snacks</option>
                    <option value="Drinks">Drinks</option>
                    <option value="Dessert">Dessert</option>
                </select>
                <input type="text" name="image" placeholder="Image Filename">
                <button type="submit" name="add_food" class="btn btn-primary">ADD TO MENU</button>
            </form>
        </div>

        <!-- MANAGEMENT TABLE -->
        <div class="box">
            <h2 style="margin-top:0; font-size:18px;">Price & Inventory Management</h2>
            <table>
                <thead>
                    <tr>
                        <th>ITEM DETAILS</th>
                        <th>STOCK</th>
                        <th style="width: 200px;">UPDATE SETTINGS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $foods = mysqli_query($conn, "SELECT * FROM food_items ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($foods)){
                        $low = ($row['stock'] < 5);
                        ?>
                        <tr class="<?php echo $low ? 'low-stock-row' : ''; ?>">
                            <td>
                                <strong><?php echo $row['name']; ?></strong><br>
                                <small style="color:var(--primary)"><?php echo $row['category']; ?></small>
                            </td>
                            <td style="font-weight:bold; font-size:18px; color: <?php echo $low ? '#ff4444' : '#fff'; ?>">
                                <?php echo $row['stock']; ?>
                            </td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="food_id" value="<?php echo $row['id']; ?>">
                                    <div style="display:flex; gap:10px; align-items:center;">
                                        <div>
                                            <label>Price (Tk)</label>
                                            <input type="number" name="new_price" value="<?php echo $row['price']; ?>" class="inline-input">
                                        </div>
                                        <div>
                                            <label>Add Stock</label>
                                            <input type="number" name="added_qty" value="0" min="0" class="inline-input">
                                        </div>
                                    </div>
                                    <button type="submit" name="update_item" class="btn btn-update">SAVE CHANGES</button>
                                </form>
                            </td>
                            <td>
                                <a href="delete_food.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this item?')" style="color:#ff4444; font-size:12px; text-decoration:none;">REMOVE</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>