<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<!-- <section class="tf-slideshow slider-viewport slider-fashion-1 slider-default">-->
<!--  <div class="swiper my-unique-slider">-->
<!--    <div class="swiper-wrapper">-->
      <!-- Slide 1 -->
<!--      <div class="swiper-slide">-->
<!--        <div class="slider-wrap">-->
<!--          <div class="image">-->
<!--            <img src="<?//= base_url('static/frontend/images/banner/banner-4.webp'); ?>"-->
<!--                 alt="slider" class="lazyload">-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->

      <!-- Slide 2 -->
<!--      <div class="swiper-slide">-->
<!--        <div class="slider-wrap">-->
<!--          <div class="image">-->
<!--            <img src="<?//= base_url('static/frontend/images/banner/banner-lumanires.webp'); ?>"-->
<!--                 alt="slider" class="lazyload">-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->

      <!-- Slide 3 -->
<!--      <div class="swiper-slide">-->
<!--        <div class="slider-wrap">-->
<!--          <div class="image">-->
<!--            <img src="<?//= base_url('static/frontend/images/banner/180825_Itvis Banner_4.webp'); ?>"-->
<!--                 alt="slider" class="lazyload">-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->

      <!-- Slide 4 -->
<!--      <div class="swiper-slide">-->
<!--        <div class="slider-wrap">-->
<!--          <div class="image">-->
<!--            <img src="<?//= base_url('static/frontend/images/banner/220725_Itvis Banner_1.jpg'); ?>"-->
<!--                 alt="slider" class="lazyload">-->
<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->

   
    <!-- Navigation -->
<!--    <div class="swiper-button-prev"></div>-->
<!--    <div class="swiper-button-next"></div>-->
<!--  </div>-->
<!--</section>       -->
        
        
        <section class="tf-slideshow slider-viewport slider-fashion-1 slider-default">
  <div class="swiper my-unique-slider">
    <div class="swiper-wrapper">

      <?php foreach($banner as $b): ?>
        <div class="swiper-slide">
          <div class="slider-wrap">
            <div class="image">
              <img src="<?= base_url('uploads/banner/'.$b->banner_img); ?>"
                   alt="<?= $b->alt; ?>" class="lazyload">
            </div>
          </div>
        </div>
      <?php endforeach; ?>

    </div>

    <!-- Navigation -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>
</section>

        
        
        </div>
            
        <style>
       
       /*Carousel*/

