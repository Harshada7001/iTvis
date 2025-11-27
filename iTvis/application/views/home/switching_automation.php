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
/*.container {*/
/*  width: 100%;*/
/*  margin-right: auto;*/
/*  margin-left: auto;*/
/*  padding-left: 0.5rem;*/
/*  padding-right: 0.5rem;*/
/*}*/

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
.tools .container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(413px, 1fr));
  grid-gap: 30px;
}
.tools .box {
  border-radius: 10px;
  margin-bottom: 45px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}
@media (max-width: 1280px) {
  .tools .box {
    padding: 35px 10px;
    text-align: center;
    justify-content: center;
  }
  .tools .box .box-img {
    display: none;
  }
}
.tools .box h3 {
  margin: 0 0 15px 15px;
  font-size: 16px;
  font-weight: bold;
}
.tools .box p {
  color: #474747;
  max-width: 545px;
  margin-left: 15px;
  font-weight: 600;
  line-height: 1.5;
}
/* Green 🟢 */
.tools .green:hover,
.tools .green:hover .box-img::after {
  background-color: rgb(43, 168, 43);
  transition: var(--transition);
}
.tools .green:hover h3,
.tools .green:hover p {
  color: white;
  transition: var(--transition);
}
.tools .box .box-img {
  width: 500px;
  height: 100%;
  position: relative;
  overflow: hidden;
  border-radius: 0 10px 10px 0;
}
.tools .box .box-img img {
  width: 100%;
  height: 100%;
}
.tools .green {
  box-shadow: 0px 0px 10px 0px rgb(43, 168, 43);
}
.tools .green .box-img::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  background-color: rgba(43, 168, 43, 0.3);
}
.tools .green .box-img::after {
  content: "";
  position: absolute;
  background-color: #f6f5f6;
  width: 139px;
  height: calc(100% + 100px);
  top: -81px;
  left: -74px;
  transform: rotate(32deg);
}
.tools .green h3 {
  color: rgb(43, 168, 43);
}
/* Blue 🔵 */
.tools .blue:hover,
.tools .blue:hover .box-img::after {
  background-color: rgb(47, 47, 214);
  transition: var(--transition);
}
.tools .blue:hover h3,
.tools .blue:hover p {
  color: white;
  transition: var(--transition);
}

.tools .blue {
  box-shadow: 0px 0px 10px 0px rgb(47, 47, 214);
}
.tools .blue .box-img::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  background-color: rgba(47, 47, 214, 0.3);
}
.tools .blue .box-img::after {
  content: "";
  position: absolute;
  background-color: #f6f5f6;
  width: 139px;
  height: calc(100% + 100px);
  top: -81px;
  left: -74px;
  transform: rotate(32deg);
}
.tools .blue h3 {
  color: rgb(47, 47, 214);
}
/* Red 😡 */
.tools .red:hover,
.tools .red:hover .box-img::after {
  background-color: red;
  transition: var(--transition);
}
.tools .red:hover h3,
.tools .red:hover p {
  color: white;
  transition: var(--transition);
}

.tools .red {
  box-shadow: 0px 0px 10px 0px var(--main-color);
}
.tools .red .box-img::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  background-color: rgba(47, 47, 214, 0.3);
}
.tools .red .box-img::after {
  content: "";
  position: absolute;
  background-color: #f6f5f6;
  width: 139px;
  height: calc(100% + 100px);
  top: -81px;
  left: -74px;
  transform: rotate(32deg);
}
.tools .red h3 {
  color: var(--main-color);
}

.tools .box:last-child {
  text-align: center;
  justify-content: center;
  /*background-color: #c7c6c6;*/
}
    .menu-container {
      display: flex;
      justify-content: space-between;
      gap: 40px;
      flex-wrap: wrap;
    }

    
    @media (max-width: 768px) {
      .menu-container {
        flex-direction: column;
      }
      
    }
    .img-fluid {
    /*max-width: 121%!important; */
    height: auto;
    margin-top:0rem;
}

/* Middle text always active (red) */
.active-item .item-desc {
  color: #e31e24;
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
.first-letter{
    color:#e31e24;
}


.headline {
  font-size: 1.6em;
  margin-top: 30px;
  margin-bottom: 10px;
}

.underline-word {
  border-bottom: 4px solid red;
  padding-bottom: 2px;
  display: inline-block;
}

.card {
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  padding: 16px 20px;
  margin-bottom: 20px;
  border: 1px solid black;
   transition: all 0.3s ease; /* Smooth transition */
   
}

/*.section {*/
/*  padding: 20px 0;*/
/*  background: #f9f9f9;*/
/*}*/

/*.container {*/
/*  max-width: 1100px;*/
/*  margin: 0 auto;*/
/*  padding: 0 20px;*/
/*  text-align: center;*/
/*}*/

.headline {
  font-weight: 600;
  margin-bottom: 40px;
  color: #333;
  position: relative;
  display: inline-block;
}

.headline::after {
  content: "";
  display: block;
  width: 60%;
  height: 3px;
  background: #e63946;
  margin: 8px auto 0;
  border-radius: 2px;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 25px;
}

.product-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
  padding: 25px;
  text-align: left;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  border-left: 5px solid #e63946;
}

.product-card p {
  margin: 0;
  font-size: 1.1rem;
  color: #333;
  display: flex;
  align-items: center;
}

.product-card .dot {
  color: #e63946;
  font-size: 1.4rem;
  margin-right: 10px;
}

.product-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.product-card:hover p {
  color: #e63946;
}


.application-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 35px;
}

