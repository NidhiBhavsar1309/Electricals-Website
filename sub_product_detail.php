<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include("config/db.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'product_details'");
if(!$table_check || mysqli_num_rows($table_check) == 0){
    die("Error: Table 'product_details' does not exist in the database.");
}

$product_query = mysqli_query($conn, "
    SELECT pd.*, 
           sp.name AS sub_product_name,
           sp.category_id,
           c.name AS category_name
    FROM product_details pd
    JOIN sub_products sp ON pd.sub_product_id = sp.id
    JOIN categories c ON sp.category_id = c.id
    WHERE pd.sub_product_id = '$id'
");

if(!$product_query){
    die("Query failed: " . mysqli_error($conn));
}

$product = mysqli_fetch_assoc($product_query);
if(!$product){
    die("Product not found");
}

$key_features = array_filter(array_map('trim', explode("\n", $product['key_features'])));

$tech_specs = [];
if(!empty($product['technical_specifications'])){
    $json_decode = json_decode($product['technical_specifications'], true);
    if(is_array($json_decode)){
        $tech_specs = $json_decode;
    } else {
        libxml_use_internal_errors(true);
        $doc = new DOMDocument();
        $doc->loadHTML($product['technical_specifications']);
        $rows = $doc->getElementsByTagName('tr');
        foreach($rows as $row){
            $cols = $row->getElementsByTagName('td');
            if($cols->length == 2){
                $tech_specs[] = [
                    'spec' => $cols->item(0)->nodeValue,
                    'detail' => $cols->item(1)->nodeValue
                ];
            }
        }
    }
}

$related_images = [];
if(!empty($product['related_products'])){
    $related_images = array_filter(array_map('trim', explode(',', $product['related_products'])));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($product['sub_product_name']) ?> | Kabra Electricals</title>

<link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/plugins/aos.css">
<link rel="stylesheet" href="assets/css/plugins/fontawesome.css">
<link rel="stylesheet" href="assets/css/plugins/magnific-popup.css">
<link rel="stylesheet" href="assets/css/plugins/mobile.css">
<link rel="stylesheet" href="assets/css/plugins/owlcarousel.min.css">
<link rel="stylesheet" href="assets/css/plugins/sidebar.css">
<link rel="stylesheet" href="assets/css/plugins/slick-slider.css">
<link rel="stylesheet" href="assets/css/plugins/nice-select.css">
<link rel="stylesheet" href="assets/css/main.css">
<link rel="stylesheet" href="assets/css/header.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
font-family:'Poppins',sans-serif;
background:#ffffff;
color:#333;
}

.sp2{
padding:80px 0;
}

/* PRODUCT IMAGE */

.product-img{
width:100%;
height:480px;
object-fit:cover;
border-radius:8px;
border:1px solid #eee;
padding:10px;
background:#fff;
transition:0.3s;
}

.product-img:hover{
transform:scale(1.02);
box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

/* PRODUCT INFO */

.product-info h2{
font-size:28px;
font-weight:600;
margin-bottom:15px;
color:#111;
}

.product-info p{
font-size:15px;
line-height:1.7;
margin-bottom:20px;
color:#555;
}

/* QUANTITY */

.qty-box label{
font-weight:500;
margin-bottom:6px;
display:block;
}

.qty-box input{
max-width:150px;
}

/* BUTTON */

.header-btn1{
display:inline-flex;
align-items:center;
gap:8px;
background:#d60000;
color:#fff;
padding:10px 22px;
border-radius:5px;
text-decoration:none;
font-size:14px;
font-weight:600;
transition:0.3s;
}

.header-btn1:hover{
background:#c20000;
color:#fff;
}

/* KEY FEATURES */

.features-box{
margin-top:25px;
}

.features-box h4{
font-size:18px;
font-weight:600;
margin-bottom:15px;
}

.features-box ul{
padding-left:18px;
}

.features-box li{
margin-bottom:8px;
font-size:14px;
color:#444;
}

/* SPEC TABLE */

.spec-table{
width:100%;
border-collapse:collapse;
margin-top:25px;
background:#fff;
}

.spec-table th{
background:#f6f6f6;
font-weight:600;
font-size:14px;
padding:12px;
border:1px solid #e5e5e5;
}

.spec-table td{
padding:12px;
border:1px solid #e5e5e5;
font-size:14px;
}

/* RELATED PRODUCTS */

.related-product img{
width:100%;
height:200px;
object-fit:cover;
border-radius:6px;
border:1px solid #eee;
padding:5px;
background:#fff;
transition:0.3s;
}

.related-product img:hover{
transform:scale(1.05);
box-shadow:0 6px 18px rgba(0,0,0,0.15);
}

.related-product{
margin-bottom:25px;
}

/* SECTION TITLE */

.section-title{
font-size:24px;
font-weight:600;
margin-bottom:30px;
text-align:center;
}

/* MOBILE FIX */

@media (max-width:768px){

.container{
padding-left:15px;
padding-right:15px;
}

.product-img{
height:auto;
}

.product-info{
margin-top:25px;
}

.qty-box input{
max-width:100%;
}

}

@media (max-width:768px){

.row{
margin-left:0;
margin-right:0;
}

}
</style>

<script src="assets/js/plugins/jquery-3-6-0.min.js"></script>

</head>

<body class="homepage1-body tg-heading-subheading animation-style3">

<?php include 'header.php'; ?>


<!-- BREADCRUMB -->

<div class="breadcrumb__area breadcrumb__height p-relative">
<div class="container">
<div class="row">
<div class="col-xxl-12">

<div class="breadcrumb__content text-center">

<h3 class="breadcrumb__title">
<?= htmlspecialchars($product['sub_product_name']); ?>
</h3>

<div class="breadcrumb__list d-flex justify-content-center align-items-center flex-wrap gap-2">

<a href="index.php">Home</a>
<span>/</span>

<a href="product.php">Our Products</a>
<span>/</span>

<a href="product.php?category_id=<?= $product['category_id']; ?>">
<?= htmlspecialchars($product['category_name']); ?>
</a>

<span>/</span>

<span><?= htmlspecialchars($product['sub_product_name']); ?></span>

</div>
</div>
</div>
</div>
</div>
</div>


<!-- PRODUCT SECTION -->

<div class="container sp2">

<div class="row align-items-start">

<div class="col-lg-6">

<?php if(!empty($product['main_image'])): ?>
<img src="assets/img/uploads/product_details/<?= $product['main_image'] ?>" class="product-img">
<?php endif; ?>

</div>


<div class="col-lg-6 product-info">

<h2><?= htmlspecialchars($product['sub_product_name']) ?></h2>

<p><?= nl2br(htmlspecialchars($product['short_description'])) ?></p>

<div class="qty-box mb-3">

<label>Quantity</label>

<input type="number" id="quantity" class="form-control" min="1" value="1">

</div>

<a href="#" class="header-btn1 mt-2" id="sendInquiryBtn">
Send Inquiry
<i class="fa-solid fa-arrow-right"></i>
</a>


<div class="features-box">

<h4>Key Features</h4>

<ul>

<?php foreach($key_features as $kf): ?>
<li><?= htmlspecialchars($kf) ?></li>
<?php endforeach; ?>

</ul>

</div>

</div>

</div>

</div>


<!-- TECHNICAL SPECIFICATIONS -->

<?php if(!empty($tech_specs)): ?>

<div class="container sp2">

<h3 class="section-title">Technical Specifications</h3>

<table class="spec-table">

<tr>
<th>Specification</th>
<th>Details</th>
</tr>

<?php foreach($tech_specs as $spec): ?>

<tr>
<td><?= htmlspecialchars($spec['spec']) ?></td>
<td><?= htmlspecialchars($spec['detail']) ?></td>
</tr>

<?php endforeach; ?>

</table>

</div>

<?php endif; ?>


<!-- RELATED PRODUCTS -->

<?php if(!empty($related_images)): ?>

<div class="container sp2 bg-light">

<h3 class="section-title">Related Products</h3>

<div class="row">

<?php foreach($related_images as $ri): ?>

<div class="col-lg-4 col-md-6 related-product">

<img src="assets/img/uploads/product_details/<?= $ri ?>">

</div>

<?php endforeach; ?>

</div>

</div>

<?php endif; ?>


<?php include 'footer.php'; ?>


<script src="assets/js/plugins/bootstrap.min.js"></script>
<script src="assets/js/plugins/fontawesome.js"></script>
<script src="assets/js/plugins/aos.js"></script>
<script src="assets/js/plugins/counter.js"></script>
<script src="assets/js/plugins/gsap.min.js"></script>
<script src="assets/js/plugins/ScrollTrigger.min.js"></script>
<script src="assets/js/plugins/Splitetext.js"></script>
<script src="assets/js/plugins/sidebar.js"></script>
<script src="assets/js/plugins/magnific-popup.js"></script>
<script src="assets/js/plugins/mobilemenu.js"></script>
<script src="assets/js/plugins/owlcarousel.min.js"></script>
<script src="assets/js/plugins/gsap-animation.js"></script>
<script src="assets/js/plugins/nice-select.js"></script>
<script src="assets/js/plugins/slick-slider.js"></script>
<script src="assets/js/plugins/waypoints.js"></script>
<script src="assets/js/main.js"></script>

<script>

AOS.init({ duration:800, once:true });

document.getElementById('sendInquiryBtn').addEventListener('click',function(){

let qty=document.getElementById('quantity').value;

if(qty<1){
alert('Quantity must be at least 1');
return;
}

window.location.href=`inquiry.php?product=<?= urlencode($product['sub_product_name']) ?>&quantity=${qty}`;

});

</script>

</body>
</html>