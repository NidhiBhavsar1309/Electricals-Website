<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* =========================
   ADD SUB PRODUCT
========================= */
if(isset($_POST['add_sub_product'])){
    $category_id = $_POST['sub_category'];
    $name = mysqli_real_escape_string($conn, $_POST['sub_name']);
    $image = '';

    if(isset($_FILES['sub_image']) && $_FILES['sub_image']['error'] == 0){
        $image = time().'_'.basename($_FILES['sub_image']['name']);
        move_uploaded_file($_FILES['sub_image']['tmp_name'], "../uploads/sub_products/".$image);
    }

    $stmt = $conn->prepare("INSERT INTO sub_products (category_id, name, image) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $category_id, $name, $image);
    $stmt->execute();
    $stmt->close();

    header("Location: sub_products.php");
    exit();
}

/* =========================
   DELETE SUB PRODUCT
========================= */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);

    $result = mysqli_query($conn, "SELECT image FROM sub_products WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
    if($row && $row['image'] != '' && file_exists("../uploads/sub_products/".$row['image'])){
        unlink("../uploads/sub_products/".$row['image']);
    }

    $stmt = $conn->prepare("DELETE FROM sub_products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: sub_products.php");
    exit();
}

/* =========================
   FETCH DATA
========================= */
$products = mysqli_query($conn,"SELECT sub_products.*, categories.name AS category_name
                                 FROM sub_products
                                 JOIN categories ON sub_products.category_id = categories.id
                                 ORDER BY sub_products.id DESC");

$categories = mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Sub Products</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:#eef2f7; overflow-x:hidden; }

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
.content { margin-left:250px; padding:30px; transition: margin-left 0.3s ease; max-width:100%; box-sizing:border-box; }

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

/* Mobile Header */
.mobile-header { display:none; }

/* Form Fields */
.form-group { margin-bottom:15px; text-align:left; }
.form-group label { font-weight:600; color:#1e3a8a; margin-bottom:5px; display:block; }
.form-control { border-radius:8px; padding:10px 12px; box-shadow:inset 0 2px 5px rgba(0,0,0,0.05); width:100%; }

/* Mobile Sub Product Popup */
.mobile-popup {
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%) scale(0.9);
    width:90%;
    max-width:450px;
    background:#fff;
    padding:25px 20px;
    border-radius:16px;
    box-shadow:0 12px 30px rgba(0,0,0,0.25);
    z-index:1200;
    display:none;
    opacity:0;
    text-align:left;
    transition: all 0.3s ease;
}
.mobile-popup.show { display:block; opacity:1; transform:translate(-50%,-50%) scale(1); }
.mobile-popup .close-btn { position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#444; transition: color 0.2s ease; }
.mobile-popup .close-btn:hover { color:#1e3a8a; }
.mobile-popup h5 { margin-bottom:20px; font-weight:600; color:#1e3a8a; text-align:center; }
.mobile-popup form button { border-radius:8px; font-weight:500; padding:10px; margin-top:10px; width:100%; }

/* Force full width for all form elements in mobile popup */
.mobile-popup form select,
.mobile-popup form input[type="text"],
.mobile-popup form input[type="file"] {
    width:100% !important;
    margin-bottom:10px;
}

/* Responsive */
@media(max-width:992px){
    .mobile-header { display:flex; justify-content:space-between; align-items:center; background:#1e3a8a; color:#fff; padding:15px; position:fixed; width:100%; top:0; left:0; z-index:1102; }
    .sidebar { left:-250px; position:fixed; top:0; height:100%; overflow-y:auto; z-index:1103; }
    .sidebar.show { left:0; }
    .overlay.show { display:block; }
    .content { margin-left:0; padding:100px 15px 15px; }

    .desktop-form { display:none; }

    /* Mobile stacked table/cards */
    table, thead, tbody, th, td, tr { display:block; width:100%; }
    thead tr { display:none; }
    tbody tr { margin-bottom:15px; border-radius:12px; background:#fff; box-shadow:0 4px 12px rgba(0,0,0,0.05); padding:15px; transition: all 0.2s ease; text-align:left; }
    td { display:flex; flex-direction:column; align-items:flex-start; justify-content:flex-start; text-align:left; padding:8px 0; border-bottom:1px solid #eee; white-space:normal; word-break:break-word; }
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
    <h5 class="m-0">Admin Panel</h5>
    <button class="btn btn-primary btn-sm" onclick="openPopup()">Add Sub Product</button>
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
    <h5>Add Sub Product</h5>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Select Category</label>
            <select name="sub_category" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php mysqli_data_seek($categories,0); while($cat = mysqli_fetch_assoc($categories)){ ?>
                    <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Sub Product Name</label>
            <input type="text" name="sub_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Sub Product Image</label>
            <input type="file" name="sub_image" class="form-control">
        </div>
        <button type="submit" name="add_sub_product" class="btn btn-primary">Add Sub Product</button>
    </form>
</div>

<!-- Content -->
<div class="content">

<div class="card-box desktop-form">
<h5>Add Sub Product</h5>
<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Select Category</label>
        <select name="sub_category" class="form-control" required>
            <option value="">-- Select Category --</option>
            <?php mysqli_data_seek($categories,0); while($cat = mysqli_fetch_assoc($categories)){ ?>
                <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
            <?php } ?>
        </select>
    </div>
    <div class="form-group">
        <label>Sub Product Name</label>
        <input type="text" name="sub_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Sub Product Image</label>
        <input type="file" name="sub_image" class="form-control">
    </div>
    <button type="submit" name="add_sub_product" class="btn btn-primary">Add Sub Product</button>
</form>
</div>

<div class="card-box">
<h5>All Sub Products</h5>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>ID</th>
<th>Category</th>
<th>Name</th>
<th>Image</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($products)){ ?>
<tr>
<td data-label="ID"><?= $row['id']; ?></td>
<td data-label="Category"><?= $row['category_name']; ?></td>
<td data-label="Name"><?= $row['name']; ?></td>
<td data-label="Image">
    <?php if($row['image'] != ''){ ?>
        <img src="../uploads/sub_products/<?= $row['image']; ?>" alt="<?= $row['name']; ?>">
    <?php } ?>
</td>
<td data-label="Action">
    <a href="edit_sub_product.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
    <a href="sub_products.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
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
    if(window.innerWidth <= 992 && mobileButton){
        mobileButton.addEventListener("click", openPopup);
    }
});
</script>

</body>
</html>