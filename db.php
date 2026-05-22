<?php
$conn = mysqli_connect("localhost", "root", "", "crave_yard_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$status_res = mysqli_query($conn, "SELECT * FROM shop_settings WHERE id=1");
$shop = mysqli_fetch_assoc($status_res);

// Default values if DB table is empty (prevents errors)
if (!$shop) {
    $shop = ['is_open' => 1, 'opening_hours' => '10:00 AM - 10:00 PM'];
}
?>