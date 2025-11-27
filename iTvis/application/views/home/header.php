<style>
    /* Hide all nested sub-menus by default */
.new-menu-list .nested-sub-menu {
  display: none;
  left: 100%;
  top: 0;
  background: #fff;
  z-index: 999;
  min-width: 200px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  
}

/* Show nested sub-menu on hover */
.new-menu-list li:hover > .nested-sub-menu {
  display: block!important;
  color:#000!important;
}


.header-default .box-nav-menu {
    gap: 1.5rem!important;
    display: flex;
    align-items: center;
    justify-content: center;
}
@media (max-width:768px){
/* Parent menu items with arrows */
.menu-item .item-link {
  display: flex;
  align-items: center;
  justify-content: space-between; /* text left, arrow right */
  width: 100%;
  padding: 10px 15px;
}

/* Submenu initially hidden */
.new-sub-menu {
  display: none;
  padding-left: 15px;
}

/* When active (open) */
.menu-item.active .new-sub-menu {
  display: block;
}

/* Arrow rotation when open */
.menu-item .icon {
  transition: transform 0.3s ease;
}

.menu-item.active .icon {
  transform: rotate(180deg); /* flip down to up */
}
}
</style>
<?php
// $CI =& get_instance();
// echo $CI->session->userdata('username');
?>


<!DOCTYPE html>

<html lang="en-US">

<head>
    <meta charset="utf-8">
 <title>iTvis</title>
<meta name="author" content="">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta name="description"
    content="Themesflat Vineta - A modern and versatile eCommerce template designed for various online stores, including fashion, furniture, electronics, and more. SEO-friendly, fast-loading, and highly customizable.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<!-- Fonts -->
<link rel="stylesheet" href="<?= base_url('static/frontend/fonts/fonts.css'); ?>">
<link rel="stylesheet" href="<?= base_url('static/frontend/fonts/font-icons.css'); ?>">

<!-- CSS -->
<link rel="stylesheet" href="<?= base_url('static/frontend/css/bootstrap.min.css'); ?>">
<link rel="stylesheet" href="<?= base_url('static/frontend/css/swiper-bundle.min.css'); ?>">
<link rel="stylesheet" href="<?= base_url('static/frontend/css/animate.css'); ?>">
<link rel="stylesheet" href="<?= base_url('static/frontend/css/styles.css'); ?>">

<!-- External Sib Form CSS (optional fix below) -->
<!--<link rel="stylesheet" href="https://sibforms.com/forms/end-form/build/sib-styles.css">-->

<!-- Favicon -->
<!-- Favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('static/frontend/images/logo/favicon.png'); ?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('static/frontend/images/logo/favicon.png'); ?>">
<link rel="shortcut icon" href="<?= base_url('static/frontend/images/logo/favicon.png'); ?>">
<link rel="apple-touch-icon" href="<?= base_url('static/frontend/images/logo/favicon.png'); ?>">


<!-- <header id="header" class="header-default">-->
<!--            <div class="container">-->
<!--                <div class="row wrapper-header align-items-center">-->
<!--                    <div class="col-md-4 col-3 d-xl-none">-->
<!--                        <a href="#mobileMenu" class="mobile-menu" data-bs-toggle="offcanvas" aria-controls="mobileMenu">-->
<!--                            <i class="icon icon-categories1"></i>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                    <div class="col-xl-2 col-md-4 col-6">-->
<!--                        <a href="<?//= base_url('home/'); ?>" class="logo-header">-->
<!--                            <img src="<?//= base_url('static/frontend/images/'); ?>logo/h-iTvis_logo.png" alt="logo" class="logo">-->
<!--                        </a>-->
<!--                    </div>-->
<!--                    <div class="col-xl-8 d-none d-xl-block">-->
<!--                        <nav class="box-navigation text-center">-->
<!--                            <ul class="box-nav-menu">-->
<!--                               <li class="menu-item">-->
<!--                                    <a href="<?//= base_url('home/'); ?>" class="item-link">Home</a>-->
<!--                                </li>-->
<!--                                <li class="menu-item">-->
<!--                                    <a href="<?//= base_url('home/about'); ?>" class="item-link">About Us</a>-->
<!--                                </li>-->
                                <!--<li class="menu-item new-header-style">-->
                                <!--    <a href="#" class="item-link">Products <i class="icon icon-arr-down"></i></a>-->
                                <!--    <div class="new-sub-menu">-->
                                <!--        <div class="new-menu-list">-->
                                <!--            <ul class="new-menu-list">-->
                                <!--                <?php //foreach ($categories as $category): ?>-->
                                <!--                    <li class="mb-2">-->
                                <!--                        <a href="<?//= base_url('home/subproduct/' . $category->id); ?>" class="category-link d-block py-2 px-3 rounded">-->
                                <!--                            <?//= $category->category_name; ?>-->
                                <!--                        </a>-->
                                <!--                    </li>-->
                                <!--                <?php// endforeach; ?>-->
                                <!--            </ul>-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--</li>-->

