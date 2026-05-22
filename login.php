<?php
session_start();
include('db.php');

if(isset($_POST['login'])){
    // Capture data from the form
    $un = mysqli_real_escape_string($conn, $_POST['un']);
    $ps = mysqli_real_escape_string($conn, $_POST['ps']);
    $role = $_POST['role'];

    // Query matches your database columns: username, password, and role
    $query = "SELECT * FROM users WHERE username='$un' AND password='$ps' AND role='$role'";
    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        
        // Set session variables for use in shop.php and admin.php
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // Redirect based on the role in the database
        if($row['role'] == 'admin'){
            header("Location: admin.php");
            exit();
        } else {
            header("Location: shop.php");
            exit();
        }
    } else {
        // If login fails, this popup will show
        echo "<script>alert('Access Denied: Incorrect Username, Password, or Role!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>craVe y@rd | Login</title>
    <style>
        body { background: #111; color: white; font-family: 'Segoe UI', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #1a1a1a; padding: 40px; border-radius: 15px; border: 1px solid #ffcc00; text-align: center; width: 320px; box-shadow: 0px 0px 20px rgba(255, 204, 0, 0.1); }
        input, select { width: 100%; padding: 12px; margin: 10px 0; background: #222; border: 1px solid #333; color: white; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #ffcc00; border: none; font-weight: bold; cursor: pointer; border-radius: 8px; margin-top: 10px; color: #000; }
        button:hover { background: #e6b800; }
        a { color: #ffcc00; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="color:#ffcc00;">craVe y@rd</h2>
        <p style="color:#888; font-size:14px;">Sign in to your account</p>
        
        <form method="POST">
            <!-- Username Input -->
            <input type="text" name="un" placeholder="Username" required>
            
            <!-- Password Input -->
            <input type="password" name="ps" placeholder="Password" required>
            
            <!-- Role Selection: Values MUST be lowercase to match database -->
            <label style="display:block; text-align:left; font-size:11px; color:#666; margin-top:10px;">LOGIN AS:</label>
            <select name="role">
                <option value="customer">Customer</option>
                <option value="admin">Admin (Boss)</option>
            </select>

            <button type="submit" name="login">LOGIN</button>
        </form>
        
        <div style="margin-top:20px;">
            <a href="signup.php">Create New Account</a>
        </div>
    </div>
</body>
</html>