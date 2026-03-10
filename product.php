<?php
include 'config/db.php';

// Placeholder image
$placeholder = 'assets/img/logo/fav-icon1.png';

// --- Fetch all categories for top menu ---
$allCategoriesResult = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");
$allCategories = $allCategoriesResult ? mysqli_fetch_all($allCategoriesResult, MYSQLI_ASSOC) : [];

// --- Determine current category from URL slug ---
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

if ($category_id == 0 && count($allCategories) > 0) {
    $category_id = $allCategories[0]['id'];
}

$categoryResult = mysqli_query($conn, "SELECT * FROM categories WHERE id=$category_id");
$category = $categoryResult ? mysqli_fetch_assoc($categoryResult) : null;

if (!$category) {
    die("Category not found.");
}

// Fetch current category details

if (!$category) {
    $category = $allCategories[0] ?? ['id'=>0, 'name'=>'Unknown', 'slug'=>'unknown', 'hero_image'=>'', 'types'=>'', 'applications'=>'', 'why_choose'=>''];
}
$category_id = $category['id'] ?? 0;

// --- Fetch sub-products dynamically ---
$subProductsResult = mysqli_query($conn, "SELECT * FROM sub_products WHERE category_id=$category_id ORDER BY id ASC");

// --- Fetch brands dynamically ---
$brandsResult = mysqli_query($conn, "SELECT * FROM brands WHERE category_id=$category_id ORDER BY id ASC");

// --- Split types, applications, why choose for display ---
$types = !empty($category['types']) ? array_filter(array_map('trim', explode("\n", $category['types']))) : [];
$applications = !empty($category['applications']) ? array_filter(array_map('trim', explode("\n", $category['applications']))) : [];
$whyChoose = !empty($category['why_choose']) ? array_filter(array_map('trim', explode("\n", $category['why_choose']))) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($category['name']); ?> | Kabra Electricals</title>

  <!-- Favicon -->
  <link rel="shortcut icon" href="assets/img/logo/fav-icon1.png" type="image/x-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!--===== CSS LINK =======-->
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
   .product-card{
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    text-align:center;
    padding:20px;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    transition:0.3s;
    height:100%;
}

.product-card:hover{
    transform:translateY(-6px);
    box-shadow:0 8px 25px rgba(0,0,0,0.12);
}

.product-img-box{
    width:100%;
    height:220px;
    margin-bottom:15px;
}

.product-img-box img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:8px;
}

.product-content h5{
    font-size:18px;
    font-weight:600;
    margin-bottom:15px;
}

.product-btn{
    display:inline-block;
    background:#ff1e1e;
    color:#fff;
    padding:10px 22px;
    border-radius:6px;
    font-size:14px;
    font-weight:500;
    text-decoration:none;
    transition:0.3s;
}

.product-btn:hover{
    background:#000;
    color:#fff;
}
/* ===== INFO CARDS ===== */

.info-card{
    background:#ffffff;
    padding:30px 25px;
    border-radius:10px;
    text-align:left;   /* changed */
    box-shadow:0 5px 18px rgba(0,0,0,0.08);
    transition:0.3s;
    height:100%;
}
.info-card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,0.12);
}

.info-card h3{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
    text-align:left;
}

.info-card ul{
    list-style:none;
    padding:0;
    margin:0;
}

.info-card ul li{
    padding:6px 0;
    font-size:15px;
    color:#555;
}
.info-card ul li{
    padding:6px 0;
    font-size:15px;
    color:#555;
    text-align:left;
}
.main-title{
    font-size:30px;
    font-weight:700;
    margin-bottom:8px;
}

.sub-title{
    font-size:15px;
    color:#666;
    max-width:600px;
    margin:0 auto;
}

.mb-40{
    margin-bottom:40px;
}
.breadcrumb__height{
padding:20px 0 !important;
}

.breadcrumb__section-title-box{
margin-bottom:5px !important;
}

