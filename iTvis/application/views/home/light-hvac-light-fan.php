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
  background-color: #e31e24;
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
  color: #333;
}
/* Blue 🔵 */
.tools .blue:hover,
.tools .blue:hover .box-img::after {
  background-color: #e31e24;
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
  color: #333;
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
    
    
    .pricing-table {
      display: flex;
      gap: 2rem;
      justify-content: center;
      flex-wrap: wrap;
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
    


    @media (max-width: 768px) {
      .menu-container {
        flex-direction: column;
      }
     
    }
    .img-fluid {
    /*max-width: 135%!important; */
    height: auto;
    /*margin-top:8rem;*/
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


</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Switching Automation - Automated Switching Of Lights By Sensors</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>
        
        
<section class="py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left Column (Content - smaller) -->
      <div class="col-md-4" data-aos="fade-right">
        <div class="content-box p-4 shadow-sm rounded mb-4">
          <h4 class="fw-bold text-primary mb-3">Technology</h4>
          <ul class="list-unstyled mb-3">
            <li><b>- PIR Sensors:</b> 2 channels – one for lights and the other for HVAC switching through contactor or dry contact.</li>
          </ul>
         
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
            
           <p class="text-muted">
  Switching automation for lights combined with HVAC or fans helps buildings save significant energy while improving occupant comfort. Occupancy sensors detect presence to automatically turn systems on or off, ensuring an efficient, well-lit, and comfortable environment at all times.
</p>
        </div>

      </div>

      <!-- Right Column (Image - larger) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/swithching-automation-light-fan.webp" 
               class="img-fluid" 
               alt="Switching Automation Light & Fan">
        </div>
      </div>

    </div>
  </div>
</section>


<div class="tools" id="tools">
  <div class="container">
    <section class="features-benefits">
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
            <li><span class="tick">✔</span> Long life of Lights, Fan & A/C</li>
          </ul>
        </div>

      </div>
    </section>
  </div>
</div>
    
    
    
<section class="products-app-section">
  <div class="container">
    <!-- Products -->
    <h4 class="section-title">
      Products
    </h4>

    <ul class="products-inline">
      <li>2 Channel PLUS Sensors</li>
      <li>Light + Exhaust Fan Sensors</li>
      <li>PIR ON-OFF Plus Sensors</li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">
      Applications
    </h4>

    <ul class="products-inline">
  <li>A/C Office Cabins, Meeting Rooms, Industries (Light + Industrial Fan)</li>
  <li>Washrooms (Light + Exhaust Fan)</li>
  <li>Corridors, Hospitals, Canteens & Outdoor</li>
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
<!--<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">-->
<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>-->
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>
