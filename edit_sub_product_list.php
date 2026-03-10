<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);

$result = mysqli_query($conn,"SELECT * FROM product_details WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if(!$product){
    die("Product not found");
}

$sub_products = mysqli_query($conn, "SELECT id, name FROM sub_products ORDER BY name ASC");

$target_dir = "../assets/img/uploads/product_details/";
$related_existing = explode(',', $product['related_products']);

/* =========================
   UPDATE PRODUCT
========================= */
if(isset($_POST['update'])){

    $sub_product_id = mysqli_real_escape_string($conn,$_POST['sub_product_id']);
    $hero_title = mysqli_real_escape_string($conn,$_POST['hero_title']);
    $short_description = mysqli_real_escape_string($conn,$_POST['short_description']);
    $key_features = mysqli_real_escape_string($conn,$_POST['key_features']);

    /* MAIN IMAGE */
    $main_image = $product['main_image'];
    if(!empty($_FILES['main_image']['name'])){
        $main_image = time()."_main_".$_FILES['main_image']['name'];
        move_uploaded_file($_FILES['main_image']['tmp_name'],$target_dir.$main_image);
    }

    /* RELATED IMAGES */
    $updated_related = [];

    for($i=1;$i<=3;$i++){
        if(!empty($_FILES['related_img'.$i]['name'])){
            $file = time()."_r".$i."_".$_FILES['related_img'.$i]['name'];
            move_uploaded_file($_FILES['related_img'.$i]['tmp_name'],$target_dir.$file);
            $updated_related[] = $file;
        } else {
            if(isset($related_existing[$i-1])){
                $updated_related[] = $related_existing[$i-1];
            }
        }
    }

    $related_string = implode(',', $updated_related);

    mysqli_query($conn,"UPDATE product_details SET
        sub_product_id='$sub_product_id',
        hero_title='$hero_title',
        short_description='$short_description',
        key_features='$key_features',
        main_image='$main_image',
        related_products='$related_string'
        WHERE id=$id
    ");

    header("Location: sub_product_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product Detail</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #eef2f7, #dbeafe);
    font-family: 'Segoe UI', sans-serif;
    margin: 0;
    padding: 0;
}

.edit-card {
    background: #ffffff;
    max-width: 1000px;
    margin: 20px auto;
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

.edit-card h4 {
    font-weight: 600;
    margin-bottom: 25px;
    color: #1e3a8a;
    text-align: center;
}

.form-control, select, textarea {
    border-radius: 8px;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    width: 100%;
    box-sizing: border-box;
    font-size: 14px;
}

.form-control:focus, select:focus, textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.2);
}

.btn-primary, .btn-secondary {
    border-radius: 8px;
    padding: 10px 20px;
    font-size: 14px;
    margin-top: 10px;
    transition: 0.3s;
}

.btn-primary { background: #1e3a8a; border: none; color: #fff; }
.btn-primary:hover { background: #2563eb; }

.btn-secondary { background: #6b7280; color: #fff; border: none; }
.btn-secondary:hover { background: #4b5563; }

.thumb-img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    margin-bottom: 8px;
}

/* Responsive Mobile Adjustments */
@media(max-width:992px){
    .edit-card {
        padding: 25px 20px;
        margin: 15px;
    }

    .thumb-img {
        width: 80px;
        height: 80px;
    }
}

@media(max-width:576px){
    .edit-card {
        padding: 20px 15px;
        margin: 10px;
    }

    .row > [class*="col-"] {
        margin-bottom: 15px;
    }

    .btn-primary, .btn-secondary {
        width: 100%;
        padding: 12px;
        font-size: 14px;
    }

    .thumb-img {
        width: 70px;
        height: 70px;
    }
}
</style>
</head>

<body>

<div class="edit-card">

<h4>✏ Edit Product Detail</h4>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6">

<div class="mb-3">
<label>Sub Product</label>
<select name="sub_product_id" class="form-control" required>
<?php while($sp=mysqli_fetch_assoc($sub_products)){ ?>
<option value="<?= $sp['id'] ?>"
<?= $sp['id']==$product['sub_product_id'] ? 'selected':'' ?>>
<?= htmlspecialchars($sp['name']) ?>
</option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label>Hero Title</label>
<input type="text" name="hero_title"
value="<?= htmlspecialchars($product['hero_title']) ?>"
class="form-control" required>
</div>

<div class="mb-3">
<label>Short Description</label>
<textarea name="short_description"
class="form-control" rows="4"><?= htmlspecialchars($product['short_description']) ?></textarea>
</div>

<div class="mb-3">
<label>Key Features</label>
<textarea name="key_features"
class="form-control" rows="4"><?= htmlspecialchars($product['key_features']) ?></textarea>
</div>

</div>

<div class="col-md-6">

<!-- MAIN IMAGE -->
<div class="mb-3">
<label>Main Image</label><br>
<?php if($product['main_image']){ ?>
<img src="<?= $target_dir.$product['main_image'] ?>" class="thumb-img">
<?php } ?>
<input type="file" name="main_image" class="form-control">
</div>

<!-- RELATED IMAGES -->
<?php for($i=1;$i<=3;$i++){ ?>
<div class="mb-3">
<label>Related Image <?= $i ?></label><br>

<?php if(isset($related_existing[$i-1]) && trim($related_existing[$i-1])){ ?>
<img src="<?= $target_dir.$related_existing[$i-1] ?>" class="thumb-img">
<?php } ?>

<input type="file" name="related_img<?= $i ?>" class="form-control">
</div>
<?php } ?>

</div>

</div>

<div class="d-flex flex-column flex-sm-row gap-2 mt-3">
<button type="submit" name="update" class="btn btn-primary">
Update Product
</button>

<a href="sub_product_list.php" class="btn btn-secondary">
Back
</a>
</div>

</form>

</div>

</body>
</html>