<!--                  <li class="menu-item new-header-style">-->
<!--  <a href="#" class="item-link">-->
<!--    Products <i class="icon icon-arr-down"></i>-->
<!--  </a>-->

<!--  <div class="new-sub-menu">-->
<!--    <div class="new-menu-list">-->
<!--      <ul class="new-menu-list">-->
<!--        <?php //if (!empty($categories)) : ?>-->
<!--          <?php //foreach ($categories as $category): ?>-->
<!--            <li class="mb-2 position-relative">-->
<!--              <?php// if (!empty($category->subcategories)) : ?>-->
                <!-- Don't add href if subcategories exist -->
<!--                <a href="javascript:void(0);" class="category-link d-block py-2 px-3 rounded">-->
<!--                  <?//= $category->category_name; ?>-->
<!--                  <i class="icon icon-arr-left float-end"></i>-->
<!--                </a>-->
<!--              <?php// else: ?>-->
                <!-- Only link if no subcategories -->
<!--                <a href="<?//= base_url('home/subproduct/' . $category->id); ?>" class="category-link d-block py-2 px-3 rounded">-->
<!--                  <?//= $category->category_name; ?>-->
<!--                </a>-->
<!--              <?php// endif; ?>-->

<!--              <?php //if (!empty($category->subcategories)) : ?>-->
<!--                <ul class="nested-sub-menu position-absolute">-->
<!--                  <?php //foreach ($category->subcategories as $subcategory): ?>-->
<!--                    <li>-->
<!--                      <a href="<?//= base_url('home/subcategory/' . $subcategory->id); ?>" class="subcategory-link d-block py-2 px-3">-->
<!--                        <?//= $subcategory->subcategory_name; ?>-->
<!--                      </a>-->
<!--                    </li>-->
<!--                  <?php //endforeach; ?>-->
<!--                </ul>-->
<!--              <?php //endif; ?>-->
<!--            </li>-->
<!--          <?php //endforeach; ?>-->
<!--        <?php //endif; ?>-->
<!--      </ul>-->
<!--    </div>-->
<!--  </div>-->
<!--</li>-->



<!--                                <li class="menu-item new-header-style">-->
<!--                                    <a href="#" class="item-link">Application <i class="icon icon-arr-down"></i></a>-->
<!--                                    <div class="new-sub-menu">-->
<!--                                        <ul class="submenu">-->
<!--                                            <li><a href="<?//= base_url('home/industries'); ?>">Industries</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/warehouses'); ?>">Warehouses</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/offices'); ?>">Offices</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/retail_show_room'); ?>">Retail Showroom</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/hospitals'); ?>">Hospitals</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/schools'); ?>">Institution</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/hotels'); ?>">Hotels</a></li>-->
<!--                                            <li><a href="<?//= base_url('home/home_villa'); ?>">Home - Villa</a></li>-->
<!--                                        </ul>-->
<!--                                    </div>-->
<!--                                </li>-->

