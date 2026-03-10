<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* Fetch sub-products */
$sub_products = mysqli_query($conn, "SELECT id, name FROM sub_products ORDER BY name ASC");

/* ADD PRODUCT DETAIL */
if(isset($_POST['submit'])) {
    $sub_product_id = mysqli_real_escape_string($conn, $_POST['sub_product_id']);
    $hero_title = mysqli_real_escape_string($conn, $_POST['hero_title']);
    $short_description = mysqli_real_escape_string($conn, $_POST['short_description']);
    $key_features = mysqli_real_escape_string($conn, $_POST['key_features']);

    // Predefined Technical Specifications
    $technical_specifications = "
    <table border='1' cellpadding='5' cellspacing='0'>
        <tr><th>Specification</th><th>Details</th></tr>
        <tr><td>Rated Voltage</td><td>230V, 415V, 440V</td></tr>
        <tr><td>Motor Capacity</td><td>0.5 HP to 50 HP</td></tr>
        <tr><td>Phase Type</td><td>Single Phase / Three Phase</td></tr>
        <tr><td>Control Type</td><td>Manual / Automatic</td></tr>
        <tr><td>Protection Class</td><td>IP20 / IP54</td></tr>
        <tr><td>Standard</td><td>IS/IEC Compliant</td></tr>
        <tr><td>Operating Temperature</td><td>-10°C to 55°C</td></tr>
        <tr><td>Mounting Type</td><td>Panel / Wall Mount</td></tr>
    </table>
    ";

    // Escape technical specs for SQL
    $technical_specifications = mysqli_real_escape_string($conn, $technical_specifications);

    $target_dir = "../assets/img/uploads/product_details/";
    if(!is_dir($target_dir)) mkdir($target_dir,0777,true);

    // Main image
    $main_image = "";
    if(!empty($_FILES['main_image']['name'])){
        $main_image = time()."_main_".$_FILES['main_image']['name'];
        if(!move_uploaded_file($_FILES['main_image']['tmp_name'],$target_dir.$main_image)){
            die("Error uploading main image!");
        }
    }

    // Related images
    $related_imgs = [];
    for($i=1;$i<=3;$i++){
        if(!empty($_FILES['related_img'.$i]['name'])){
            $file = time()."_r".$i."_".$_FILES['related_img'.$i]['name'];
            if(move_uploaded_file($_FILES['related_img'.$i]['tmp_name'],$target_dir.$file)){
                $related_imgs[] = $file;
            }
        }
    }
    $related_products_str = implode(',',$related_imgs);

    // Insert into database
    $sql = "INSERT INTO product_details
        (sub_product_id, hero_title, main_image, short_description, key_features, technical_specifications, related_products)
        VALUES
        ('$sub_product_id','$hero_title','$main_image','$short_description','$key_features','$technical_specifications','$related_products_str')";

    if(mysqli_query($conn, $sql)){
        header("Location: sub_product_list.php");
        exit();
    } else {
        die("Error adding product: " . mysqli_error($conn));
    }
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM product_details WHERE id=$id");
    header("Location: sub_product_list.php");
    exit();
}

