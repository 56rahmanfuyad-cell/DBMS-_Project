<?php
include('db.php');

if(isset($_POST['register'])){
    $un = $_POST['un'];
    $ps = $_POST['ps'];

    // This query saves the user into the database
    $query = "INSERT INTO users (username, password, role) VALUES ('$un', '$ps', 'customer')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Account Created! Welcome to craVe y@rd.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>craVe y@rd | Register</title>
    <style>
        body { background: #111; color: white; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #222; padding: 40px; border-radius: 15px; border: 1px solid #ffcc00; text-align: center; width: 320px; }
        input { width: 100%; padding: 12px; margin: 10px 0; background: #333; border: 1px solid #444; color: white; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #ffcc00; border: none; font-weight: bold; cursor: pointer; border-radius: 5px; }
        a { color: #ffcc00; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <h2 style="color:#ffcc00;">Join the Yard</h2>
        <form method="POST">
            <input type="text" name="un" placeholder="Choose Username" required>
            <input type="password" name="ps" placeholder="Choose Password" required>
            <button type="submit" name="register">CREATE ACCOUNT</button>
        </form>
        <p style="margin-top:20px; font-size:14px;">
            Already a member? <a href="login.php">Login here</a>
        </p>
    </div>
</body>
</html>