.carousel { height: 100vh; margin-top: -50px; overflow: hidden; position: relative; }
    .carousel .list .item { 
        width: 180px; 
        height: 250px; 
        position: absolute; 
        top: 80%; 
        transform: translateY(-70%); 
        left: 70%; 
        border-radius: 20px; 
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        background-position: 50% 50%;
        background-size: cover;
        z-index: 100;
        transition: 1s;
    }
        .carousel .list .item:nth-child(1), .carousel .list .item:nth-child(2) { top: 0; left: 0; transform: translate(0, 0); border-radius: 0; width: 100%; height: 100%; }
        .carousel .list .item:nth-child(3) { left: 67%; }
        .carousel .list .item:nth-child(4) { left: calc(67% + 200px); }
        .carousel .list .item:nth-child(5) { left: calc(67% + 400px); }
        .carousel .list .item:nth-child(6) { left: calc(67% + 600px); }
        .carousel .list .item:nth-child(n + 7) { left: calc(67% + 800px); opacity: 0; }
            .item .content { position: absolute; top: 50%; left: 100px; transform: translateY(-50%); width: 400px; text-align: left; color: #FFFFFF; display: none; }
            .list .item:nth-child(2) .content { display: block; }
                .content .title { font-size: 3.3rem; text-transform: uppercase;background:#333; color: #fff; font-weight: bold; line-height: 1; opacity: 0; animation: animate 1s ease-in-out .3s 1 forwards; }
                .content .name { font-size: 2.4rem; color:#e31e24; text-transform: uppercase; font-weight: bold; line-height: 1.4; text-shadow:normal; opacity: 0; animation: animate 1s ease-in-out .6s 1 forwards; }
                .content .des { margin-top: 10px; margin-bottom: 20px; font-size: 18px; margin-left: 5px; opacity: 0; animation: animate 1s ease-in-out .9s 1 forwards; }
                .content .btn { margin-left: 5px; opacity: 0; animation: animate 1s ease-in-out 1.2s 1 forwards; }
                    @keyframes animate {
                        from { opacity: 0; transform: translate(0, 100px); filter: blur(33px); }
                        to { opacity: 1; transform: translate(0); filter: blur(0); }
                    }
                    .content .btn button { padding: 10px 20px; border: none; cursor: pointer; font-size: 16px; border: 2px solid #FFFFFF; }
                        .content .btn button:nth-child(1) { margin-right: 15px; }
                        .content .btn button:nth-child(2) { background: transparent; color: #14FF72CB; border: 2px solid #FFFFFF; transition: .3s; }
                            .content .btn button:nth-child(2):hover { background: #14FF72CB; color: #FFFFFF; border-color: #14FF72CB; }
.arrows { position: absolute; top: 80%; right: 52%; z-index: 100; width: 300px; max-width: 30%; display: flex; gap: 10px; align-items: center; }
    .arrows button { width: 50px; height: 50px; border-radius: 50%; background-color: #fff; color: #000; border: none; outline: none; font-size: 16px; font-family: monospace; font-weight: bold; transition: .5s; cursor: pointer; }
        .arrows button:hover { background: #FFFFFF; color: #000000; }
        .carousel .timeRunning { position: absolute; z-index: 1000; width: 0%; height: 4px; background-color: transparent; left: 0; top: 0; animation: runningTime 7s linear 1 forwards; }
            @keyframes runningTime {
                from { width: 0%; }
                to { width: 100%; }
            }
    
/*Media Queries*/

@media screen and (max-width: 999px) {
    header { padding-left: 50px; }
    .list .item .content { left: 50px; }
        .content .title, .content .name { font-size: 70px; }
        .content .des { font-size: 16px; }
}

@media screen and (max-width: 690px) {
    header nav a { font-size: 14px; margin-right: 0; }
    .list .item .content { top: 40%; }
        .content .title, .content .name { font-size: 45px; }
        .content .btn button { padding: 10px 15px; font-size: 14px; }
}

@media screen and (max-width: 450px) {
    .item .content { width: 300px; }
    .list .item .content { left: 20px; }
}
.snip-row {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  justify-content: center;
}

.product-wrapper {
  text-align: center;
  width: 220px; /* adjust size */
}

.product-card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
}

.product-card:hover {
  transform: translateY(-5px);
}

.product-card img {
  width: 100%;
  /*height: 250px;*/
  object-fit: cover;
}

.product-name {
  margin-top: 10px;
  font-size: 1rem;
  line-height: 22px;
  font-weight: 600;
  color: #000;
}

@media (max-width: 768px) {
  .product-wrapper {
    width: calc(50% - 10px);
  }
}



/* Slider full width responsive */
.my-unique-slider {
  width: 100%;
  height: 90vh; /* full screen height */
  position: relative;
  overflow: hidden;
}

.my-unique-slider .swiper-wrapper,
.my-unique-slider .swiper-slide {
  width: 100%;
  /*height: 100%;*/
}

.my-unique-slider .swiper-slide img {
  /*width: 100%;*/
  /*height: 100%;*/
  object-fit: cover;
  display: block;
}

.swiper-button-prev,
.swiper-button-next {
  color: #fff;
  width: 40px;
  height: 40px;
  background: rgba(0,0,0,0.4);
  border-radius: 50%;
  top: 50%;
  transform: translateY(-50%);
  z-index: 10;
}

/* Place arrows slightly outside the slide content */
.swiper-button-prev {
  left: 15px;   /* adjust distance from left edge */
}
.swiper-button-next {
  right: 15px;  /* adjust distance from right edge */
}

/* Make arrow icons smaller inside buttons */
.swiper-button-prev::after,
.swiper-button-next::after {
  font-size: 18px;
}

/* Pagination */
.my-pagination {
  bottom: 15px !important;
}

/* Mobile adjustments */
@media (max-width: 768px) {
 
  
  .swiper-button-prev,
  .swiper-button-next {
    width: 28px;
    height: 28px;
    top: 55%!important;
     
  }
  .swiper-button-prev::after,
  .swiper-button-next::after {
    font-size: 12px;
  }
  .swiper-button-prev {
    left: 5px;
  }
  .swiper-button-next {
    right: 5px;
  }
  /* Slider full width responsive */
  .my-unique-slider {
    height: auto; 
  }
  .my-unique-slider .swiper-slide img {
    height: auto;
    object-fit: contain;
  }
  .snip-section {
    padding: 60px 40px;
    background-color: #f9f9f9;
    /* margin: 40px 0; */
    /*margin-top: -34rem;*/
}

}


 .section-heading {
  text-align: center;
  position: relative;
  display: inline-block;
  padding:10px;
  color: #111;
  font-size: 2rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
 background: linear-gradient(90deg, #010101, #ff3131);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: fadeInUp 1s ease-in-out;
}

.section-heading::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: -10px;
  transform: translateX(-50%);
  width: 80px;
  height: 3px;
  background: linear-gradient(90deg, #6b1a06, #f22a2a);
  border-radius: 10px;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
  
    </style>


 <div class="services-product flat-spacing-1" style="background-image: url('<?= base_url('static/frontend/images/gray-abstract-wireframe-technology-background.jpg'); ?>'); background-size: cover; background-position: center; background-repeat: no-repeat;padding: 50px 0px 0px 0px">
    <div class="container">
        <div class="flat-title wow fadeInUp">
            <h4 class="section-heading">Emerging lighting technology</h4>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="services-box-product">
        <img class="icon-img-responsive" src="<?= base_url('static/frontend/images/Sensors.png'); ?>" alt="" />
        <div class="service-content">
            <h4>Sensors</h4>
            <p>Automatic control of lighting based on movement and daylight levels. Enables demand-driven and hygiene-based switching, ensuring energy savings and sustainability through the optimal use of natural light.
</p>
            <a href="<?= base_url('home/subcategory/2'); ?>" class="read-more-btn-product">Read More</a>
        </div>
    </div>
                
                <!-- .Services-box ends here -->
              
              
                  <div class="services-box-product">
                        <img class="icon-img-responsive" src="<?= base_url('static/frontend/images/Lighting Controllers.png'); ?>" alt="" />
                       <div class="service-content">
                           <h4>Lighting Controllers</h4>
                           <p>
Advanced solutions for automated or manual lighting control. Manage and optimize lighting systems using intelligent protocols such as DALI, KNX, Zigbee, or Bluetooth for flexible and efficient operation. </p>
                           <a href="<?= base_url('home/subproduct/20'); ?>" class="read-more-btn-product">Read More</a>
                       </div><!-- .Service-content ends here -->
                    </div><!-- .Services-box ends here -->
             
               
                
            </div><!-- .Col ends here -->
          
          <div class="col-md-4">
              <img class="img-responsive-class" src="<?= base_url('static/frontend/images/Category.webp'); ?>" style="margin: 50px 0px 0px 0px;" alt="" />
          </div>
          
          <div class="col-md-4">
             
                <div class="services-box-product">
                   <img class="icon-img-responsive" src="<?= base_url('static/frontend/images/DALI Drivers.png'); ?>" alt="" />
                   <div class="service-content">
                       <h4>DALI Driver</h4>
                       <p>
Digitally control lighting functions such as dimming, scene management, and individual addressing. Achieve smooth, flicker-free dimming and precise control over light intensity for enhanced visual comfort.
  </p>
                       <a href="<?= base_url('home/subproduct/18'); ?>" class="read-more-btn-product">Read More</a>
                   </div><!-- .Service-content ends here -->
                </div><!-- .Services-box ends here -->
                
                <div class="services-box-product">
                   <img class="icon-img-responsive" src="<?= base_url('static/frontend/images/Intelligent Luminaires.png'); ?>" alt="" /><!-- .Icon ends here -->
                   <div class="service-content">
                       <h4>Intelligent Luminaires</h4>
                       <p>
Luminaires with inbuilt sensors that automatically switch On/Off or dim based on daylight and motion. Designed for high energy efficiency, improved comfort, and enhanced productivity. </p>
                       <a href="<?= base_url('home/subproduct/21'); ?>" class="read-more-btn-product">Read More</a>
                   </div><!-- .Service-content ends here -->
                </div><!-- .Services-box ends here -->
                
            </div><!-- .Col ends here -->
        
        </div><!-- .Row ends here -->
    </div><!-- .Container ends here -->
</div><!-- .Services ends here -->





<section class="product-section">
    <div class="flat-title wow fadeInUp">
                    <h4 class="section-heading">Application</h4>
                </div>
  <div class="container">
    <div class="product-grid">

      <?php 
      $products = [
        ['title'=>'Offices','desc'=>'Lighting automation in offices improves energy efficiency, reduces costs, and enhances comfort, focus, and overall productivity.','link'=>base_url('home/offices'),'img'=> base_url('static/frontend/images/office-home.webp')],
        ['title'=>'Industries','desc'=>'Our intelligent lighting and automation solutions for factories deliver multiple benefits, including enhanced energy efficiency, reduced operational costs, and improved working conditions for employees','link'=>base_url('home/industries'),'img'=> base_url('static/frontend/images/industry-home.webp')],
        ['title'=>'Warehouses','desc'=>'Efficient lighting systems reduce energy bills and maintenance costs, delivering significant long-term savings for warehouses.','link'=>base_url('home/warehouses'),'img'=> base_url('static/frontend/images/warehouse-home.webp')],
        ['title'=>'Retail Showroom','desc'=>'Lighting automation enhances product displays, creates engaging atmospheres, and leaves a lasting impression on customers.','link'=>base_url('home/retail_show_room'),'img'=> base_url('static/frontend/images/retail-showroom-home.webp')],
        ['title'=>'Hospital','desc'=>'Lighting automation helps create a healing and efficient environment, improving patient comfort, supporting recovery, and enhancing staff performance.','link'=>base_url('home/hospitals'),'img'=> base_url('static/frontend/images/hospital-home.webp')],
        ['title'=>'Institution','desc'=>'Lighting automation enhances schools, universities, and government buildings by improving energy efficiency, reducing costs','link'=>base_url('home/schools'),'img'=> base_url('static/frontend/images/institution-home.webp')],
        ['title'=>'Hotels','desc'=>'Lighting automation in hotels showcases a commitment to modern technology, sustainability, and superior guest comfort, enhancing overall guest experience.','link'=>base_url('home/hotels'),'img'=> base_url('static/frontend/images/hotel-home.webp')],
        ['title'=>'Home - Villa','desc'=>'Lighting automation enhances everyday living by simplifying control, improving comfort, and promoting energy savings for a smarter and more convenient home','link'=>base_url('home/home_villa'),'img'=> base_url('static/frontend/images/home-villa-home.webp')],
      ];

      foreach($products as $item) { 
      ?>
      <div class="grid-item-home <?php echo ($item['title']=='Offices' || $item['title']=='Retail Showroom' || $item['title']=='Hospital' || $item['title']=='Home - Villa') ? 'large' : 'small'; ?>" style="background-image: url('<?= $item['img'] ?>');">
        <div class="overlay">
          <h2><?= $item['title'] ?></h2>
          <p><?= $item['desc'] ?></p>
          <a href="<?= $item['link'] ?>" class="btn-explore">Read More</a>
        </div>
      </div>
      <?php } ?>

    </div>
  </div>
</section>


<style>
.product-section {
  padding: 50px 0;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  grid-auto-rows: 300px;
  gap: 10px;
}

/* Keep original grid sizes */
.grid-item-home {
  position: relative;
  background-size: cover;
  
  background-position: center;
  border-radius: 6px;
  overflow: hidden;
  cursor: pointer;
}
.grid-item-home.large { grid-column: span 2;}
.grid-item-home.small { grid-column: span 1;}

/* Overlay text */
.grid-item-home .overlay {
  position: absolute;
  bottom: 20px;
  left: 20px;
  right: 20px;
  color: #fff;
  transition: all 0.4s ease;
}
.grid-item-home .overlay h2 {
    font-size: 18px;
    font-weight: bold;
    margin: 0;
    display: inline-block;         /* So background fits the text */
    background: rgba(0, 0, 0, 0.6); /* Semi-transparent black background */
    color: #fff;                  /* Text color */
    padding: 4px 10px;            /* Space around the text */
    border-radius: 4px;           /* Optional rounded corners */
}

/* Hide description and button by default */
.grid-item-home .overlay p,
.grid-item-home .overlay .btn-explore {
  opacity: 0;
  max-height: 0;
  overflow: hidden;
  transition: all 0.4s ease;
}

/* Show on hover */
.grid-item-home:hover .overlay p,
.grid-item-home:hover .overlay .btn-explore {
  opacity: 1;
  max-height: 200px;
  margin-top: 8px;
}

/* Hover overlay background */
.grid-item-home::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(227,30,36,0.6);
  opacity: 0;
  transition: opacity 0.6s ease;
}
.grid-item-home:hover::before { opacity: 1; }

/* Button */
.btn-explore {
  display: inline-block;
  padding: 6px 14px;
  border: 1px solid #fff;
  color: #fff;
  font-size: 13px;
  text-decoration: none;
  border-radius: 5px;
  transition: all 0.3s ease;
}

.btn-explore:hover {
  background: #fff;
  color:#000;
  border-color: #e31e24;
}

/* Responsive */
@media(max-width:768px){

  .product-grid {
    display: block; /* force normal flow */
  }

  .grid-item-home {
    width: 100%;
    height: 260px; /* adjust as you like */
    margin-bottom: 10px;
  }

  .grid-item-home.large,
  .grid-item-home.small {
    grid-column: auto !important;
  }
}

</style>



            <!--best Sellers -->
<!--<?php// $bestSellerImages = $this->common_model->getBestSellerImages(); ?>-->
    
   
   
   
   <section class="services-section">
    <div class="container">
        <div class="flat-title wow fadeInUp">
        <h4 class="section-heading">Our Services</h4>
    </div>
        <div class="services-grid">
            <!-- Lighting Design -->
            <div class="service-item">
                <div class="service-icon">
                    <img src="<?= base_url('static/frontend/images/Lighting Design.png'); ?>" alt="Lighting Design" class="service-img">
                    <div class="icon-glow"></div>
                </div>
                <h3 class="service-title">Lighting Design</h3>
                <div class="service-line"></div>
            </div>

            <!-- Lighting Consultation -->
            <div class="service-item">
                <div class="service-icon">
                    <img src="<?= base_url('static/frontend/images/Lighting Consultation.png'); ?>" alt="Lighting Design" class="service-img">
                    <div class="icon-glow"></div>
                </div>
                <h3 class="service-title">Lighting Consultation</h3>
                <div class="service-line"></div>
            </div>

            <!-- Project Management -->
            <div class="service-item">
                <div class="service-icon">
                   <img src="<?= base_url('static/frontend/images/Project Management.png'); ?>" alt="Lighting Design" class="service-img">
                    <div class="icon-glow"></div>
                </div>
                <h3 class="service-title">Project Management</h3>
                <div class="service-line"></div>
            </div>

            <!-- Product Supply -->
            <div class="service-item">
                <div class="service-icon">
                    <img src="<?= base_url('static/frontend/images/Product Supply.png'); ?>" alt="Lighting Design" class="service-img">
                    <div class="icon-glow"></div>
                </div>
                <h3 class="service-title">Product Supply</h3>
                <div class="service-line"></div>
            </div>

            <!-- Installation Services -->
            <div class="service-item">
                <div class="service-icon">
                    <img src="<?= base_url('static/frontend/images/Installation Services.png'); ?>" alt="Lighting Design" class="service-img">
                    <div class="icon-glow"></div>
                </div>
                <h3 class="service-title">Installation Services</h3>
                <div class="service-line"></div>
            </div>
        </div>
    </div>
</section>

   
   

    <!--<div class="container">-->
    <!--    <div class="neo-grid">-->
    <!--        <?php //foreach ($bestSellerImages as $img): ?>-->
    <!--        <div class="neo-item">-->
    <!--            <//?php -->
    <!--               // if (!empty($img->product_img_link)) {-->
    <!--                   // $productLink = $img->product_img_link; $target = ' target="_blank"';-->
    <!--                }// elseif (!empty($img->product_id)) {-->
    <!--                    //$productLink = site_url('home/product_detail/' . $img->product_id); $target = '';-->
    <!--                } //else {-->
    <!--                  //  $productLink = '#'; $target = '';-->
    <!--                }-->
    <!--            ?>-->
                
    <!--            <a href="<?//= $productLink; ?>" class="neo-product" <?//= $target; ?>>-->
    <!--                <div class="neo-img-container">-->
    <!--                    <div class="neo-img">-->
    <!--                        <img class="imgn" -->
    <!--                         src="<?//= base_url('uploads/bestseller/' . $img->image); ?>" -->
    <!--                         alt="<//?= htmlspecialchars($img->name); ?>" />-->
    <!--                    </div>-->
                        
                        <!-- Gradient overlay for modern effect -->
    <!--                    <div class="neo-gradient"></div>-->
                        
                        <!-- Quick action button -->
    <!--                    <div class="neo-action">-->
    <!--                        <span class="neo-action-text">View Details</span>-->
    <!--                    </div>-->
    <!--                </div>-->

    <!--                <div class="neo-info">-->
    <!--                    <h5 class="neo-name">-->
    <!--                        <?//= !empty($img->name) ? htmlspecialchars($img->name) : 'Untitled'; ?>-->
    <!--                    </h5>-->
                        
                        <!-- Optional price element if available -->
    <!--                    <?php //if (!empty($img->price)): ?>-->
    <!--                    <div class="neo-price">$<?//= number_format($img->price, 2); ?></div>-->
    <!--                    <?php //endif; ?>-->
    <!--                </div>-->
    <!--            </a>-->
    <!--        </div>-->
    <!--        <?php// endforeach; ?>-->
    <!--    </div>-->
    <!--</div>-->
<!--</section>-->



<div class="logo-slider">
    <div class="flat-title wow fadeInUp">
    <h4 class="section-heading">Our Projects</h4>
    </div>
  <div class="logo-track">
    <?php if (!empty($logos)): ?>
      <?php foreach ($logos as $logo): ?>
        <img src="<?= base_url('uploads/logos/' . $logo->image); ?>" alt="Logo">
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>



<script>
  const copy = document.querySelector(".logos-slide").cloneNode(true);
  document.querySelector(".logos").appendChild(copy);
</script>



<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  new Swiper('.my-unique-slider', {
    loop: true,
    effect: "fade",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false
    },
    speed: 800,
    autoHeight: true,
    pagination: {
      el: '.my-pagination',
      clickable: true
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev'
    }
  });
});
</script>
