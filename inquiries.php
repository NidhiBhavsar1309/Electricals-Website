<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM inquiries ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Inquiries</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
body { margin:0; font-family:'Segoe UI',sans-serif; background:#eef2f7; overflow-x:hidden; }

/* Sidebar */
.sidebar {
    width:250px;
    min-height:100vh;
    background:#1e3a8a;
    color:#fff;
    padding-top:20px;
    position:fixed;
    left:0;
    top:0;
    transition:0.3s;
    z-index:1101;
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
    z-index:1100;
}
.overlay.show { display:block; }

/* Content */
.content {
    margin-left:250px;
    padding:30px;
    transition:0.3s;
}

/* Card */
.card-box {
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.05);
}

/* Table */
.table-wrapper { overflow-x:auto; }
table { width:100%; }
thead { background:#1e3a8a; color:#fff; }
th, td {
    padding:12px;
    border:none;
    text-align:center;
}
tr:hover { background:#f9f9f9; }

.reply-btn {
    padding:6px 14px;
    background:#1e3a8a;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    font-size:13px;
}
.reply-btn:hover { background:#2563eb; }

/* Mobile Header */
.mobile-header {
    display:none;
}

/* Responsive */
@media(max-width:992px){

    .mobile-header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        background:#1e3a8a;
        color:#fff;
        padding:15px;
        position:fixed;
        width:100%;
        top:0;
        left:0;
        z-index:1102;
    }

    .sidebar {
        left:-250px;
        position:fixed;
        height:100%;
        overflow-y:auto;
        z-index:1103;
    }

    .sidebar.show { left:0; }

    .content {
        margin-left:0;
        padding:90px 15px 15px;
    }

    /* Mobile Table Cards */
    table, thead, tbody, th, td, tr {
        display:block;
        width:100%;
    }

    thead { display:none; }

    tbody tr {
        margin-bottom:15px;
        border-radius:12px;
        background:#fff;
        box-shadow:0 4px 12px rgba(0,0,0,0.05);
        padding:15px;
        text-align:left;
    }

    td {
        padding:8px 0;
        border-bottom:1px solid #eee;
        text-align:left;
    }

    td:last-child { border-bottom:none; }

    td::before {
        content: attr(data-label);
        font-weight:bold;
        display:block;
        margin-bottom:3px;
        color:#1e3a8a;
    }
}
</style>
</head>

<body>

<!-- Mobile Header -->
<div class="mobile-header">
    <i class="bi bi-list" onclick="openSidebar()"></i>
    <h5 class="m-0">Customer Inquiries</h5>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>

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

<!-- Content -->
<div class="content">

<div class="card-box">
<h5 class="mb-4">All Customer Inquiries</h5>

<div class="table-wrapper">
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Product</th>
<th>Quantity</th>
<th>Message</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
<td data-label="ID"><?= $row['id'] ?></td>
<td data-label="Name"><?= htmlspecialchars($row['name'] ?? '') ?></td>

<td data-label="Email"><?= htmlspecialchars($row['email'] ?? '') ?></td>
<td data-label="Mobile"><?= htmlspecialchars($row['mobile'] ?? '') ?></td>
<td data-label="Product"><?= htmlspecialchars($row['product'] ?? '') ?></td>
<td data-label="Quantity"><?= htmlspecialchars($row['quantity'] ?? '') ?></td>
<td data-label="Message"><?= nl2br(htmlspecialchars($row['message'] ?? '')) ?></td>
<td data-label="Date"><?= $row['created_at'] ?></td>
<td data-label="Action">
<?php
$to = $row['email'] ?? '';
$subject = "Reply to Your Inquiry";
$body = "Hello {$row['name']},

Thank you for contacting us regarding {$row['product']}.

We will get back to you shortly.

Regards,
Kabra Electricals";
?>
<a class="reply-btn"
href="mailto:<?= $to ?>?subject=<?= urlencode($subject) ?>&body=<?= urlencode($body) ?>">
Reply
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</div>

</div>
</div>

<script>
function openSidebar(){
    document.getElementById("sidebar").classList.add("show");
    document.getElementById("overlay").classList.add("show");
}

function closeSidebar(){
    document.getElementById("sidebar").classList.remove("show");
    document.getElementById("overlay").classList.remove("show");
}
</script>

</body>
</html>