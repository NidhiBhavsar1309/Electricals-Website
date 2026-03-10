<?php
include("../config/db.php");

$id = $_GET['id'] ?? 0;
if($id){
    mysqli_query($conn, "DELETE FROM brands WHERE id='$id'");
}
header("Location: brand.php");
exit;
