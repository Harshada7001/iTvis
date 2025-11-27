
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
/* Global settings ⬆️*/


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

</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Mood Lighting & Scene Control - Dali Wired Solutions</h4>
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
            1) DALI Controller with inbuilt power supply to control up to 50 DALI drivers/DALI relay (DT6/DT8).<br>
            2) Create 4 groups and 4 scenes by using DALI master controller.<br>
            3) Make it wireless by using Bluetooth to DALI couplers. Recall scenes using mobile app or RF remote.
          </p>
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
          <p class="text-muted mb-0">
  Mood lighting and scene control let users customize color, intensity, and presets for different ambiances. Using LEDs and smart controls, these features provide flexible, personalized lighting for homes, businesses, and hospitality spaces.
</p>

         
        </div>

      </div>

      <!-- Right Column (Image large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/mood-lightning-scene-control.webp" 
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
          <li><span class="tick">✔</span> Mood Lighting Scenes</li>
          <li><span class="tick">✔</span> Group Control</li>
          <li><span class="tick">✔</span> Individual Control</li>
          <li><span class="tick">✔</span> Dimming</li>
          <li><span class="tick">✔</span> CCT Tuning</li>
          <li><span class="tick">✔</span> Circadian Lighting</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Emotional Effective Lighting</li>
          <li><span class="tick">✔</span> Can control Non-DALI devices as well</li>
          <li><span class="tick">✔</span> Standard Bell Push Dimming</li>
          <li><span class="tick">✔</span> Wired & Wireless from same system</li>
          <li><span class="tick">✔</span> With or Without Sensor Control</li>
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
      <li>DALI Touch Controller DT6</li>
      <li>DALI Touch Controller DT8</li>
      <li>RF + Bluetooth CCT Remote Controller</li>
      <li>RF + Bluetooth Dimming Remote</li>
      <li>Bluetooth to DALI Converter</li>
      <li>DALI Master Controller</li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">Applications</h4>
    <ul class="products-inline">
      <li>Apartment, Villa, Farm House</li>
      <li>Restaurants, Hotels</li>
      <li>Club, Spa, Gym</li>
      <li>Home Theatre</li>
      <li>Landscape Lighting Control</li>
      <li>Meeting Rooms</li>
      <li>Offices</li>
      <li>Video Conference Room</li>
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