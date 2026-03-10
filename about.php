<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Kabra Electrical Services</title>

     <!--=====FAB ICON=======-->
    <link rel="shortcut icon" href="assets/img/logo/fav-icon1.png" type="image/x-icon">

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

    <!--=====  JS SCRIPT LINK =======-->
    <script src="assets/js/plugins/jquery-3-6-0.min.js"></script>
</head>
<body class="homepage1-body tg-heading-subheading animation-style3">



<!--===== PROGRESS STARTS=======-->
<div class="paginacontainer">
     <div class="progress-wrap">
       <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
         <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
       </svg>
     </div>
   </div>
 <!--===== PROGRESS ENDS=======-->

   <!--=====HEADER START=======-->
     <?php include 'header.php'; ?>
  <!--=====HEADER END =======-->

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
 <!-- breadcrumb area start -->
      <div class="breadcrumb__area breadcrumb__height p-relative">
         <div class="container">
            <div class="row">
               <div class="col-xxl-12">
                  <div class="breadcrumb__content text-center z-index">
                     
                     <div class="breadcrumb__section-title-box mb-20">
                        <h3 class="breadcrumb__title">About Us</h3>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
<!-- breadcrumb area end -->

<!--===== ABOUT AREA STARTS =======-->
<div class="about1-section-area sp1">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <div class="about-images-area">
          <div class="img1">
            <img src="assets/img/all-images/about-img1.png" alt="">
          </div>
          <div class="img2">
            <img src="assets/img/all-images/about-img2.png" alt="">
          </div>
          <div class="conter-area">
            <h3><span class="counter">12</span>+</h3>
            <p>Years of Experienced</p>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="about-header-area heading2">
          <h5>Welcome To Kabra Electrical</h5>
          <p>Kabra Electricals stands as a trusted name in the Indian electrical industry, delivering reliable LT & HT switchgear solutions across all leading brands. With nearly two decades of expertise, we combine quality products, competitive pricing, and responsive service. Our commitment to integrity and customer satisfaction continues to power long-term partnerships nationwide.</p>
          <div class="space10"></div>
          <ul>
            <li><img src="assets/img/icons/check1.svg" alt="">Trusted electrical solutions for a connected future.</li>
            <li><img src="assets/img/icons/check1.svg" alt="">Precision, reliability, and value in every product.</li>
            <li><img src="assets/img/icons/check1.svg" alt="">Quality switchgear. Long-term value.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
<!--===== ABOUT AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<div class="about3-section-area aboutpage-inner sp1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <div class="about3-header-area heading2">
                    <h5>Who Are We</h5>
                    <h2 class="tg-element-title">Delivering Trusted Electrical Knowledge & Solutions</h2>
                    <p>With a commitment to sustainability, innovation, and customer satisfaction, we strive to provide reliable, efficient, and eco-friendly electricity services to homes, businesses.</p>
                    <p>Kabra Electricals is driven by industry expertise and a customer-focused approach. Inspired by our founder, Mr. Vijay Kabra, we deliver reliable electrical products backed by technical knowledge and integrity.</p>
                    <div class="misson-text">
                        
                        <ul>
                            <li><img src="assets/img/icons/check4.html" alt="">High-quality and cost-effective electrical products.</li>
                            <li><img src="assets/img/icons/check4.html" alt="">Ethical and transparent business practices.</li>
                            <li><img src="assets/img/icons/check4.html" alt="">Commitment to customer satisfaction.</li>
                        </ul>
                    </div>
                    <div class="btn-area">
                        <a href="product.php" class="header-btn1">View All Products<i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-1"></div>
            <div class="col-lg-6">
                <div class="about-images-area">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="img1">
                                <div class="space70 d-md-block d-none"></div>
                                <div class="space30 d-md-none d-block"></div>
                                <img src="assets/img/all-images/about-img5.jpg" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="img1" >
                                <div class="space30 d-md-none d-block"></div>
                                <img src="assets/img/all-images/about-img6.jpg" alt="">
                                <div class="about-footer-bottom">
                                    <div class="img">
                                        <img src="assets/img/icons/star1.png" alt="">
                                    </div>
                                    <div class="content">
                                        <span>Approved Best Electricity </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== ABOUT AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<div class="about2-section-area about-innerpage sp1">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about-images-area" >
                    <div class="img1">
                        <img src="assets/img/all-images/about-img3.jpg" alt="">
                    </div>
                    <div class="img2">
                        <img src="assets/img/all-images/about-img4.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-header-area heading2">
                    <h5>Why Choose Us</h5>
                    <h2 class="tg-element-title">Your Trusted Partner in Electrical Solutions</h2>
                    <p>We are more than just a supplier. Kabra Electricals is a trusted partner offering quality electrical products, reliable brands, and professional service across India.</p>
                    <div class="space40"></div>
                    <div class="progress_bar">
                        <div class="progress_bar_item grid-x">
                            <div class="item_label">Customer Satisfaction</div>
                            <div class="item_value cell1">0%</div>
                            <div class="item_bar"><div class="progress" data-progress="95"></div></div>
                        </div>

                        <div class="progress_bar_item grid-x">
                            <div class="item_label">On-Time Delivery</div>
                            <div class="item_value cell2">0%</div>
                            <div class="item_bar">
                                <div class="progress" data-progress="85"></div>
                            </div>
                        </div>

                        <div class="progress_bar_item grid-x">
                            <div class="item_label">Brand Availability</div>
                            <div class="item_value cell3">0%</div>
                            <div class="item_bar"><div class="progress" data-progress="80"></div></div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== ABOUT AREA ENDS =======-->