/* Fetch all products */
$products = mysqli_query($conn, "SELECT pd.*, sp.name AS sub_product_name 
                                 FROM product_details pd 
                                 JOIN sub_products sp ON pd.sub_product_id=sp.id 
                                 ORDER BY pd.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Product Details</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:#eef2f7; overflow-x:hidden; }
.wrapper { display:flex; }

/* Sidebar */
.sidebar { width:250px; min-height:100vh; background:#1e3a8a; color:#fff; padding-top:20px; position:fixed; left:0; top:0; transition: all 0.3s ease; z-index:1101; }
.sidebar .logos { text-align:center; padding:20px 0; border-bottom:1px solid rgba(255,255,255,0.2); }
.sidebar img { height:35px; }
.sidebar h4 { text-align:center; margin:20px 0; }
.sidebar a { display:flex; align-items:center; padding:12px 20px; color:#fff; text-decoration:none; margin:5px 10px; border-radius:8px; transition:0.3s; }
.sidebar a:hover, .sidebar a.active { background:#2563eb; }
.sidebar a i { margin-right:10px; }

/* Overlay */
.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); display:none; z-index:1100; transition: background 0.3s ease; }

/* Content */
.content { flex:1; margin-left:250px; padding:30px; transition: margin-left 0.3s ease; }

/* Card box */
.card-box { background:#fff; padding:25px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:30px; text-align:left; }

/* Table */
.table-wrapper { overflow-x:auto; }
table { width:100%; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
table thead { background:#1e3a8a; color:#fff; }
table th, table td { padding:12px; border:none; text-align:center; word-break:break-word; }
table img { max-width:50px; height:auto; display:block; margin:0 auto; }
.btn-primary { background:#1e3a8a; border:none; }
.btn-primary:hover { background:#2563eb; }
.thumb-img{ width:60px; height:60px; object-fit:cover; border-radius:6px; margin-right:5px; }

/* Mobile Header */
.mobile-header { display:none; justify-content:space-between; align-items:center; background:#1e3a8a; color:#fff; padding:15px; position:fixed; width:100%; top:0; left:0; z-index:1102; }
.mobile-header h5 { margin:0; }

/* Mobile Popup Form */
.mobile-popup {
    position:fixed; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.9); width:90%; max-width:500px; background:#fff; padding:25px 20px; border-radius:16px; box-shadow:0 12px 30px rgba(0,0,0,0.25); z-index:1200; display:none; opacity:0; transition: all 0.3s ease;
}
.mobile-popup.show { display:block; opacity:1; transform:translate(-50%,-50%) scale(1); }
.mobile-popup .close-btn { position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#444; }
.mobile-popup .close-btn:hover { color:#1e3a8a; }
.mobile-popup h5 { margin-bottom:20px; font-weight:600; color:#1e3a8a; text-align:center; }
.mobile-popup form button { border-radius:8px; font-weight:500; padding:10px; margin-top:10px; width:100%; }

/* Mobile responsive */
@media(max-width:992px){
    .mobile-header { display:flex; }
    .sidebar { left:-250px; position:fixed; top:0; height:100%; overflow-y:auto; z-index:1103; transition:0.3s; }
    .sidebar.show { left:0; }
    .overlay.show { display:block; }
    .content { margin-left:0; padding:100px 15px 15px; }
    .desktop-form { display:none; }

    table, thead, tbody, th, td, tr { display:block; width:100%; }
    thead tr { display:none; }
    tbody tr { margin-bottom:15px; border-radius:12px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.05); padding:15px; }
    td { display:flex; flex-direction:column; align-items:flex-start; padding:8px 0; border-bottom:1px solid #eee; white-space:normal; word-break:break-word; }
    td:last-child { border-bottom:none; }
    td::before { content: attr(data-label); font-weight:bold; margin-bottom:3px; color:#1e3a8a; }
    table img { max-width:100px; height:auto; margin:5px 0; }
}
</style>
</head>
<body>

<!-- Mobile Header -->
<div class="mobile-header">
    <i class="bi bi-list" onclick="openSidebar()"></i>
    <h5>Admin Panel</h5>
    <button class="btn btn-primary btn-sm" onclick="openPopup()">Add Product</button>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="closeAll()"></div>

        <!-- Sidebar -->
            <div class="sidebar" id="sidebar">
        <div class="logos">
            <img src="../assets/img/logo/logo1.png" alt="Logo">
        </div>

        <h4>Admin Panel</h4>

        <a href="dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="categories.php"><i class="bi bi-list-ul"></i> Categories</a>
        <a href="sub_products.php"><i class="bi bi-box-seam"></i> Sub Products</a>
        <a href="sub_product_list.php"><i class="bi bi-card-list"></i> Product Details</a>
        <a href="brand.php"><i class="bi bi-tags"></i> Brands</a>
        <a href="inquiries.php"><i class="bi bi-envelope"></i> Inquiries</a>
        <a href="blogs.php"><i class="bi bi-envelope"></i> Blogs</a>
        <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
    </div>

<!-- Mobile Popup Form -->
<div class="mobile-popup" id="popup">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <h5>Add Product Detail</h5>
    <form method="POST" enctype="multipart/form-data">
        <label>Sub Product</label>
        <select name="sub_product_id" class="form-control" required>
            <option value="">-- Select Sub Product --</option>
            <?php mysqli_data_seek($sub_products,0); while($sp = mysqli_fetch_assoc($sub_products)){ ?>
                <option value="<?= $sp['id'] ?>"><?= htmlspecialchars($sp['name']) ?></option>
            <?php } ?>
        </select>

        <label>Hero Title</label>
        <input type="text" name="hero_title" class="form-control" required>

        <label>Short Description</label>
        <textarea name="short_description" class="form-control"></textarea>

        <label>Key Features</label>
        <textarea name="key_features" class="form-control"></textarea>

        <label>Main Image</label>
        <input type="file" name="main_image" class="form-control" required>

        <?php for($i=1;$i<=3;$i++){ ?>
            <label>Related Image <?= $i ?></label>
            <input type="file" name="related_img<?= $i ?>" class="form-control">
        <?php } ?>

        <button type="submit" name="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>

<!-- Content -->
<div class="content">

<!-- Desktop Form -->
<div class="card-box desktop-form">
<h5>Add Product Detail</h5>
<form method="POST" enctype="multipart/form-data">
<div class="row">
<div class="col-md-6">
<label>Sub Product</label>
<select name="sub_product_id" class="form-control" required>
<option value="">-- Select Sub Product --</option>
<?php mysqli_data_seek($sub_products,0); while($sp = mysqli_fetch_assoc($sub_products)){ ?>
<option value="<?= $sp['id'] ?>"><?= htmlspecialchars($sp['name']) ?></option>
<?php } ?>
</select>

<label>Hero Title</label>
<input type="text" name="hero_title" class="form-control" required>

<label>Short Description</label>
<textarea name="short_description" class="form-control"></textarea>

<label>Key Features</label>
<textarea name="key_features" class="form-control"></textarea>
</div>

<div class="col-md-6">
<label>Main Image</label>
<input type="file" name="main_image" class="form-control" required>
<?php for($i=1;$i<=3;$i++){ ?>
<label>Related Image <?= $i ?></label>
<input type="file" name="related_img<?= $i ?>" class="form-control">
<?php } ?>
</div>
</div>
<button type="submit" name="submit" class="btn btn-primary mt-3">Add Product</button>
</form>
</div>

<!-- Product Table -->
<div class="card-box">
<h5>All Product Details</h5>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>ID</th>
<th>Sub Product</th>
<th>Main Image</th>
<th>Related Images</th>
<th>Title</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($products)){ 
$related_imgs = explode(',',$row['related_products']);
?>
<tr>
<td data-label="ID"><?= $row['id'] ?></td>
<td data-label="Sub Product"><?= htmlspecialchars($row['sub_product_name']) ?></td>
<td data-label="Main Image"><?php if($row['main_image']){ ?><img src="../assets/img/uploads/product_details/<?= $row['main_image'] ?>" class="thumb-img"><?php } ?></td>
<td data-label="Related Images">
<?php foreach($related_imgs as $img){ if(trim($img)) echo '<img src="../assets/img/uploads/product_details/'.$img.'" class="thumb-img">'; } ?>
</td>
<td data-label="Title"><?= htmlspecialchars($row['hero_title']) ?></td>
<td data-label="Action">
<a href="edit_sub_product_list.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

</div>

<script>
function openSidebar(){ document.getElementById("sidebar").classList.add("show"); document.getElementById("overlay").classList.add("show"); }
function closeSidebar(){ document.getElementById("sidebar").classList.remove("show"); document.getElementById("overlay").classList.remove("show"); }
function openPopup(){ document.getElementById("popup").classList.add("show"); document.getElementById("overlay").classList.add("show"); }
function closePopup(){ document.getElementById("popup").classList.remove("show"); document.getElementById("overlay").classList.remove("show"); }
function closeAll(){ closeSidebar(); closePopup(); }

document.addEventListener("DOMContentLoaded", function(){
    const mobileButton = document.querySelector(".mobile-header button");
    if(window.innerWidth <= 992 && mobileButton){ mobileButton.addEventListener("click", openPopup); }
});
</script>

</body>
</html>