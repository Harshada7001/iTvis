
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
/* Container Media ⬇️*/
.container {
  width: 100%;
  margin-right: auto;
  margin-left: auto;
  padding-left: 0.5rem;
  padding-right: 0.5rem;
}

/* xs */
@media (min-width: 475px) {
  .container {
    max-width: 475px;
  }
}
/* sm */
@media (min-width: 640px) {
  .container {
    max-width: 640px;
  }
}
/* md */
@media (min-width: 768px) {
  .container {
    max-width: 768px;
  }
}
/* lg */
@media (min-width: 1024px) {
  .container {
    max-width: 1024px;
  }
}
/* xl */
@media (min-width: 1280px) {
  .container {
    max-width: 1280px;
  }
}
/* 2xl */
/*@media (min-width: 1536px) {*/
/*  .container {*/
/*    max-width: 1536px;*/
/*  }*/
/*}*/
/* Container Media ⬆️ */
.tools {
  padding-top: 60px;
  padding-bottom: 60px;
  background-color: #f6f5f6;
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
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Human centric lighting</h4>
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
            World’s first Human Centric Lighting system with POE (Power Over Ethernet) & DALI (Digitally Addressable Lighting Interface) together. Biological effective lighting & Emotional effective lighting. Automatic CCT change & Dimming to deliver application-based Human Centric Lighting. Scheduled light shower and sunlight-like daylight, inside room. 100% safety as no 230V wiring required for luminaires. Flicker-free lights for visual comfort.
          </p>
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
         <p class="text-muted mb-0">
              Human Centric Lighting (HCL) adjusts brightness and color temperature throughout the day to align with the body’s circadian rhythm, enhancing mood, alertness, sleep, and productivity—ideal for offices, schools, and healthcare.
            </p>

        </div>
            <a href="https://elc-presenter.esylux.visionsbox.de/?locale=en&location=Start"
            class="btn btn-gradient btn-lg rounded-pill shadow-sm" target="_blank"> More Info</a>
       
      </div>

      <!-- Right Column (Image large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/human-centric.webp" 
               class="img-fluid" 
               alt="Automation">
        </div>
      </div>

    </div>
  </div>
</section>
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
          <li><span class="tick">✔</span> Stress free ambience & comfort</li>
          <li><span class="tick">✔</span> Flicker free lights</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Light wellness</li>
          <li><span class="tick">✔</span> Error free productivity & many intangible benefits</li>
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
      <li>ELC Sensors for PoE HCL</li>
      <li>Scene Controller ELC</li>
      <li>DALI Relay</li>
      <li>POE + DALI Controller - HCL </li>
      <li>Excel Recess 2*2 Luminaires</li>
      <li>DALI-2 APC 30</li>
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