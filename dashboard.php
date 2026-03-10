<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

function getCount($conn, $table){
    $check = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if(mysqli_num_rows($check) > 0){
        $countQuery = mysqli_query($conn, "SELECT COUNT(*) as total FROM $table");
        $row = mysqli_fetch_assoc($countQuery);
        return $row['total'];
    } else {
        return 0;
    }
}

$category_count     = getCount($conn, "categories");
$subcategory_count  = getCount($conn, "sub_products");
$product_count      = getCount($conn, "product_details"); 
$brand_count        = getCount($conn, "brands");
$inquiries_count    = getCount($conn, "inquiries");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body {
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background:#eef2f7;
}

.wrapper {
    display:flex;
}

/* Sidebar */
.sidebar {
    width:250px;
    min-height:100vh;
    background:#1e3a8a;
    color:#fff;
    padding-top:20px;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    display:flex;
    flex-direction:column;
    transition:0.3s;
}

.sidebar.closed {
    transform:translateX(-100%);
}

.logos {
    text-align:center;
    padding:25px 0 20px;
    border-bottom:1px solid rgba(255,255,255,0.2);
    margin-bottom:20px;
}

.logos img {
    height:35px;
}

.sidebar h4 {
    text-align:center;
    margin-bottom:20px;
    font-size:1.1rem;
}

.sidebar a {
    display:flex;
    align-items:center;
    padding:14px 20px;
    margin:5px 12px;
    border-radius:8px;
    color:#fff;
    text-decoration:none;
    font-size:15px;
    transition:0.3s;
}

.sidebar a i {
    margin-right:10px;
    font-size:18px;
}

.sidebar a:hover,
.sidebar a.active {
    background:#2563eb;
}

.sidebar .text-danger {
    color:#f87171;
}

/* Content */
.content {
    flex:1;
    padding:30px;
    margin-left:250px;
    transition:0.3s;
}

.topbar {
    background:#fff;
    padding:18px 25px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.05);
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

/* Cards */
.dashboard-card {
    background:#fff;
    border-radius:15px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
    padding:30px;
    text-align:center;
    transition:0.3s;
}

.dashboard-card:hover {
    transform:translateY(-5px);
}

.dashboard-card h6 {
    font-size:15px;
    color:#6b7280;
}

.dashboard-card h2 {
    font-size:28px;
    font-weight:700;
}

.dashboard-card i {
    font-size:32px;
    margin-bottom:10px;
    color:#1e3a8a;
}

/* Toggle */
.toggle-btn {
    display:none;
    font-size:28px;
    cursor:pointer;
}

/* Responsive */
@media(max-width:992px){

    .content {
        margin-left:0;
        padding:20px;
    }

    .sidebar {
        transform:translateX(-100%);
    }

    .sidebar.open {
        transform:translateX(0);
    }

    .toggle-btn {
        display:block;
        margin-bottom:15px;
    }
}

/* Optional: Slight mobile font tuning */
@media(max-width:768px){

    .dashboard-card {
        padding:25px;
    }

    .dashboard-card h2 {
        font-size:26px;
    }
}
</style>
</head>

<body>

<div class="wrapper">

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

    <!-- Main -->
    <div class="content">

        <span class="toggle-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </span>

        <div class="topbar">
            <h5 class="mb-0">Dashboard Overview</h5>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>

        <div class="row g-4">

            <!-- 1 CARD PER ROW ON MOBILE -->
            <div class="col-lg-3 col-md-4 col-12">
                <a href="categories.php" class="text-decoration-none">
                    <div class="dashboard-card">
                        <i class="bi bi-list-ul"></i>
                        <h6>Categories</h6>
                        <h2><?= $category_count; ?></h2>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-12">
                <a href="sub_products.php" class="text-decoration-none">
                    <div class="dashboard-card">
                        <i class="bi bi-box-seam"></i>
                        <h6>Sub Products</h6>
                        <h2><?= $subcategory_count; ?></h2>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-12">
                <a href="sub_product_list.php" class="text-decoration-none">
                    <div class="dashboard-card">
                        <i class="bi bi-card-list"></i>
                        <h6>Product Details</h6>
                        <h2><?= $product_count; ?></h2>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-12">
                <a href="inquiries.php" class="text-decoration-none">
                    <div class="dashboard-card">
                        <i class="bi bi-envelope"></i>
                        <h6>Inquiries</h6>
                        <h2><?= $inquiries_count; ?></h2>
                    </div>
                </a>
            </div>

            <div class="col-lg-3 col-md-4 col-12">
                <a href="brand.php" class="text-decoration-none">
                    <div class="dashboard-card">
                        <i class="bi bi-tags"></i>
                        <h6>Brands</h6>
                        <h2><?= $brand_count; ?></h2>
                    </div>
                </a>
            </div>

        </div>

    </div>
</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("open");
}
</script>

</body>
</html>