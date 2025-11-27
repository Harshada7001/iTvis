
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

</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Meeting Room Automation</h4>
                    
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
            All in one DALI DUO Standalone Sensor with 2 channels for 25+25 DALI devices. Automatic light control by daylight harvesting & energy saving by occupancy based ON-OFF. Can connect Non DALI Devices by using DALI switching relay. Scene control by remote control or push button. Auto ON-OFF. Automatic & Semi automatic switching.
          </p>
        </div>

<!--        <div class="content-box p-4 shadow-sm rounded">-->
<!--          <p class="text-muted mb-0">-->
<!--  APC Sensors detect natural light and adjust artificial lighting to maintain consistent illumination, save energy, and enhance comfort. They can also monitor temperature and humidity for smart building automation.-->
<!--</p>-->

<!--        </div>-->
        <br>
        <a href="https://www.esylux.com/innovations/light-control-with-dali-2"
            class="btn btn-gradient btn-lg rounded-pill shadow-sm" target="_blank"> More Info</a>

      </div>

      <!-- Right Column (Image large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/dalli-duo-technology.webp" 
               class="img-fluid" 
               alt="Automation">
        </div>
      </div>

    </div>
  </div>
</section>
<br>
<!--     <h3 id="title">-->
<!--  <span class="first-letter">F</span>eatures & -->
<!--  <span class="first-letter">B</span>enefits-->
<!--</h3>-->

  <!-- Features & Benefits Section -->
<section class="features-benefits">
  <div class="container">
    <div class="fb-wrapper">

      <!-- Features -->
      <div class="fb-box">
        <h3 class="fb-title">Features</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Entire Meeting room energy management by single sensor</li>
          <li><span class="tick">✔</span> Dimming & Scene control for meeting/presentation scenarios</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Daylight harvesting</li>
          <li><span class="tick">✔</span> Hygiene Switching</li>
          <li><span class="tick">✔</span> Energy Saving</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<!-- Products Section -->
<section class="products-app-section">
  <div class="container">

    <!-- Products -->
    <h4 class="section-title">Products</h4>
    <ul class="products-inline">
      <li>DALI DUO Sensors with Mask(2 Channel)</li>
      <li>User Remote Sensors</li>
      <li>DALI Power Supply / DALI Relay</li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">Applications</h4>
    <ul class="products-inline">
  <li>Conference Rooms</li>
  <li>Class rooms</li>
  <li>Offices</li>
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
