<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$success_msg = '';
$error_msg = '';

if(isset($_POST['add_category'])){
    $name = mysqli_real_escape_string($conn, $_POST['category_name']);

    $category_image = '';
    if(isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0){
        $category_image = time().'_'.basename($_FILES['category_image']['name']);
        move_uploaded_file($_FILES['category_image']['tmp_name'], "../uploads/".$category_image);
    }

    $sql = "INSERT INTO categories (name, category_image)
            VALUES ('$name', '$category_image')";

    if(mysqli_query($conn, $sql)){
        $success_msg = "Category added successfully!";
    } else {
        $error_msg = "Error: ".mysqli_error($conn);
    }
}

$categories = mysqli_fetch_all(
    mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC"),
    MYSQLI_ASSOC
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Categories</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body {
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#eef2f7;
    overflow-x:hidden;
}

/* Sidebar */
.sidebar {
    width:250px;
    height:100vh;
    background:#1e3a8a;
    color:#fff;
    position:fixed;
    top:0;
    left:0;
    transition:0.3s ease;
    z-index:1001;
}
.sidebar .logos {
    text-align:center;
    padding:20px 0;
    border-bottom:1px solid rgba(255,255,255,0.2);
}
.sidebar img { height:35px; }
.sidebar h4 { text-align:center; margin:20px 0; }
.sidebar a {
    display:flex;
    align-items:center;
    padding:12px 20px;
    color:#fff;
    text-decoration:none;
    margin:5px 10px;
    border-radius:8px;
    transition:0.3s;
}
.sidebar a:hover, .sidebar a.active { background:#2563eb; }
.sidebar a i { margin-right:10px; }

/* Overlay */
.overlay {
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.4);
    display:none;
    z-index:1000;
    transition:0.3s ease;
}

/* Content */
.content {
    margin-left:250px;
    padding:30px;
    transition:0.3s;
    max-width:100%;
    box-sizing:border-box;
}

/* Card Box */
.card-box {
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    margin-bottom:30px;
    text-align:left;
}

/* Table */
.table-wrapper { overflow-x:auto; }
table {
    width:100%;
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}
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

/* Mobile Popup */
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

/* Mobile Responsive */
@media(max-width:992px){
    .mobile-header { display:flex; justify-content:space-between; align-items:center; background:#1e3a8a; color:#fff; padding:15px; position:fixed; width:100%; top:0; left:0; z-index:1102; }
    .sidebar { left:-250px; position:fixed; top:0; height:100%; overflow-y:auto; z-index:1103; }
    .sidebar.show { left:0; }
    .overlay.show { display:block; }
    .content { margin-left:0; padding:100px 15px 15px; }

    /* Desktop form hide */
    .desktop-form { display:none; }

    /* Table to card view */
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
    <button class="btn btn-primary btn-sm" onclick="openPopup()">Add Category</button>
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
    <h5>Add Category</h5>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="category_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Category Image</label>
            <input type="file" name="category_image" class="form-control">
        </div>
        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
    </form>
</div>

<!-- Content -->
<div class="content">

<?php if($success_msg): ?>
<div class="alert alert-success"><?= $success_msg; ?></div>
<?php endif; ?>
<?php if($error_msg): ?>
<div class="alert alert-danger"><?= $error_msg; ?></div>
<?php endif; ?>

<div class="card-box desktop-form">
<h5>Add Category</h5>
<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Category Name</label>
        <input type="text" name="category_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Category Image</label>
        <input type="file" name="category_image" class="form-control">
    </div>
    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
</form>
</div>

<div class="card-box">
<h5>All Categories</h5>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Image</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach($categories as $cat): ?>
<tr>
<td data-label="ID"><?= $cat['id']; ?></td>
<td data-label="Name"><?= $cat['name']; ?></td>
<td data-label="Image">
<?php if($cat['category_image']) echo '<img src="../uploads/'.$cat['category_image'].'" alt="'.$cat['name'].'">'; ?>
</td>
<td data-label="Action">
    <a href="edit_category.php?id=<?= $cat['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
    <a href="delete_category.php?id=<?= $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?')"><i class="bi bi-trash"></i></a>
</td>
</tr>
<?php endforeach; ?>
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
</script>

</body>
</html>