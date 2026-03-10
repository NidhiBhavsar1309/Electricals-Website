<?php
session_start();
include("config/db.php");


/* ===============================
   CHECK SLUG
================================ */
if(!isset($_GET['slug']) || empty($_GET['slug'])){
    die("No category selected.");
}

$slug = $_GET['slug'];

/* ===============================
   FETCH CATEGORY (SAFE)
================================ */
$stmt = $conn->prepare("SELECT * FROM categories WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Category not found.");
}

$category = $result->fetch_assoc();
$cat_id = $category['id'];

/* ===============================
   HERO IMAGE SAFE CHECK
================================ */
$hero = !empty($category['hero_image']) 
        ? "assets/img/category/".$category['hero_image'] 
        : "assets/img/default.jpg";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($category['name']); ?> | Kabra Electricals</title>

<link rel="stylesheet" href="assets/css/plugins/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/main.css">

<style>
.product-img { height:230px; object-fit:cover; width:100%; }
.brand-img { max-height:60px; }
</style>
</head>

<body>

<?php include 'header.php'; ?>

<!--===== MOBILE HEADER STARTS =======-->
 <div class="mobile-header mobile-haeder1 d-block d-lg-none">
  <div class="container-fluid">
    <div class="col-12">
      <div class="mobile-header-elements">
        <div class="mobile-logo">
          <a href="index.html"><img src="assets/img/logo/logo1.png" style="height:40px; width:auto;"></a>
        </div>
        <div class="mobile-nav-icon dots-menu">
          <i class="fa-solid fa-bars"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="mobile-sidebar mobile-sidebar1">
  <div class="logosicon-area">
    <div class="logos">
      <img src="assets/img/logo/logo1.png" style="height:40px; width:auto;">
    </div>
    <div class="menu-close">
      <i class="fa-solid fa-xmark"></i>
    </div>
   </div>
  <div class="mobile-nav mobile-nav1">
    <ul class="mobile-nav-list nav-list1">
      <li><a href="index.php" >Home </a></li>
        </ul>
      </li>
      <ul class="mobile-nav-list nav-list1">
      <li><a href="about.php" >About Us </a></li>
        </ul>
              <?php
              include("config/db.php"); // Make sure path is correct

                // Fetch all categories from DB
                $categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");

                // Make sure it returns an array
                $categories = [];
                if($categories_result && mysqli_num_rows($categories_result) > 0){
                    $categories = mysqli_fetch_all($categories_result, MYSQLI_ASSOC);
                }
                ?>
                
                            <ul class="mobile-nav-list nav-list1">
                  <li class="has-dropdown">
                      <div class="menu-title">
                          <a href="product.php">Our Products</a>
                          <span class="dropdown-toggle">
                              <i class="fa-solid fa-angle-down"></i>
                          </span>
                      </div>

                      <ul class="dropdown-padding">
                          <?php foreach($categories as $cat): ?>
                              <li>
                                  <a href="product.php?category=<?= htmlspecialchars($cat['id']) ?>">
                                      <?= htmlspecialchars($cat['name']) ?>
                                  </a>
                              </li>
                          <?php endforeach; ?>
                      </ul>
                    </li>
            </ul>
            </li>
     

    <div class="allmobilesection">
      <div class="single-footer">
        <ul class="mobile-nav-list nav-list1">
      <li><a href="contact.php" >Contact Us </a></li>
        </ul>
        <div class="footer1-contact-info">
          <div class="contact-info-single">
            <div class="contact-info-icon">
              <i class="fa-solid fa-phone-volume"></i>
            </div>
            <div class="contact-info-text">
              <a href="tel:+91 8758682200">+91 8758682200</a>
            </div>
          </div>

          <div class="contact-info-single">
            <div class="contact-info-icon">
              <i class="fa-solid fa-envelope"></i>
            </div>
            <div class="contact-info-text">
              <a href="mailto:kabraelectricals@yahoo.com">kabraelectricals@yahoo.com</a>
            </div>
          </div>

          <div class="single-footer">
            <h3>Our Location</h3>
            
            <div class="contact-info-single">
              <div class="contact-info-icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="contact-info-text">
                <a href="mailto:kabraelectricals@yahoo.com" >205, New G.R. Complex, Khatri Pole, <br> Gandhi Road, Ahmedabad – 380001, <br> Gujarat, India.</a>
              </div>
            </div>

          </div>
          <div class="single-footer">
            <h3>Social Links</h3>
            
            <div class="social-links-mobile-menu">
              <ul>
                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
     </div>
  </div>
</div>
<!--===== MOBILE HEADER End =======-->

<!-- HERO SECTION -->
<div class="hero1-section-area about-bg-area">
    <img src="<?php echo $hero; ?>" alt="">
    <div class="container text-center">
        <h1 class="text-white"><?php echo htmlspecialchars($category['name']); ?></h1>
    </div>
</div>

<!-- INTRO SECTION -->
<div class="container mt-5 text-center">
    <h2><?php echo htmlspecialchars($category['intro_title']); ?></h2>
    <p><?php echo nl2br(htmlspecialchars($category['intro_description'])); ?></p>
</div>

<!-- SUB PRODUCTS -->
<div class="container mt-5">
    <div class="row">

<?php
$subStmt = $conn->prepare("SELECT * FROM sub_products WHERE category_id = ?");
$subStmt->bind_param("i", $cat_id);
$subStmt->execute();
$subProducts = $subStmt->get_result();

if($subProducts->num_rows > 0){
    while($sub = $subProducts->fetch_assoc()){
?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <img src="assets/img/products/<?php echo htmlspecialchars($sub['image']); ?>" 
                     class="img-fluid rounded product-img">
                <div class="card-body text-center">
                    <h5><?php echo htmlspecialchars($sub['name']); ?></h5>
                    <a href="product.php?slug=<?php echo urlencode($sub['slug']); ?>" 
                       class="btn btn-primary mt-2">
                       Read More
                    </a>
                </div>
            </div>
        </div>
<?php
    }
} else {
    echo "<p class='text-center'>No products available in this category.</p>";
}
?>

    </div>
</div>

<!-- BRANDS SECTION -->
<div class="container mt-5 mb-5">
    <h3 class="text-center mb-4">Brands We Deal In</h3>
    <div class="row text-center">

<?php
$brandStmt = $conn->prepare("SELECT * FROM brands WHERE category_id = ?");
$brandStmt->bind_param("i", $cat_id);
$brandStmt->execute();
$brands = $brandStmt->get_result();

if($brands->num_rows > 0){
    while($brand = $brands->fetch_assoc()){
?>
        <div class="col-md-2 col-4 mb-3">
            <img src="assets/img/brands/<?php echo htmlspecialchars($brand['brand_image']); ?>" 
                 class="img-fluid brand-img">
        </div>
<?php
    }
}
?>

    </div>
</div>

<!-- CTA SECTION -->
<div class="container text-center mb-5">
    <h3><?php echo htmlspecialchars($category['cta_title']); ?></h3>
    <p><?php echo nl2br(htmlspecialchars($category['cta_description'])); ?></p>
    <a href="inquiry.php" class="btn btn-success">Send Inquiry</a>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
