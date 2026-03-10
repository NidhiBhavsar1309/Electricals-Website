<?php
session_start();
include("../config/db.php");

// Check if admin is logged in
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Get sub-product ID safely
$id = (int)($_GET['id'] ?? 0);

if($id){

    // ==============================
    // 1️⃣ Delete dependent product_images
    // ==============================
    $res_images = mysqli_query($conn, "SELECT image FROM product_images WHERE sub_product_id='$id'");
    if($res_images){
        while($img = mysqli_fetch_assoc($res_images)){
            if(!empty($img['image']) && file_exists("../uploads/sub_products/".$img['image'])){
                unlink("../uploads/sub_products/".$img['image']);
            }
        }
    }
    mysqli_query($conn, "DELETE FROM product_images WHERE sub_product_id='$id'");

    // ==============================
    // 2️⃣ Delete dependent product_details
    // ==============================
    mysqli_query($conn, "DELETE FROM product_details WHERE sub_product_id='$id'");

    // ==============================
    // 3️⃣ Delete dependent product_specifications
    // ==============================
    mysqli_query($conn, "DELETE FROM product_specifications WHERE sub_product_id='$id'");

    // ==============================
    // 4️⃣ Delete sub-product images from server
    // ==============================
    $res = mysqli_query($conn, "SELECT image, hero_image FROM sub_products WHERE id='$id'");
    if($res && mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        if(!empty($row['image']) && file_exists("../uploads/sub_products/".$row['image'])){
            unlink("../uploads/sub_products/".$row['image']);
        }
        if(!empty($row['hero_image']) && file_exists("../uploads/sub_products/".$row['hero_image'])){
            unlink("../uploads/sub_products/".$row['hero_image']);
        }
    }

    // ==============================
    // 5️⃣ Delete the sub-product itself
    // ==============================
    mysqli_query($conn, "DELETE FROM sub_products WHERE id='$id'");
}

// Redirect back to sub-products admin page
header("Location: sub_products.php");
exit();