<!--                                <li class="menu-item new-header-style">-->
<!--                                    <a href="#" class="item-link">Solutions <i class="icon icon-arr-down"></i></a>-->
<!--                                    <div class="new-sub-menu">-->
<!--                                        <ul class="new-menu-list">-->
<!--                                            <li class="has-submenu"><a href="#">Switching Automation  <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/switching_automation'); ?>">Switching Automation - Automated Switching Of Lights By Sensors</a></li>-->
<!--                                                <li><a href="<?//= base_url('home/light_hvac_light_fan'); ?>">Switching Automation: Light + HVAC Or Light + Fan</a></li>-->
                                                <!--<li><a href="<?//= base_url('home/dusk_dawn_automated_switching'); ?>">Dusk To Dawn Automated Switching</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">Dimming & Daylight Harvesting <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/indoor'); ?>">Dimming & Daylight Harvesting – Indoor</a></li>-->
<!--                                                <li><a href="<?//= base_url('home/industrial_plants_warehouses'); ?>">Dimming & Daylight Harvesting – Industrial Plants & Warehouses</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
                                            
<!--                                            <li class="has-submenu"><a href="#">Mood Lighting & Scene Control <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/dali_wired_solutions'); ?>">DALI (Digitally Addressable Lighting Interface) Solutions</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">Human Centric Lighting <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/human_centric_lighting'); ?>">PoE + DALI Solutions</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">Meeting Room Automation <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                                <ul class="submenu">-->
<!--                                                    <li><a href="<?//= base_url('home/dalli_duo_technology'); ?>">Dalli Duo Technology</a></li>-->
<!--                                                </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">LMS <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/lms_by_dali_2_apc'); ?>">LMS & BMS</a></li>-->
<!--                                                <li><a href="<?//= base_url('home/lighting_management_systems'); ?>">LMS by DALI-2 APC Sensor</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">CCMS (centralized Control & Monitoring System) <span class="submenu-arrow">&#8250;</span></a>-->
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/ccms'); ?>">Street Light Control: Feeder Level & Individual Level</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
<!--                                            <li class="has-submenu"><a href="#">UVC Lighting - Ultra Violet Germicidal Irradiation (UVGI) Control Systems <span class="submenu-arrow">&#8250;</span></a>-->
                                            
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/uvgi'); ?>">Ultra Violet Germicidal Irradiation (UVGI) Control Systems</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
                                            
<!--                                            <li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>-->
                                            
<!--                                            <ul class="submenu">-->
<!--                                                <li><a href="<?//= base_url('home/maintained_non_maintained_emergency_lighting'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>-->
<!--                                            </ul>-->
<!--                                            </li>-->
                                            
                                            
                                            <!--<li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>-->
                                            
                                            <!--<ul class="submenu">-->
                                            <!--    <li><a href="<//?= base_url('home/industry-detail/manufacturing'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>-->
                                            <!--</ul>-->
                                            <!--</li>-->
                                            
<!--                                        </ul>-->
<!--                                    </div>-->
<!--                                </li>-->

<!--                                <li class="menu-item"><a-->
<!--                                        href="<?//= base_url('home/gallery'); ?>"  class="item-link">Gallery </a></li>-->
<!--                                <li class="menu-item"><a-->
<!--                                        href="<?//= base_url('home/download'); ?>"  class="item-link">Downloads </a></li>-->
<!--                                <li class="menu-item"><a-->
<!--                                        href="<?//= base_url('home/contact'); ?>"  class="item-link">Contact </a></li>-->
<!--                            </ul>-->
<!--                        </nav>-->
<!--                    </div>-->
                    <!--<div class="col-xl-2 col-md-4 col-3">-->
                    <!--    <ul class="nav-icon d-flex justify-content-end align-items-center">-->
                    <!--        <li class="nav-search">-->
                    <!--            <a href="#search" data-bs-toggle="modal" class="nav-icon-item">-->
                    <!--                <i class="icon icon-search"></i>-->
                    <!--            </a>-->
                    <!--        </li>-->
                    <!--        <li class="nav-account">-->
                    <!--            <a href="#login" data-bs-toggle="offcanvas" aria-controls="login" class="nav-icon-item">-->
                    <!--                <i class="icon icon-user"></i>-->
                    <!--            </a>-->
                    <!--        </li>-->
                    <!--        <li class="nav-wishlist">-->
                    <!--            <a href="wish-list.html" class="nav-icon-item">-->
                    <!--                <i class="icon icon-heart"></i>-->
                    <!--                <span class="count-box">0</span>-->
                    <!--            </a>-->
                    <!--        </li>-->
                    <!--        <li class="nav-cart">-->
                    <!--            <a href="#shoppingCart" data-bs-toggle="offcanvas" class="nav-icon-item">-->
                    <!--                <i class="icon icon-cart"></i>-->
                    <!--                <span class="count-box">0</span>-->
                    <!--            </a>-->
                    <!--        </li>-->
                    <!--    </ul>-->
                    <!--</div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </header>-->
  