.breadcrumb__title{
margin-bottom:0 !important;
}
    .brands-row .col { font-weight: 600; letter-spacing: 0.6px; padding: 12px 0; color: #222; }
  </style>
 <!--=====  JS SCRIPT LINK =======-->
  <script src="assets/js/plugins/jquery-3-6-0.min.js"></script>
</head>
<body class="homepage1-body tg-heading-subheading animation-style3">



<!-- ===== TOP HEADER ===== -->
<?php include 'header.php'; ?>



<!-- breadcrumb area start -->
<div class="breadcrumb__area breadcrumb__height p-relative">
   <div class="container">
      <div class="row">
         <div class="col-xxl-12">
            <div class="breadcrumb__content text-center z-index">
               
               <div class="breadcrumb__section-title-box mb-20">
                  <h3 class="breadcrumb__title">
                     <?= htmlspecialchars($category['name']); ?>
                  </h3>
               </div>

               <!-- Breadcrumb Links -->
               <div class="breadcrumb__list d-flex justify-content-center align-items-center flex-wrap gap-2">

                  <a href="index.php" class="breadcrumb-link">Home</a>

                  <span class="breadcrumb-separator">/</span>

                  <a href="product.php" class="breadcrumb-link">Our Products</a>

                  <span class="breadcrumb-separator">/</span>

                  <span class="breadcrumb-current">
                     <?= htmlspecialchars($category['name']); ?>
                  </span>

               </div>

            </div>
         </div>
      </div>
   </div>
</div>
<!-- breadcrumb area end -->
<!-- ===== PRODUCT SECTION TITLE ===== -->
<div class="container text-center" style="margin-top:10px;">
  <div class="section-title">
    <h2 class="main-title"><?php echo htmlspecialchars($category['name']); ?> Products</h2>
    <p class="sub-title">Explore our wide range of high-quality <?php echo htmlspecialchars($category['name']); ?> available at Kabra Electricals.</p>
  </div>
</div>

<!-- ===== PRODUCT IMAGES ===== -->

<div class="service1-section-area pb-0" style="padding-top:20px;">
  <div class="container">
    <div class="row">

      <?php if($subProductsResult && mysqli_num_rows($subProductsResult) > 0):
        while($sub = mysqli_fetch_assoc($subProductsResult)):
           $subImg = !empty($sub['image']) ? 'uploads/sub_products/'.$sub['image'] : $placeholder; ?>
           

        <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in">

          <div class="product-card">

            <div class="product-img-box">
              <img src="<?php echo $subImg; ?>" alt="<?php echo htmlspecialchars($sub['name']); ?>">
            </div>

            <div class="product-content">
              <h5><?php echo htmlspecialchars($sub['name']); ?></h5>

              <a href="sub_product_detail.php?id=<?php echo $sub['id']; ?>" class="product-btn">
                Read More <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>

          </div>

        </div>

      <?php endwhile;
      else: ?>
        <p class="text-center w-100">No products found.</p>
      <?php endif; ?>

    </div>
  </div>
</div>


<!-- ===== THREE COLUMN CONTENT ===== -->
<div class="info-section-area pt-40 pb-40">
  <div class="container">

    <!-- Section Title -->
    <div class="row">
      <div class="col-lg-12 text-center mb-40">
        <h2 class="main-title">Product Information</h2>
        <p class="sub-title">
          Learn more about the types, applications, and advantages of our 
          <?php echo htmlspecialchars($category['name']); ?>.
        </p>
      </div>
    </div>

    <!-- Cards Row -->
    <div class="row">

      <!-- Types -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="info-card">
          <h3>Types We Supply</h3>
          <ul>
            <?php if($types) foreach($types as $t) echo "<li>".htmlspecialchars($t)."</li>"; ?>
          </ul>
        </div>
      </div>

      <!-- Applications -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="info-card">
          <h3>Applications</h3>
          <ul>
            <?php if($applications) foreach($applications as $a) echo "<li>".htmlspecialchars($a)."</li>"; ?>
          </ul>
        </div>
      </div>

      <!-- Why Choose -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="info-card">
          <h3>Why Choose Kabra Electricals</h3>
          <ul>
            <?php if($whyChoose) foreach($whyChoose as $w) echo "<li>✔ ".htmlspecialchars($w)."</li>"; ?>
          </ul>
        </div>
      </div>

    </div>
  </div>
</div>
<!--===== SLIDER AREA STARTS =======-->
<?php
// Fetch only brands of current category
$brands_result = mysqli_query($conn, "
    SELECT * FROM brands 
    WHERE category_id = $category_id 
    AND brand_image != '' 
    ORDER BY id DESC
");

$brands = $brands_result ? mysqli_fetch_all($brands_result, MYSQLI_ASSOC) : [];
?>

<div class="our-brands-section" style="padding:40px 20px; background-color:#f9f9f9; text-align:center;">
    <h2 style="font-size:2em; margin-bottom:30px;">Our Brands</h2>

    <div class="brand-grid" style="display:flex; flex-wrap:wrap; justify-content:center; gap:20px;">

        <?php if(!empty($brands)): ?>
            <?php foreach($brands as $brand): ?>
                
                <div class="brand-item" style="flex:0 0 150px; display:flex; align-items:center; justify-content:center; border:1px solid #eee; padding:10px; background:#fff; border-radius:8px;">
                    
                    <img src="uploads/brands/<?php echo htmlspecialchars($brand['brand_image']); ?>" 
                         alt="<?php echo htmlspecialchars($brand['brand_name'] ?? 'Brand'); ?>" 
                         style="max-height:150px; object-fit:contain;">
                         
                </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p>No brands found.</p>
        <?php endif; ?>

    </div>
</div>



<!--===== SLIDER AREA ENDS =======-->

<!-- ===== CTA ===== -->
<div class="cta1-section-area sp4">
  <div class="container">
    <div class="row">
      <div class="col-lg-7">
        <div class="cta-header heading2">
          <h2>Need <?php echo htmlspecialchars($category['name']); ?>?</h2>
          <p>Get reliable sensing solutions with expert support from Kabra Electricals.</p>
          <button class="header-btn1" data-bs-toggle="modal" data-bs-target="#inquiryModal">
            Inquiry <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ===== FOOTER ===== -->
<?php include 'footer.php'; ?>

<!--===== JS SCRIPT LINK =======-->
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
  AOS.init({ duration: 800, once: true });
</script>
</body>
</html>
