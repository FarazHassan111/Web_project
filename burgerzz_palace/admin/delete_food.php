<?php
/**
 * Burgerzz Palace - Administrative Delete Food Item Action
 */
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Session security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';

$p_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($p_id > 0) {
    // 1. Fetch picture name to delete from storage
    $pic_query = "SELECT image FROM food_items WHERE id = $p_id";
    $pic_res = mysqli_query($conn, $pic_query);
    
    if ($pic_res && mysqli_num_rows($pic_res) > 0) {
        $row = mysqli_fetch_assoc($pic_res);
        $image_file = $row['image'];
        
        if (!empty($image_file)) {
            $storage_path = "../uploads/" . $image_file;
            if (file_exists($storage_path)) {
                @unlink($storage_path); // Remove from disk
            }
        }
    }
    
    // 2. Erase from SQL database
    $delete_sql = "DELETE FROM food_items WHERE id = $p_id";
    mysqli_query($conn, $delete_sql);
}

// Redirect back with status flag
header("Location: manage_food.php?status=deleted");
exit();
?>
