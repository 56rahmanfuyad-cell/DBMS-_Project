<?php
session_start();
include('db.php');

// 1. SECURITY: Only admins allowed to delete items
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// 2. LOGIC: Handle deletion if an ID is provided
if(isset($_GET['id'])) {
    // Cast to integer to prevent basic SQL injection
    $food_id = (int)$_GET['id']; 
    
    // Execute deletion query
    $delete_query = mysqli_query($conn, "DELETE FROM food_items WHERE id = $food_id");
    
    if($delete_query) {
        // Successfully deleted, send back to admin panel
        header("Location: admin.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // If no ID was provided, redirect back to admin panel safely
    header("Location: admin.php");
    exit();
}
?>