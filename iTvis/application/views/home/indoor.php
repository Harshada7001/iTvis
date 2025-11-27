
<style>
    #title {
  width: fit-content;
  margin: 0 auto 60px;
  font-weight: 600;
  position: relative;
}

#title::after {
  content: "";
  background: var(--main-color);
  width: 80%;
  height: 5px;
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  border-radius: 6px;
}
#title:hover::after {
  width: 100%;
  transition: var(--transition);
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

.features-section {
  position: relative;
  overflow: hidden;
  padding: 100px 5%;
  background: #0e0e0e; /* Fallback color */
  color: white;
  z-index: 1;
}
</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Dimming & Daylight Harvesting – Indoor</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>

<!-- Dimming & Automation Section -->
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">

      <!-- Left Column (Content - small) -->
      <div class="col-md-4" data-aos="fade-right">
        <div class="content-box p-4 shadow-sm rounded mb-4">
          <h5 class="fw-bold text-primary mb-3">Technology</h5>
          <ul class="list-unstyled mb-3">
            <li>1) Auto/manual dimming by way of <b>DALI broadcast</b>. Presence/motion detection by PIR technology.</li>
            <li>2) Auto/manual dimming by way of <b>1-10V broadcast</b>. Presence/motion detection by PIR technology.</li>
            <li>3) Option of semi automation (switch ON by push button and switch OFF automatically).</li>
            <li>4) Configuration/scene recalls by using IR remote.</li>
          </ul>
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
          <p class="text-muted mb-0">
              Dimming and <b>daylight harvesting</b> save energy by adjusting light levels based on occupancy and natural light, enhancing comfort, productivity, and lighting efficiency.
            </p>

        </div>

       
      </div>

      <!-- Right Column (Image - large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper-new rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/switching-automation-dusk-down.webp" 
               class="img-fluid zoom-img" 
               alt="Automation">
        </div>
      </div>

    </div>
  </div>
</section> 



<section class="features-benefits">
  <div class="container">
    <div class="fb-wrapper">

      <!-- Features -->
      <div class="fb-box">
        <h3 class="fb-title">Features</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Auto Dimming & power saving based on daylight</li>
          <li><span class="tick">✔</span> Hygiene Automated Switching</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Manual Dimming by Push button / Remote</li>
        </ul>
      </div>

    </div>
  </div>
</section>

  
<section class="products-app-section">
  <div class="container">
    <!-- Products -->
    <h4 class="section-title">
      Products
    </h4>

    <ul class="products-inline">
      <li>DALI Set</li>
      <li>Mini Sensor</li>
      <li>Fixture Inbuilt Sensors</li>
      <li>Daylight Harvesting Switch</li>
      <li>DALI HF Sensor REcess Mount with Inbuilt Power Supply </li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">
      Applications
    </h4>

    <ul class="products-inline">
  <li>Offices with glass façade / window</li>
  <li>Corridors, Lobby, Parking area</li>
  <li>Meeting Rooms (presentation)</li>
</ul>

    
    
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



<!-- AOS CSS + JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>