<!-- ====== Header (desktop nav + mobile toggle) ====== -->
<header id="header" class="header-default">
  <div class="container">
    <div class="row wrapper-header align-items-center">
      <!-- mobile toggle visible on small screens -->
      <div class="col-md-4 col-3 d-xl-none">
        <!-- use data-bs-toggle + data-bs-target (no page jump) -->
        <a href="#" class="mobile-menu" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-controls="mobileMenu" aria-label="Open mobile menu">
          <i class="icon icon-categories1"></i>
        </a>
      </div>

      <!-- logo -->
      <div class="col-xl-2 col-md-4 col-6">
        <a href="<?= base_url('home/'); ?>" class="logo-header">
          <img src="<?= base_url('static/frontend/images/'); ?>logo/h-iTvis_logo.png" alt="logo" class="logo">
        </a>
      </div>

      <!-- desktop nav (keeps your existing nav) -->
      <div class="col-xl-8 d-none d-xl-block">
        <nav class="box-navigation text-center">
                            <ul class="box-nav-menu">
                               <li class="menu-item">
                                    <a href="<?= base_url('home/'); ?>" class="item-link">Home</a>
                                </li>
                                <li class="menu-item">
                                    <a href="<?= base_url('home/about'); ?>" class="item-link">About Us</a>
                                </li>
                                <!--<li class="menu-item new-header-style">-->
                                <!--    <a href="#" class="item-link">Products <i class="icon icon-arr-down"></i></a>-->
                                <!--    <div class="new-sub-menu">-->
                                <!--        <div class="new-menu-list">-->
                                <!--            <ul class="new-menu-list">-->
                                <!--                <?php //foreach ($categories as $category): ?>-->
                                <!--                    <li class="mb-2">-->
                                <!--                        <a href="<?//= base_url('home/subproduct/' . $category->id); ?>" class="category-link d-block py-2 px-3 rounded">-->
                                <!--                            <?//= $category->category_name; ?>-->
                                <!--                        </a>-->
                                <!--                    </li>-->
                                <!--                <?php //endforeach; ?>-->
                                <!--            </ul>-->
                                <!--        </div>-->
                                <!--    </div>-->
                                <!--</li>-->

                  <li class="menu-item new-header-style">
  <a href="#" class="item-link">
    Products <i class="icon icon-arr-down"></i>
  </a>

  <div class="new-sub-menu">
    <div class="new-menu-list">
      <ul class="new-menu-list">
        <?php if (!empty($categories)) : ?>
          <?php foreach ($categories as $category): ?>
            <li class="mb-2 position-relative">
              <?php if (!empty($category->subcategories)) : ?>
                
                <a href="javascript:void(0);" class="category-link d-block py-2 px-3 rounded">
                  <?= $category->category_name; ?>
                  <i class="icon icon-arr-left float-end"></i>
                </a>
              <?php else: ?>
                
                <a href="<?= base_url('home/subproduct/' . $category->id); ?>" class="category-link d-block py-2 px-3 rounded">
                  <?= $category->category_name; ?>
                </a>
              <?php endif; ?>

              <?php if (!empty($category->subcategories)) : ?>
                <ul class="nested-sub-menu position-absolute">
                  <?php foreach ($category->subcategories as $subcategory): ?>
                    <li>
                      <a href="<?= base_url('home/subcategory/' . $subcategory->id); ?>" class="subcategory-link d-block py-2 px-3">
                        <?= $subcategory->subcategory_name; ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</li>



                                <li class="menu-item new-header-style">
                                    <a href="#" class="item-link">Application <i class="icon icon-arr-down"></i></a>
                                    <div class="new-sub-menu">
                                        <ul class="submenu">
                                            <li><a href="<?= base_url('home/offices'); ?>">Offices</a></li>
                                            <li><a href="<?= base_url('home/industries'); ?>">Industries</a></li>
                                            <li><a href="<?= base_url('home/warehouses'); ?>">Warehouses</a></li>
                                            <li><a href="<?= base_url('home/retail_show_room'); ?>">Retail Showroom</a></li>
                                            <li><a href="<?= base_url('home/hospitals'); ?>">Hospitals</a></li>
                                            <li><a href="<?= base_url('home/schools'); ?>">Institution</a></li>
                                            <li><a href="<?= base_url('home/hotels'); ?>">Hotels</a></li>
                                            <li><a href="<?= base_url('home/home_villa'); ?>">Home - Villa</a></li>
                                        </ul>
                                    </div>
                                </li>

                                <li class="menu-item new-header-style">
                                    <a href="#" class="item-link">Solutions <i class="icon icon-arr-down"></i></a>
                                    <div class="new-sub-menu">
                                        <ul class="new-menu-list">
                                            <li class="has-submenu"><a href="#">Switching Automation  <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/switching_automation'); ?>">Switching Automation - Automated Switching Of Lights By Sensors</a></li>
                                                <li><a href="<?= base_url('home/light_hvac_light_fan'); ?>">Switching Automation: Light + HVAC Or Light + Fan</a></li>
                                                <!--<li><a href="<//?= base_url('home/dusk_dawn_automated_switching'); ?>">Dusk To Dawn Automated Switching</a></li>-->
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Dimming & Daylight Harvesting <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/indoor'); ?>">Dimming & Daylight Harvesting – Indoor</a></li>
                                                <li><a href="<?= base_url('home/industrial_plants_warehouses'); ?>">Dimming & Daylight Harvesting – Industrial Plants & Warehouses</a></li>
                                            </ul>
                                            </li>
                                            
                                            <li class="has-submenu"><a href="#">Mood Lighting & Scene Control <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/dali_wired_solutions'); ?>">DALI (Digitally Addressable Lighting Interface) Solutions</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Human Centric Lighting <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/human_centric_lighting'); ?>">PoE + DALI Solutions</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Meeting Room Automation <span class="submenu-arrow">&#8250;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="<?= base_url('home/dalli_duo_technology'); ?>">DALI Duo Technology</a></li>
                                                </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">LMS <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/lms_by_dali_2_apc'); ?>">LMS & BMS</a></li>
                                                <li><a href="<?= base_url('home/lighting_management_systems'); ?>">LMS by DALI-2 APC Sensor</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">CCMS (centralized Control & Monitoring System) <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/ccms'); ?>">Street Light Control: Feeder Level & Individual Level</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">UVC Lighting - Ultra Violet Germicidal Irradiation (UVGI) Control Systems <span class="submenu-arrow">&#8250;</span></a>
                                            
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/uvgi'); ?>">Ultra Violet Germicidal Irradiation (UVGI) Control Systems</a></li>
                                            </ul>
                                            </li>
                                            
                                            <li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>
                                            
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/maintained_non_maintained_emergency_lighting'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>
                                            </ul>
                                            </li>
                                            
                                            
                                            <!--<li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>-->
                                            
                                            <!--<ul class="submenu">-->
                                            <!--    <li><a href="<//?= base_url('home/industry-detail/manufacturing'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>-->
                                            <!--</ul>-->
                                            <!--</li>-->
                                            
                                        </ul>
                                    </div>
                                </li>

                              
                                <li class="menu-item"><a
                                        href="<?= base_url('home/gallery'); ?>"  class="item-link">Gallery </a></li>
                                <li class="menu-item"><a
                                        href="<?= base_url('home/download'); ?>"  class="item-link">Downloads </a></li>
                                <li class="menu-item"><a
                                        href="<?= base_url('home/contact'); ?>"  class="item-link">Contact </a></li>
                            </ul>
                        </nav>
      </div>
    </div>
  </div>
