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

</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">LMS by DALI-2 APC </h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>
        
<section class="py-5 bg-light">
  <div class="container mt-5">
    <div class="row align-items-center">

      <!-- Left Column (Content small boxes) -->
      <div class="col-md-4" data-aos="fade-right">

        <div class="content-box p-4 shadow-sm rounded mb-4">
          <p class="text-muted mb-0">
            <li><b>- Technology</b></li>
            1) Lighting Management System (LMS) using standalone DALI-2 all-in-one sensor with inbuilt power supply.<br> 
            2) 16 groups and 16 scenes.<br> 
            3) Additional switching termination for HVAC or ON-OFF lighting.<br>
            4) Can accommodate DALI-2 BMS sensors for room-wise presence detection and LUX level input.
          </p>
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
         <p class="text-muted mb-0">
            APC Sensors adjust artificial lighting based on natural light, saving energy and enhancing comfort. They can also monitor temperature and humidity for smart building automation, boosting efficiency and productivity.
        </p>

          
        </div>

       

      </div>

      <!-- Right Column (Image large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/lighting-mngmt.webp" 
               class="img-fluid" 
               alt="Automation">
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Features & Benefits Section -->
<section class="features-benefits">
  <div class="container">
    <div class="fb-wrapper">

      <!-- Features -->
      <div class="fb-box">
        <h3 class="fb-title">Features</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Digitalization of Assets</li>
          <li><span class="tick">✔</span> Remote Control, Monitoring & Scheduling</li>
          <li><span class="tick">✔</span> Data Analytics</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Energy Saving</li>
          <li><span class="tick">✔</span> Daylight Harvesting</li>
          <li><span class="tick">✔</span> Dimming, Scene Controls</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- Products & Applications Section -->
<section class="products-app-section">
  <div class="container">

    <!-- Products -->
    <h4 class="section-title">Products</h4>
    <ul class="products-inline">
      <li>DALI-2 APC LMS Sensor with Mask</li>
      <li>DALI-2 BMS Sensor with Mask</li>
      <li>DALI-2 Push Button</li>
      <li>DALI Relay</li>
      
    </ul>

    <!-- Applications -->
    <h4 class="section-title">Applications</h4>
    <ul class="products-inline">
      <li>All types of Industrial & Commercial Building</li>
      <li>Offices</li>
      <li>Schools / Colleges</li>
      <li>Hotels & Hospitals</li>
      <li>Retail Showrooms</li>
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


<!-- Optional: AOS library for scroll animations -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>