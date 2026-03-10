<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$success_msg = '';
$error_msg = '';

/* ADD BRAND */
if(isset($_POST['add_brand'])){
    $category_id = intval($_POST['category_id']);
    $image = '';

    if(isset($_FILES['brand_image']) && $_FILES['brand_image']['error'] == 0){
        if(!is_dir("../uploads/brands")) mkdir("../uploads/brands",0777,true);
        $image = time().'_'.basename($_FILES['brand_image']['name']);
        move_uploaded_file($_FILES['brand_image']['tmp_name'], "../uploads/brands/".$image);
    }

    $stmt = $conn->prepare("INSERT INTO brands (category_id, brand_image) VALUES (?, ?)");
    $stmt->bind_param("is", $category_id, $image);
    $stmt->execute();
    $stmt->close();

    $success_msg = "Brand added successfully!";
}

/* DELETE BRAND */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT brand_image FROM brands WHERE id=$id");
    $row = $res->fetch_assoc();
    if($row && $row['brand_image'] != '' && file_exists("../uploads/brands/".$row['brand_image'])){
        unlink("../uploads/brands/".$row['brand_image']);
    }
    $stmt = $conn->prepare("DELETE FROM brands WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $stmt->close();
    header("Location: brand.php");
    exit();
}

$brands = $conn->query("SELECT brands.*, categories.name AS category_name
                        FROM brands
                        JOIN categories ON brands.category_id = categories.id
                        ORDER BY brands.id DESC");

$categories = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Brands</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body{margin:0;font-family:'Segoe UI',sans-serif;background:#eef2f7;overflow-x:hidden}

/* Sidebar same as Categories */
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
.sidebar .logos { text-align:center; padding:20px 0; border-bottom:1px solid rgba(255,255,255,0.2);}
.sidebar img{height:35px;}
.sidebar h4{text-align:center;margin:20px 0;}
.sidebar a{display:flex;align-items:center;padding:12px 20px;color:#fff;text-decoration:none;margin:5px 10px;border-radius:8px;transition:0.3s;}
.sidebar a:hover, .sidebar a.active{background:#2563eb;}
.sidebar a i{margin-right:10px;}

/* Overlay */
.overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);display:none;z-index:1000;transition:0.3s ease;}
.overlay.show{display:block;}

/* Content */
.content{margin-left:250px;padding:30px;transition:0.3s;max-width:100%;box-sizing:border-box;}

/* Card Box */
.card-box{background:#fff;padding:25px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.05);margin-bottom:30px;text-align:left;}

/* Table */
.table-wrapper{overflow-x:auto;}
table{width:100%;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(0,0,0,0.05);}
table thead{background:#1e3a8a;color:#fff;}
table th, table td{padding:12px;border:none;text-align:center;word-break:break-word;}
table img{max-width:50px;height:auto;display:block;margin:0 auto;}
.btn-primary{background:#1e3a8a;border:none;}
.btn-primary:hover{background:#2563eb;}

/* Form Fields */
.form-group{margin-bottom:15px;text-align:left;}
.form-group label{font-weight:600;color:#1e3a8a;margin-bottom:5px;display:block;}
.form-control{border-radius:8px;padding:10px 12px;box-shadow:inset 0 2px 5px rgba(0,0,0,0.05);width:100%;}

/* Mobile Header */
.mobile-header{display:none;}

/* Mobile Popup */
.mobile-popup{position:fixed;top:50%;left:50%;transform:translate(-50%,-50%) scale(0.9);width:90%;max-width:450px;background:#fff;padding:25px 20px;border-radius:16px;box-shadow:0 12px 30px rgba(0,0,0,0.25);z-index:1200;display:none;opacity:0;text-align:left;transition: all 0.3s ease;}
.mobile-popup.show{display:block;opacity:1;transform:translate(-50%,-50%) scale(1);}
.mobile-popup .close-btn{position:absolute;top:10px;right:15px;font-size:24px;cursor:pointer;color:#444;transition: color 0.2s;}
.mobile-popup .close-btn:hover{color:#1e3a8a;}
.mobile-popup h5{margin-bottom:20px;font-weight:600;color:#1e3a8a;text-align:center;}
.mobile-popup form button{border-radius:8px;font-weight:500;padding:10px;margin-top:10px;width:100%;}
.mobile-popup form select, .mobile-popup form input[type="file"]{width:100% !important;margin-bottom:10px;}

/* Mobile Responsive */
@media(max-width:992px){
    .mobile-header{display:flex;justify-content:space-between;align-items:center;background:#1e3a8a;color:#fff;padding:15px;position:fixed;width:100%;top:0;left:0;z-index:1102;}
    .sidebar{left:-250px;position:fixed;top:0;height:100%;overflow-y:auto;z-index:1103;}
    .sidebar.show{left:0;}
    .overlay.show{display:block;}
    .content{margin-left:0;padding:100px 15px 15px;}
    .desktop-form{display:none;}

    /* Table to card */
    table,thead,tbody,th,td,tr{display:block;width:100%;}
    thead tr{display:none;}
    tbody tr{margin-bottom:15px;border-radius:12px;background:#fff;box-shadow:0 4px 12px rgba(0,0,0,0.05);padding:15px;transition:all 0.2s ease;text-align:left;}
    td{display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-start;text-align:left;padding:8px 0;border-bottom:1px solid #eee;white-space:normal;word-break:break-word;}
    td:last-child{border-bottom:none;}
    td::before{content: attr(data-label); font-weight:bold; margin-bottom:3px; color:#1e3a8a;}
    table img{max-width:100px;height:auto;margin:5px 0;}
}
@media(min-width:993px){.desktop-form{display:block;}}
</style>
</head>
<body>

<!-- Mobile Header -->
<div class="mobile-header">
    <i class="bi bi-list" onclick="openSidebar()"></i>
    <h5 class="m-0">Admin Panel</h5>
    <button class="btn btn-primary btn-sm" onclick="openPopup()">Add Brand</button>
</div>

<div class="overlay" id="overlay" onclick="closeAll()"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="logos"><img src="../assets/img/logo/logo1.png" alt="Logo"></div>
    <h4>Admin Panel</h4>
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="categories.php"><i class="bi bi-list-ul"></i> Categories</a>
    <a href="sub_products.php"><i class="bi bi-box-seam"></i> Sub Products</a>
    <a href="sub_product_list.php"><i class="bi bi-card-list"></i> Product Details</a>
    <a href="brand.php" class="active"><i class="bi bi-tags"></i> Brands</a>
    <a href="inquiries.php"><i class="bi bi-envelope"></i> Inquiries</a>
    <a href="blogs.php"><i class="bi bi-journal-text"></i> Blogs</a>
    <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- Mobile Popup Form -->
<div class="mobile-popup" id="popup">
    <span class="close-btn" onclick="closePopup()">&times;</span>
    <h5>Add Brand</h5>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Select Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                <?php while($cat = $categories->fetch_assoc()){ ?>
                <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Brand Image</label>
            <input type="file" name="brand_image" class="form-control">
        </div>
        <button type="submit" name="add_brand" class="btn btn-primary">Add Brand</button>
    </form>
</div>

<!-- Content -->
<div class="content">
<?php if($success_msg): ?><div class="alert alert-success"><?= $success_msg; ?></div><?php endif; ?>

<div class="card-box desktop-form">
<h5>Add Brand</h5>
<form method="POST" enctype="multipart/form-data">
    <select name="category_id" class="form-control mb-3" required>
        <option value="">Select Category</option>
        <?php $categories->data_seek(0); while($cat = $categories->fetch_assoc()){ ?>
        <option value="<?= $cat['id']; ?>"><?= $cat['name']; ?></option>
        <?php } ?>
    </select>
    <input type="file" name="brand_image" class="form-control mb-3">
    <button type="submit" name="add_brand" class="btn btn-primary">Add Brand</button>
</form>
</div>

<div class="card-box">
<h5>All Brands</h5>
<div class="table-wrapper">
<table>
<thead>
<tr><th>ID</th><th>Category</th><th>Image</th><th>Action</th></tr>
</thead>
<tbody>
<?php while($row = $brands->fetch_assoc()){ ?>
<tr>
<td data-label="ID"><?= $row['id']; ?></td>
<td data-label="Category"><?= $row['category_name']; ?></td>
<td data-label="Image"><?php if($row['brand_image']) echo '<img src="../uploads/brands/'.$row['brand_image'].'">'; ?></td>
<td data-label="Action">
<a href="edit_brand.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i></a>
<a href="brand.php?delete=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this brand?')"><i class="bi bi-trash"></i></a>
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
</script>

</body>
</html>