</header>

<!-- ====== 2) OFFCANVAS: mobile menu (must exist and id must match data-bs-target) ====== -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
  <div class="offcanvas-header">
     <div class="col-xl-2 col-md-4 col-6">
        <a href="<?= base_url('home/'); ?>" class="logo-header">
          <img src="<?= base_url('static/frontend/images/'); ?>logo/h-iTvis_logo.png" alt="logo" class="logo">
        </a>
      </div>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>

  <div class="offcanvas-body">
    <!-- replicate or simplify your nav here for mobile -->
    <nav>
      <ul class="list-unstyled">
        <li><a href="<?= base_url('home/'); ?>" class="d-block py-2">Home</a></li>
        <li><a href="<?= base_url('home/about'); ?>" class="d-block py-2">About Us</a></li>
           <li class="menu-item new-header-style">
  <a href="#" class="item-link">
    Products <i class="icon icon-arr-down"></i>
  </a>

  <div class="new-sub-menu">
    <div class="new-menu-list">
      <ul class="new-menu-list">
        <?php if (!empty($categories)) : ?>
          <?php foreach ($categories as $category): ?>
            <li class="mb-2 position-relative">
              <?php if (!empty($category->subcategories)) : ?>
                
                <a href="javascript:void(0);" class="category-link d-block py-2 px-3 rounded">
                  <?= $category->category_name; ?>
                  <i class="icon icon-arr-left float-end"></i>
                </a>
              <?php else: ?>
                
                <a href="<?= base_url('home/subproduct/' . $category->id); ?>" class="category-link d-block py-2 px-3 rounded">
                  <?= $category->category_name; ?>
                </a>
              <?php endif; ?>

              <?php if (!empty($category->subcategories)) : ?>
                <ul class="nested-sub-menu position-absolute">
                  <?php foreach ($category->subcategories as $subcategory): ?>
                    <li>
                      <a href="<?= base_url('home/subcategory/' . $subcategory->id); ?>" class="subcategory-link d-block py-2 px-3">
                        <?= $subcategory->subcategory_name; ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</li>
     
        <li class="menu-item new-header-style">
                                    <a href="#" class="item-link">Application <i class="icon icon-arr-down"></i></a>
                                    <div class="new-sub-menu">
                                        <ul class="submenu">
                                            <li><a href="<?= base_url('home/offices'); ?>">Offices</a></li>
                                            <li><a href="<?= base_url('home/industries'); ?>">Industries</a></li>
                                            <li><a href="<?= base_url('home/warehouses'); ?>">Warehouses</a></li>
                                            <li><a href="<?= base_url('home/retail_show_room'); ?>">Retail Showroom</a></li>
                                            <li><a href="<?= base_url('home/hospitals'); ?>">Hospitals</a></li>
                                            <li><a href="<?= base_url('home/schools'); ?>">Institution</a></li>
                                            <li><a href="<?= base_url('home/hotels'); ?>">Hotels</a></li>
                                            <li><a href="<?= base_url('home/home_villa'); ?>">Home - Villa</a></li>
                                        </ul>
                                    </div>
                                </li>

                                <li class="menu-item new-header-style">
                                    <a href="#" class="item-link">Solutions <i class="icon icon-arr-down"></i></a>
                                    <div class="new-sub-menu">
                                        <ul class="new-menu-list">
                                            <li class="has-submenu"><a href="#">Switching Automation  <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/switching_automation'); ?>">Switching Automation - Automated Switching Of Lights By Sensors</a></li>
                                                <li><a href="<?= base_url('home/light_hvac_light_fan'); ?>">Switching Automation: Light + HVAC Or Light + Fan</a></li>
                                                <!--<li><a href="<//?= base_url('home/dusk_dawn_automated_switching'); ?>">Dusk To Dawn Automated Switching</a></li>-->
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Dimming & Daylight Harvesting <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/indoor'); ?>">Dimming & Daylight Harvesting – Indoor</a></li>
                                                <li><a href="<?= base_url('home/industrial_plants_warehouses'); ?>">Dimming & Daylight Harvesting – Industrial Plants & Warehouses</a></li>
                                            </ul>
                                            </li>
                                            
                                            <li class="has-submenu"><a href="#">Mood Lighting & Scene Control <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/dali_wired_solutions'); ?>">DALI (Digitally Addressable Lighting Interface) Solutions</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Human Centric Lighting <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/human_centric_lighting'); ?>">PoE + DALI Solutions</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">Meeting Room Automation <span class="submenu-arrow">&#8250;</span></a>
                                                <ul class="submenu">
                                                    <li><a href="<?= base_url('home/dalli_duo_technology'); ?>">Dalli Duo Technology</a></li>
                                                </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">LMS <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/lms_by_dali_2_apc'); ?>">LMS & BMS</a></li>
                                                <li><a href="<?= base_url('home/lighting_management_systems'); ?>">LMS by DALI-2 APC Sensor</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">CCMS (centralized Control & Monitoring System) <span class="submenu-arrow">&#8250;</span></a>
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/ccms'); ?>">Street Light Control: Feeder Level & Individual Level</a></li>
                                            </ul>
                                            </li>
                                            <li class="has-submenu"><a href="#">UVC Lighting - Ultra Violet Germicidal Irradiation (UVGI) Control Systems <span class="submenu-arrow">&#8250;</span></a>
                                            
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/uvgi'); ?>">Ultra Violet Germicidal Irradiation (UVGI) Control Systems</a></li>
                                            </ul>
                                            </li>
                                            
                                            <li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>
                                            
                                            <ul class="submenu">
                                                <li><a href="<?= base_url('home/maintained_non_maintained_emergency_lighting'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>
                                            </ul>
                                            </li>
                                            
                                            
                                            <!--<li class="has-submenu"><a href="#">Fire Escape Lighting Solution <span class="submenu-arrow">&#8250;</span></a>-->
                                            
                                            <!--<ul class="submenu">-->
                                            <!--    <li><a href="<//?= base_url('home/industry-detail/manufacturing'); ?>">Maintained & Non Maintained Emergency Lighting</a></li>-->
                                            <!--</ul>-->
                                            <!--</li>-->
                                            
                                        </ul>
                                    </div>
                                </li>


        <li><a href="<?= base_url('home/gallery'); ?>" class="d-block py-2">Gallery</a></li>
        <li><a href="<?= base_url('home/download'); ?>" class="d-block py-2">Downloads</a></li>
        <li><a href="<?= base_url('home/contact'); ?>" class="d-block py-2">Contact</a></li>
      </ul>
    </nav>
  </div>
