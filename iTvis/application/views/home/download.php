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
.nav-tabs .nav-link.active {
    color: var(--bs-nav-tabs-link-active-color);
    background-color:#e31e24;
    border-color: var(--bs-nav-tabs-link-active-border-color);
        border-radius: inherit;
        color:#fff!important;
}
.text-white {
    color:#000!important;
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
.nav-tabs .nav-link {
  background: #e9ecef;
  color: #333;
  margin: 0 5px;
  border-radius: 20px;
  padding: 8px 20px;
  transition: 0.3s;
}
.nav-tabs .nav-link.active {
  background: #dd3333;
  color: #fff;
}

/* Cards */
.product-card {
    transition: transform 0.3s, box-shadow 0.3s;
    margin:10px;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}
.product-card img {
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    /* ⭐ Set a fixed height for the image ⭐ */
    height: 300px; /* Adjust this value to match your desired image height */
    width: 100%; /* Ensure it spans the full width of the card */
    object-fit: cover; /* Ensures the image covers the area without distortion */
}

/* Existing button styles (for reference) */
.btn-pdf{
    background: #dd3333;
    color:#fff;
    margin:5px;
}
.btn-success{
    background: #000;
}
/* Section */
#section-products h2 {
  font-size: 2.2rem;
}
</style>
 <section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Download </h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>


<section id="section-products" class="products py-5" style="background:#fafafa;">
  <div class="container">

    <!-- Section Heading -->
    <div class="row mb-4">
      <div class="col-md-12 text-center">
        <h2 class="style-6 fw-bold mb-3">Our Products</h2>
        <p class="text-muted">Explore our product range with catalogues and price lists</p>
      </div>
    </div>

    <?php if (!empty($productsByCategory)) { ?>

      <!-- Tabs -->
      <ul class="nav nav-tabs justify-content-center mb-4 border-0" id="myTab" role="tablist">
        <?php $i=0; foreach ($productsByCategory as $category => $products) { ?>
          <li class="nav-item" role="presentation">
            <button class="nav-link <?= $i==0 ? 'active' : '' ?> fw-bold"
                    id="<?= strtolower(str_replace(' ','-',$category)) ?>-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#<?= strtolower(str_replace(' ','-',$category)) ?>"
                    type="button" role="tab">
              <?php if (strtolower($category) == 'first tab') { ?>
                  Catalogue
              <?php } elseif (strtolower($category) == 'second tab') { ?>
                  Price List
              <?php } else { ?>
                  <?= ucfirst($category) ?>
              <?php } ?>
            </button>
          </li>
        <?php $i++; } ?>
      </ul>

      <!-- Tabs Content -->
        <div class="tab-content" id="myTabContent">
          <?php $i=0; foreach ($productsByCategory as $category => $products) { ?>
            <div class="tab-pane fade <?= $i==0 ? 'show active' : '' ?>"
                id="<?= strtolower(str_replace(' ','-',$category)) ?>"
                role="tabpanel">
        
                <div class="row g-4 mt-2 d-flex flex-wrap align-items-stretch">
                  <?php foreach ($products as $p) { ?>
                    <div class="col-md-3 col-sm-6">
                      <div class="card h-100 shadow-sm border-0 rounded-4 product-card">
                        <img src="<?= base_url('uploads/'.$p->product_img); ?>" 
                            class="card-img-top" alt="<?= $p->product_name; ?>">
        
                       <div class="card-body text-center">
                        <h6 class="card-title fw-semibold mb-2"><?= $p->product_name; ?></h6>
                        <p class="card-text text-muted small mb-3"><?= $p->product_description; ?></p> 
                    
                        <div class="mt-auto"> 
                            <?php if (!empty($p->product_pdf)) { ?>
                                <a href="<?= base_url('uploads/'.$p->product_pdf); ?>" 
                                   class="btn btn-sm btn-success me-2 px-3" download>
                                    <i class="fa fa-download"></i> PDF
                                </a>
                                <a href="<?= base_url('uploads/'.$p->product_pdf); ?>" 
                                   class="btn btn-sm btn-pdf px-3" target="_blank">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            <?php } else { ?>
                                <span class="text-muted small">No PDF Available</span>
                            <?php } ?>
                        </div>
                    </div>
                      </div>
                    </div>
                  <?php } ?>
                </div>
        
            </div>
          <?php $i++; } ?>
        </div>
    <?php } else { ?>
      <p class="text-center text-muted">No products available.</p>
    <?php } ?>
  </div>
</section>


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