.app-card {
  background: rgba(255, 255, 255, 0.7);
  border-radius: 16px;
  padding: 35px 25px;
  text-align: center;
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255,255,255,0.3);
  box-shadow: 0 8px 25px rgba(0,0,0,0.08);
  transition: all 0.4s ease;
  position: relative;
}

.icon-wrap {
  font-size: 2.2rem;
  margin-bottom: 15px;
  color: #e63946;
  transition: transform 0.4s ease;
}


.section-new::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(255, 255, 255, 0.6); /* Soft overlay for better readability */
  backdrop-filter: blur(4px);
  z-index: -1;
}

.container {
  position: relative;
  z-index: 2;
}
.app-card p {
  margin: 0;
  font-size: 1.1rem;
  font-weight: 500;
  color: #333;
  line-height: 1.4;
}

/* Hover effect */
.app-card:hover {
  transform: translateY(-10px) scale(1.03);
  box-shadow: 0 15px 35px rgba(0,0,0,0.12);
  background: linear-gradient(135deg, #e63946, #ff6f61);
  color: #fff;
}

.app-card:hover .icon-wrap {
  transform: rotate(15deg) scale(1.2);
  color: #fff;
}

.app-card:hover p {
  color: #fff;
}


.pricing-table {
      display: flex;
      gap: 2rem;
      justify-content: center;
      flex-wrap: wrap;
      margin:25px;
    }

    .plan {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      width: 35%;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .plan-header {
      padding: 1rem;
      color: #fff;
      font-weight: bold;
      font-size: 1.2rem;
    }

    .basic {
      background: #e31e24; /* red */
    }

    .pro {
      background: #212529; /* blue */
    }

    .plan ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .plan ul li {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 1rem;
      border-bottom: 1px solid #eee;
    }

    .plan ul li i {
      color: #009688;
    }

    .plan ul li.no i {
      color: #e91e63;
    }
    .plan ul li {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  border-bottom: 1px solid #eee;
  position: relative;
  overflow: hidden;
  transition: background 0.3s ease, padding-left 0.3s ease;
}

.plan ul li:hover {
  background: #f5f5f5;  /* light background on hover */
  padding-left: 1.5rem;  /* shift text right */
}


 .image-wrapper {
    border-radius: 20px;
    overflow: hidden;
  }


  .content-box {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  }

@media (max-width: 768px) {
  .pricing-table  {
    display: flex;           /* make it flex */
    flex-direction: column;  /* stack vertically */
    gap: 20px;               /* space between cards */
  margin:10px!important;
    width: 100%!important;             /* use full width on mobile */
  }
     .plan {
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      width: 100%;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  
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
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Switching Automation - Automated Switching Of Lights By Sensors</h4>
             
                </div>
            </div>
        </section>
        
        
        
        
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      
     
      
      <!-- Content Column -->
      <div class="col-md-5" data-aos="fade-left">
        <div class="content-box p-3">
          <h3 class="mb-3 fw-bold text-primary">Switching Automation</h3>
          <ul class="list-unstyled mb-4">
            <li class="mb-2"><b>- PIR Technology:</b> Presence/motion detection by human body temperature radiation. Best for controlled ambient temperature applications.</li>
            <li><b>- High Frequency Technology:</b> Emits microwave signals to detect moving objects. Best for higher ambient areas and hidden applications.</li>
          </ul>
          <p class="text-muted">
            Switching automation uses PIR and HF technology to detect activity, automatically control lights, cut energy use, lower bills, and enhance comfort.
          </p>
        </div>
        <br>
        <a href="https://www.esylux.com/innovations/demand-driven-automation"
            class="btn btn-gradient btn-lg rounded-pill shadow-sm" target="_blank"> More Info</a>
      </div>

 <!-- Image Column - Larger Emphasis -->
      <div class="col-md-7 mb-4 mb-md-0" data-aos="fade-right">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/switching_automation.webp" 
               class="img-fluid" 
               alt="Switching Automation">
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
          <li><span class="tick">✔</span> Handsfree Hygiene Switching</li>
          <li><span class="tick">✔</span> Energy Saving</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Demand Driven Lighting</li>
          <li><span class="tick">✔</span> Daylight Based Switch OFF</li>
          <li><span class="tick">✔</span> Long Life of Luminaires</li>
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
      <li>PIR Sensors with Mask</li>
      <li>HF Slim Sensor</li>
      <li>Surface Mounted PIR Sensors</li>
      <li>Recess Mounted PIR & HF Sensors</li>
      <li>HF Hidden Sensor</li>
      <li>Mini Sensor</li>
      <li>Flat Sensor</li>
      <li>Sensor with Remote</li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">
      Applications
    </h4>

    <ul class="products-inline">
  <li>For any light switching</li>
  <li>Offices, Industries, Warehouses, Classrooms</li>
  <li>Corridors, Hospitals, Canteens & Outdoor</li>
</ul>

    
  </div>
</section>


<!--<section style="background-color:#000;text-align:center;padding:4rem;">-->
<!--        <div class="container">-->
<!--            <h2 style="color:#fff;font-size: 50px;">  <span class="first-letter">C</span>ontact-->
<!--              <span class="first-letter">u</span>s</h2><br><br>-->
<!--            <h4 style="color:#fff">For More Details About Products & Solutions</h4><br>-->
            <!--<p style="color:#fff">Feel free to contact us</p>-->
<!--         <a href="<?//= base_url('home/contact/'); ?>">     <button style="background-color:#e31e24;">Get in Touch</button></a> -->
<!--        </div>-->
<!--    </section>-->
    
    
    
    
 
    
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
<!--<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>-->
<script>
  AOS.init({
    duration: 1000, // animation speed
    once: true      // animate only once
  });
</script>