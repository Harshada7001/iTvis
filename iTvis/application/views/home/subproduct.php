 <style>
    .divider {
        border-bottom: 1px solid black;
        margin: 0px 0;
    }
    .products .figure-block .image img {
    width: 100%; /* Ensures the image fills the container width */
    height: 100%px; /* Sets a fixed height */
    object-fit: cover; /* Maintains aspect ratio and ensures the image fills the area */
    border-radius: 5px; /* Optional: adds rounded corners */
    display: block; /* Ensures consistent rendering */
}
.contact-section {
  background: #f9f9f9;
}

.section-title {
  font-weight: 700;
  font-size: 36px;
}

.section-divider span {
  font-size: 10px;
  color: #007bff;
}

.section-subtitle {
  font-size: 16px;
  color: #666;
}

.card {
  border-radius: 12px;
  border:none;
}
.card h4 {
    text-align: center !important;
    font-size:16px;
    color:#e31e24;
}

.card img {
    width: 60% !important;
    display: block;
    margin: 0 auto; /* Centers the image */
}

.card:hover {
  transform: translateY(-5px);
  transition: 0.3s ease;
}

.btn-primary {
  background: #e31e24;
  border: none;
  width:40%!important;
}

.btn-primary:hover {
  background: #333;
  border: none;
  width:40%!important;
  
}

.error {
  display: none;
  font-size: 13px;
  color: red;
  margin-top: 4px;
}

.visible {
  display: block;
}

    
#particles-js {
  position: absolute;
  top: 0; left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
}

#particles-bg {
  position: relative;
  width: 100%;
  height: 20vh;
  background: #0e0e0e;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  overflow: hidden;
}

#particles-js {
  position: absolute;
  width: 100%;
  height: 100%;
  z-index: 0;
}

#particles-bg .content {
  position: relative;
  z-index: 2;
  max-width: 700px;
}

#particles-bg h2 {
  font-size: 3rem;
  margin-bottom: 20px;
}

#particles-bg p {
  font-size: 1.25rem;
  color: #ccc;
}

.features-section .container {
  position: relative;
  z-index: 2;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-around;
  gap: 30px;
  max-width: 1200px;
  margin: auto;
}
.features-section {
  position: relative;
  overflow: hidden;
  padding: 100px 5%;
  background: #0e0e0e; /* Fallback color */
  color: white;
  z-index: 1;
}
.products .card {
  position: relative;
  border: 1px solid #eee;
  border-radius: 16px;
  padding: 15px;
  text-align: center;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.products .card img {
  width: 100%;
  object-fit: cover; /* crop or adjust proportionally */
  border-radius: 12px;
}

.products .card h4 {
  margin-top: 15px;
  flex-grow: 0;
  line-height: 1.3;
  min-height: 48px; /* ensures title height uniformity */
  display: flex;
  align-items: center;
  justify-content: center;
}

.products .card::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 16px;
  padding: 1px;
  background: 
    linear-gradient(to top right, transparent 49%, #e31e24 50%) top right/20% 20% no-repeat,
    linear-gradient(to bottom left, transparent 49%, black 50%) bottom left/20% 20% no-repeat,
    #eee;
  -webkit-mask: 
    linear-gradient(#fff 0 0) content-box, 
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
          mask-composite: exclude;
  pointer-events: none;
}

.products .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

</style>
<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 40px;">
                        <?= $category->category_name ?>
                    </h4>
                   
                </div>
            </div>
        </section>



<section id="section-products" class="stylish-section py-5">
  <!-- Background Decorative Shapes -->
  <div class="bg-shape bg-shape-1"></div>
  <div class="bg-shape bg-shape-2"></div>

  <div class="container">
    <div class="row align-items-center justify-content-center">
      
      <!-- Left: Image -->
      <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
        <div class="product-image-wrapper wow fadeInLeft" data-wow-delay="0.2s">
          <img src="<?= base_url('uploads/' . $category->category_img); ?>" alt="Product Image" class="img-fluid">
          <!--<div class="image-overlay"><i class="fas fa-search"></i></div>-->
        </div>
      </div>

      <!-- Right: Text -->
      <div class="col-lg-6 col-md-12">
        <div class="text-wrapper wow fadeInRight" data-wow-delay="0.4s">
          
          <h2 class="title mb-3">
            <?=($category->category_title); ?>
          </h2>
          <!--<div class="divider mb-4"></div>-->
          <p class="description">
            <?= $category->category_description ?>
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="products">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 col-md-8 text-center">
               
               <h2 class="style-6">Our Products</h2> <br>
            </div>
        </div><br><br><br>
<!-- Add the CSS for the divider line -->
  <?php if (!empty($product)) { ?>
    <div class="row">
        <?php foreach ($product as $product): ?>
            <div class="col-md-3">
                <div class="card mb-4">
                    <a href="<?= base_url('home/product_detail/' . $product->product_id); ?>">
                    <img src="<?= base_url('uploads/' . $product->product_img); ?>" alt="<?= $product->product_name ?>" class="img-responsive" style="width: 100%; height: auto;border:none!important;"></a>
                    <h4><a href="<?= base_url('home/product_detail/' . $product->product_id); ?>"><?= $product->product_name ?></a></h4>
                    <!--<p><//?= character_limiter($product->product_description, 100) ?></p>-->
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php } else { ?>
    <p>No products found in this subcategory.</p>
<?php } ?>

</div></section>
                    
            

  <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
    <script>
  // Particle background setup
  particlesJS("particles-js", {
    particles: {
      number: { value: 60 },
      size: { value: 3 },
      color: { value: "#ffffff" },
      line_linked: { enable: true, color: "#ffffff", opacity: 0.3 },
      move: { speed: 1 }
    },
    interactivity: {
      events: { onhover: { enable: true, mode: "repulse" } }
    }
  });

  // Scroll animation for text
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate');
      }
    });
  }, { threshold: 0.2 });

  document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));
</script>