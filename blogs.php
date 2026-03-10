<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* DELETE Blog */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $blog = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM blogs WHERE id=$id"));
    if($blog['image']) unlink("../assets/img/uploads/blogs/".$blog['image']);
    mysqli_query($conn,"DELETE FROM blogs WHERE id=$id");
    header("Location: blogs.php");
    exit();
}

/* ADD Blog */
$success_msg = '';
$error_msg = '';
if(isset($_POST['submit'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $slug = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title));
    $content = mysqli_real_escape_string($conn, $_POST['content']);

    $target_dir = "../assets/img/uploads/blogs/";
    if(!is_dir($target_dir)) mkdir($target_dir,0777,true);

    $image = "";
    if(!empty($_FILES['image']['name'])){
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],$target_dir.$image);
    }

    if(mysqli_query($conn,"INSERT INTO blogs (title, slug, content, image) VALUES ('$title','$slug','$content','$image')")){
        $success_msg = "Blog added successfully!";
    } else {
        $error_msg = "Error: ".mysqli_error($conn);
    }
}

/* Fetch blogs */
$blogs = mysqli_query($conn,"SELECT * FROM blogs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Blogs</title>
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
    overflow-y:auto;
}
.sidebar .logos { text-align:center; padding:20px 0; border-bottom:1px solid rgba(255,255,255,0.2); }
.sidebar img { height:35px; }
.sidebar h4 { text-align:center; margin:20px 0; }
.sidebar a { display:flex; align-items:center; padding:12px 20px; color:#fff; text-decoration:none; margin:5px 10px; border-radius:8px; transition:0.3s; }
.sidebar a:hover, .sidebar a.active { background:#2563eb; }
.sidebar a i { margin-right:10px; }

/* Overlay */
.overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); display:none; z-index:1000; transition:0.3s ease; }

/* Content */
.content { margin-left:250px; padding:30px; transition:0.3s; max-width:100%; box-sizing:border-box; }

/* Card Box */
.card-box { background:#fff; padding:25px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.05); margin-bottom:30px; text-align:left; }

/* Table */
.table-wrapper { overflow-x:auto; }
table { width:100%; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.05); }
table thead { background:#1e3a8a; color:#fff; }
table th, table td { padding:12px 15px; border:none; text-align:center; word-break:break-word; }
table td[data-label="Title"] { text-align:left; } /* desktop title left-align */
table td[data-label="ID"], table th:nth-child(1) { width:50px; text-align:center; }
table img { max-width:50px; height:auto; display:block; margin:0 auto; }

.btn-primary { background:#1e3a8a; border:none; }
.btn-primary:hover { background:#2563eb; }
.btn-danger { background:#dc3545; border:none; }

/* Form Fields */
.form-group { margin-bottom:15px; text-align:left; }
.form-group label { font-weight:600; color:#1e3a8a; margin-bottom:5px; display:block; }
.form-control { border-radius:8px; padding:10px 12px; box-shadow:inset 0 2px 5px rgba(0,0,0,0.05); width:100%; }

/* Mobile Header */
.mobile-header { display:none; justify-content:space-between; align-items:center; background:#1e3a8a; color:#fff; padding:15px; position:fixed; width:100%; top:0; left:0; z-index:1102; }
.mobile-header h5 { margin:0; font-size:16px; font-weight:600; }
.mobile-header .btn { font-size:14px; }

/* Mobile Popup */
.mobile-popup {
    position:fixed; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.9);
    width:90%; max-width:450px; background:#fff; padding:25px 20px; border-radius:16px; box-shadow:0 12px 30px rgba(0,0,0,0.25);
    z-index:1200; display:none; opacity:0; text-align:left; transition: all 0.3s ease;
}
.mobile-popup.show { display:block; opacity:1; transform:translate(-50%,-50%) scale(1); }
.mobile-popup .close-btn { position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#444; transition: color 0.2s ease; }
.mobile-popup .close-btn:hover { color:#1e3a8a; }
.mobile-popup h5 { margin-bottom:20px; font-weight:600; color:#1e3a8a; text-align:center; }
.mobile-popup form button { border-radius:8px; font-weight:500; padding:10px; margin-top:10px; width:100%; }
.mobile-popup form select,
.mobile-popup form input[type="text"],
.mobile-popup form textarea,
.mobile-popup form input[type="file"] { width:100% !important; margin-bottom:10px; }

/* Mobile Responsive */
@media(max-width:992px){
    .mobile-header { display:flex; }
    .sidebar { left:-250px; position:fixed; top:0; height:100%; overflow-y:auto; z-index:1103; }
    .sidebar.show { left:0; }
    .overlay.show { display:block; }
    .content { margin-left:0; padding:100px 15px 15px; }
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
    <h5 class="m-0">Admin Panel - Blogs</h5>
    <button class="btn btn-primary btn-sm" onclick="openPopup()">Add Blog</button>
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
    <h5>Add New Blog</h5>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Blog Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Content</label>
            <textarea name="content" class="form-control" rows="6" required></textarea>
        </div>
        <div class="form-group">
            <label>Blog Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Add Blog</button>
    </form>
</div>

<div class="content">
<?php if($success_msg): ?><div class="alert alert-success"><?= $success_msg; ?></div><?php endif; ?>
<?php if($error_msg): ?><div class="alert alert-danger"><?= $error_msg; ?></div><?php endif; ?>

<!-- Desktop Add Blog Form -->
<div class="card-box desktop-form">
<h5>Add New Blog</h5>
<form method="POST" enctype="multipart/form-data">
    <div class="form-group">
        <label>Blog Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="6" required></textarea>
    </div>
    <div class="form-group">
        <label>Blog Image</label>
        <input type="file" name="image" class="form-control">
    </div>
    <button type="submit" name="submit" class="btn btn-primary">Add Blog</button>
</form>
</div>

<!-- All Blogs Table -->
<div class="card-box">
<h5>All Blogs</h5>
<div class="table-wrapper">
<table>
<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Image</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($blogs)){ ?>
<tr>
<td data-label="ID"><?= $row['id'] ?></td>
<td data-label="Title"><?= htmlspecialchars($row['title']) ?></td>
<td data-label="Image"><?php if($row['image']){ ?><img src="../assets/img/uploads/blogs/<?= $row['image'] ?>" /><?php } ?></td>
<td data-label="Date"><?= $row['created_at'] ?></td>
<td data-label="Action">
<a href="edit_blog.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i></a>
<a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this blog?')"><i class="bi bi-trash"></i></a>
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