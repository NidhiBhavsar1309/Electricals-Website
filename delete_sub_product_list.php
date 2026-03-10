<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if(!$id){
    die("Invalid Product ID");
}

/* FETCH PRODUCT */
$result = mysqli_query($conn, "SELECT * FROM product_details WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if(!$product){
    die("Product not found");
}

$upload_dir = "../assets/img/uploads/product_details/";

/* DELETE MAIN IMAGE */
if(!empty($product['main_image'])){
    $main_path = $upload_dir.$product['main_image'];
    if(file_exists($main_path)){
        unlink($main_path);
    }
}

/* DELETE RELATED IMAGES */
if(!empty($product['related_products'])){
    $related_images = explode(',', $product['related_products']);
    foreach($related_images as $img){
        $img = trim($img);
        if($img){
            $path = $upload_dir.$img;
            if(file_exists($path)){
                unlink($path);
            }
        }
    }
}

/* DELETE DATABASE RECORD */
mysqli_query($conn, "DELETE FROM product_details WHERE id=$id");

/* REDIRECT */
header("Location: sub_product_list.php?deleted=1");
exit();
?>