</div>

<!-- ====== 3) Scripts (place before closing </body>) ====== -->
<!-- Bootstrap bundle (includes Popper) - REQUIRED for data-bs-toggle to work -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Quick diagnostics: open browser console and run these if mobile toggle still doesn't work:
  console.log('Bootstrap present?', typeof bootstrap !== 'undefined');
  console.log('Mobile toggle element?', document.querySelector('.mobile-menu'));
  console.log('Offcanvas element?', document.querySelector('#mobileMenu'));

  // Fallback: if something blocks the data attribute, attach a JS handler to show offcanvas explicitly
  document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.mobile-menu');
    const offcanvasEl = document.getElementById('mobileMenu');

    if (!toggle || !offcanvasEl || typeof bootstrap === 'undefined') return;

    // create bootstrap Offcanvas instance (this does nothing if you already use data attributes)
    const bsOffcanvas = new bootstrap.Offcanvas(offcanvasEl);

    // ensure click always shows the offcanvas (prevents other JS from blocking)
    toggle.addEventListener('click', function (e) {
      e.preventDefault();
      bsOffcanvas.show();
    });
  });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const offcanvas = document.querySelector("#mobileMenu");
  if (!offcanvas) return;

  const menuItems = offcanvas.querySelectorAll(".menu-item > .item-link");

  menuItems.forEach(link => {
    link.addEventListener("click", function (e) {
      e.preventDefault();

      const parent = this.parentElement;
      parent.classList.toggle("active");

      // Optional accordion mode (only one open at a time)
      // offcanvas.querySelectorAll(".menu-item").forEach(item => {
      //   if (item !== parent) item.classList.remove("active");
      // });
    });
  });
});
</script>

<!-- Optional small CSS to ensure offcanvas sits above everything -->

      