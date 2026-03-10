<?php
session_start();
include("../config/db.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if(!$id){
    die("Invalid Sub Product ID");
}

/* FETCH PRODUCT */
$result = mysqli_query($conn, "SELECT * FROM sub_products WHERE id=$id");
$product = mysqli_fetch_assoc($result);

if(!$product){
    die("Product not found");
}

/* SAFE DEFAULT VALUES */
$product['short_description'] = $product['short_description'] ?? '';
$product['full_description']  = $product['full_description'] ?? '';
$product['key_features']      = $product['key_features'] ?? '';
$product['hero_image']        = $product['hero_image'] ?? '';
$product['image']             = $product['image'] ?? '';

$categories = mysqli_query($conn, "SELECT * FROM categories");

/* UPDATE */
if(isset($_POST['update_product'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category_id = (int)$_POST['category_id'];

    // SLUG GENERATE
    $slug = strtolower($name);
    $slug = str_replace('&','and',$slug);
    $slug = preg_replace('/[^a-z0-9]+/','-',$slug);
    $slug = trim($slug,'-');

    $short_description = mysqli_real_escape_string($conn, $_POST['short_description'] ?? '');
    $full_description  = mysqli_real_escape_string($conn, $_POST['full_description'] ?? '');
    $key_features      = mysqli_real_escape_string($conn, $_POST['key_features'] ?? '');

    /* IMAGE UPLOAD */
    $image = $product['image'];
    if(!empty($_FILES['image']['name'])){
        $image = time().'_'.basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/sub_products/".$image);
    }

    $hero_image = $product['hero_image'];
    if(!empty($_FILES['hero_image']['name'])){
        $hero_image = time().'_'.basename($_FILES['hero_image']['name']);
        move_uploaded_file($_FILES['hero_image']['tmp_name'], "../uploads/sub_products/".$hero_image);
    }

    mysqli_query($conn,"
        UPDATE sub_products SET
        name='$name',
        slug='$slug',
        category_id='$category_id',
        image='$image',
        hero_image='$hero_image',
        short_description='$short_description',
        full_description='$full_description',
        key_features='$key_features'
        WHERE id=$id
    ");

    header("Location: sub_products.php?updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Sub Product</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#dbeafe);
    font-family:'Segoe UI',sans-serif;
    margin:0;
    padding:0;
}

.edit-container{
    max-width:850px;
    margin:30px auto;
    padding:0 15px;
}

.card-box{
    background:#fff;
    padding:35px 30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

h3{
    font-weight:600;
    margin-bottom:25px;
    color:#1e3a8a;
    text-align:center;
}

.form-label{
    font-weight:600;
}

.form-control, textarea, select{
    border-radius:10px;
    padding:12px;
    width:100%;
    box-sizing:border-box;
    font-size:14px;
    border:1px solid #d1d5db;
}

textarea{
    resize:none;
}

.preview-img{
    width:110px;
    max-width:100%;
    border-radius:12px;
    margin-bottom:10px;
    border:1px solid #ddd;
    padding:5px;
    display:block;
}

.btn-primary{
    background:#1e3a8a;
    border:none;
    padding:10px 25px;
    border-radius:10px;
    color:#fff;
    transition:0.3s;
}

.btn-primary:hover{
    background:#2563eb;
}

.btn-secondary{
    background:#6b7280;
    border:none;
    padding:10px 25px;
    border-radius:10px;
    color:#fff;
    transition:0.3s;
}

.btn-secondary:hover{
    background:#4b5563;
}

/* Responsive adjustments */
@media(max-width:768px){
    .card-box{
        padding:25px 20px;
    }
    .preview-img{
        width:90px;
        height:auto;
    }
}

@media(max-width:576px){
    .card-box{
        padding:20px 15px;
    }

    .d-flex{
        flex-direction:column !important;
        gap:10px;
    }

    .btn-primary, .btn-secondary{
        width:100%;
        padding:12px;
        font-size:14px;
    }
}
</style>
</head>

<body>

<div class="edit-container">
<div class="card-box">

<h3>Edit Sub Product</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Select Category</label>
<select name="category_id" class="form-control" required>
<?php while($cat = mysqli_fetch_assoc($categories)){ ?>
<option value="<?= $cat['id']; ?>" <?= ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
<?= htmlspecialchars($cat['name']); ?>
</option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<label class="form-label">Product Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($product['name']); ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Short Description</label>
<textarea name="short_description" class="form-control" rows="3"><?= htmlspecialchars($product['short_description']); ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Full Description</label>
<textarea name="full_description" class="form-control" rows="4"><?= htmlspecialchars($product['full_description']); ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Key Features</label>
<input type="text" name="key_features" class="form-control"
value="<?= htmlspecialchars($product['key_features']); ?>">
</div>

<div class="mb-3">
<label class="form-label">Main Image</label><br>
<?php if(!empty($product['image'])){ ?>
<img src="../uploads/sub_products/<?= $product['image']; ?>" class="preview-img"><br>
<?php } ?>
<input type="file" name="image" class="form-control">
</div>

<div class="mb-4">
<label class="form-label">Hero Image</label><br>
<?php if(!empty($product['hero_image'])){ ?>
<img src="../uploads/sub_products/<?= $product['hero_image']; ?>" class="preview-img"><br>
<?php } ?>
<input type="file" name="hero_image" class="form-control">
</div>

<div class="d-flex justify-content-between">
<a href="sub_products.php" class="btn btn-secondary">Back</a>
<button type="submit" name="update_product" class="btn btn-primary">
Update Product
</button>
</div>

</form>

</div>
</div>

</body>
</html>