<!--===== SLIDER AREA STARTS =======-->
<?php
include("config/db.php");

// Fetch all brands having image
$brands_result = mysqli_query($conn, "
    SELECT * FROM brands 
    WHERE brand_image != '' 
    ORDER BY id DESC
");

$brands = $brands_result ? mysqli_fetch_all($brands_result, MYSQLI_ASSOC) : [];
?>

<style>
.our-brands-section {
    padding: 40px 20px;
    background-color: #f9f9f9;
    text-align: center;
    overflow: hidden;
}

.brand-slider {
    overflow: hidden;
    position: relative;
    width: 100%;
}

.brand-track {
    display: flex;
    width: max-content;
    animation: scrollBrands 25s linear infinite;
}

.brand-item {
    flex: 0 0 180px;
    margin: 0 15px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.brand-item img {
    max-height: 120px;
    width: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.brand-item img:hover {
    transform: scale(1.08);
}

@keyframes scrollBrands {
    from {
        transform: translateX(0);
    }
    to {
        transform: translateX(-50%);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .brand-item {
        flex: 0 0 130px;
    }
    .brand-item img {
        max-height: 80px;
    }
}
</style>

<div class="our-brands-section">
    <h2 style="font-size:2em; margin-bottom:30px;">Our Brands</h2>

    <?php if(!empty($brands)): ?>
        <div class="brand-slider">
            <div class="brand-track">

                <?php 
                // Duplicate loop for smooth infinite effect
                foreach($brands as $brand): ?>
                    <div class="brand-item">
                        <img src="uploads/brands/<?php echo htmlspecialchars($brand['brand_image']); ?>" 
                             alt="<?php echo htmlspecialchars($brand['brand_name'] ?? 'Brand'); ?>">
                    </div>
                <?php endforeach; ?>

                <?php foreach($brands as $brand): ?>
                    <div class="brand-item">
                        <img src="uploads/brands/<?php echo htmlspecialchars($brand['brand_image']); ?>" 
                             alt="<?php echo htmlspecialchars($brand['brand_name'] ?? 'Brand'); ?>">
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    <?php else: ?>
        <p>No brands found.</p>
    <?php endif; ?>
</div>


<!--===== SLIDER AREA ENDS =======-->


<!--===== FOOTER AREA STARTS =======-->
  <?php include 'footer.php'; ?>
<!--===== FOOTER AREA ENDS =======-->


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

</body>

<!-- Mirrored from html.vikinglab.agency/current/about.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 17 Jan 2026 10:20:18 GMT -->
</html>