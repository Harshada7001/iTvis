<style>
/*banner css*/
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

.product-section {
  /*background: linear-gradient(120deg, #f9f9f9 0%, #eef3ff 100%);*/
  border-radius: 20px;
}

/* Image wrapper */
/*.product-img-wrap {*/
/*  transition: transform 0.4s ease, box-shadow 0.4s ease;*/
/*}*/
/*.product-img-wrap:hover {*/
/*  transform: translateY(-8px);*/
/*  box-shadow: 0 18px 36px rgba(0, 0, 0, 0.12);*/
/*}*/

/* Product image */
/*.product-img {*/
/*  transition: transform 0.4s ease;*/
/*}*/
/*.product-img-wrap:hover .product-img {*/
/*  transform: scale(1.05);*/
/*}*/

/* Description card */
.product-desc-card {
    position: relative;
    background: #fff;
    /*border-radius: 20px;*/
    padding: 2rem 2.5rem;
    font-size: 1.1rem;
    line-height: 1.6;
    overflow: hidden;
    /*box-shadow: 0 10px 25px rgba(0,0,0,0.08);*/
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* Unique angled background element */
.product-desc-card::before {
    content: "";
    position: absolute;
    top: -40%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: #2575fc;
    transform: rotate(25deg);
    opacity: 0.08;
    pointer-events: none;
}

/* Vertical accent bar */
.accent-bar {
    position: absolute;
    left: 0;
    top: 0;
    width: 8px;
    height: 100%;
    background: linear-gradient(to bottom, #6a11cb, #2575fc);
    border-radius: 10px 0 0 10px;
}

/* Hover effect */
/*.product-desc-card:hover {*/
/*    transform: translateY(-10px);*/
/*    box-shadow: 0 20px 40px rgba(0,0,0,0.15);*/
/*}*/

.product-desc-card p {
    position: relative;
    z-index: 2; /* stays above angled background */
    color: #333;
}

/* Gradient Button */
.btn-gradient {
  background: linear-gradient(90deg, #dd3333);
  border: none;
  color: #fff;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.btn-gradient:hover {
  transform: translateY(-3px);
  background: linear-gradient(90deg, #fff);
  box-shadow: 0 8px 20px rgba(37, 117, 252, 0.4);
}
.product-desc-card ul li {
    list-style-type: disc;   /* show bullets */
    padding-left: 20px;      /* indent for bullets */
}

</style>

<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Product Detail </h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?//= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>

<div class="product-section py-5">
  <div class="container">
    <div class="row align-items-center g-5">

      <?php if (!empty($product)) { ?>

      <!-- Product Image -->
      <div class="col-lg-6 text-center">
        <div class="product-img-wrap rounded-4 bg-white p-4">
          <img src="<?= base_url('uploads/' . $product->product_img); ?>" 
               alt="<?= $product->product_name; ?>" 
               class="img-fluid rounded-4 product-img">
        </div>
      </div>

      <!-- Product Details -->
             <div class="col-lg-6">
          <!--<h6 class="text-uppercase text-primary fw-semibold mb-2">Featured Product</h6>-->
          <h2 class="fw-bold display-5 mb-3"><?= $product->product_name; ?></h2>
        <div class="product-desc-card p-4 mb-4 shadow-sm">
            <ul class="mb-0 ps-3">
                <?php 
                $points = preg_split('/\r\n|\r|\n/', $product->product_description);
                foreach ($points as $point): 
                    if(trim($point) != ""): ?>
                        <li><?= trim($point); ?></li>
                    <?php endif; 
                endforeach; ?>
            </ul>
        </div>


        
          <?php if (!empty($product->product_pdf)) { ?>
            <a href="<?= site_url('uploads/pdf/' . $product->product_pdf); ?>"
            class="btn btn-gradient btn-lg rounded-pill shadow-sm" target="_blank">Download Datasheet</a>
          <?php } ?>
        </div>

      <?php } ?>

    </div>
  </div>
</div>
<!--   <div class="row">-->
<!--<h3>Related Products</h3>-->

<!--<//?php if (!empty($related_products)) { ?>-->
<!--    <ul>-->
<!--        <//?php foreach ($related_products as $rel) { ?>-->
<!--            <li>-->
<!--                <a href="<//?= base_url('home/product_detail/'.$rel->product_id); ?>">-->
<!--                    <img src="<//?= base_url('uploads/' . $rel->product_img); ?>" width="100">-->
<!--                    <br><?//= $rel->product_name; ?>-->
<!--                </a>-->
<!--            </li>-->
<!--        <//?php } ?>-->
<!--    </ul>-->
<!--<//?php } ?></div>-->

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

