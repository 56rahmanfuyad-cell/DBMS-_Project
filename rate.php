<?php
session_start();
include('db.php');
if(!isset($_SESSION['id'])) header("Location: login.php");

$food_id = $_GET['food_id'];
$food = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM food_items WHERE id = $food_id"));

if(isset($_POST['submit_review'])){
    $rating = $_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $uid = $_SESSION['id'];

    mysqli_query($conn, "INSERT INTO reviews (food_id, user_id, rating, comment) VALUES ($food_id, $uid, $rating, '$comment')");
    echo "<script>alert('Review Posted!'); window.location='shop.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rate Food | craVe y@rd</title>
    <style>
        body { background: #111; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .card { background: #222; padding: 30px; border-radius: 15px; border: 1px solid #ffcc00; width: 350px; text-align: center; }
        select, textarea { width: 100%; padding: 10px; margin: 10px 0; background: #333; color: white; border: 1px solid #444; border-radius: 5px; }
        button { background: #ffcc00; border: none; padding: 10px 20px; font-weight: bold; cursor: pointer; width: 100%; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Rate: <?php echo $food['name']; ?></h2>
        <form method="POST">
            <label>Rating:</label>
            <select name="rating">
                <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                <option value="4">⭐⭐⭐⭐ (Good)</option>
                <option value="3">⭐⭐⭐ (Average)</option>
                <option value="2">⭐⭐ (Bad)</option>
                <option value="1">⭐ (Terrible)</option>
            </select>
            <textarea name="comment" placeholder="Write a small comment..." rows="4"></textarea>
            <button type="submit" name="submit_review">SUBMIT REVIEW</button>
        </form>
        <br><a href="shop.php" style="color:#888; text-decoration:none;">Cancel</a>
    </div>
</body>
</html>