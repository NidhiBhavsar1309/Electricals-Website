<?php
include("../config/db.php");

$id = $_GET['id'] ?? 0;

if($id){
    mysqli_query($conn, "DELETE FROM categories WHERE id='$id'");
}

header("Location: categories.php");
exit;
?>