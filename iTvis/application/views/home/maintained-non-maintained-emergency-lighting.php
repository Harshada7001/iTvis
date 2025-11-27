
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

    .menu-left {
      flex: 1 1 60%;
      margin-start:10rem;
    }

    /*.menu-item {*/
    /*  display: flex;*/
    /*  justify-content: space-between;*/
    /*  align-items: flex-start;*/
    /*  padding: 16px 0;*/
    /*  border-bottom: 1px solid #ccc;*/
    /*}*/

    .item-name {
      font-size: 1.2em;
      font-weight: 600;
    }

    .item-desc {
      font-style: italic;
      color: #555;
      margin-top: 5px;
    }

    .item-price {
      font-weight: bold;
      background: #333;
      color: #fff;
      padding: 4px 8px;
      border-radius: 4px;
      white-space: nowrap;
    }

    .menu-right {
      flex: 1 1 35%;
      text-align: center;
    }

    .menu-right h2 {
      font-size: 1.8em;
      color: #d33;
      text-shadow: 1px 1px 1px #ccc;
      margin-bottom: 10px;
    }

    /*.menu-right img {*/
    /*  width: 100%;*/
    /*  max-width: 350px;*/
    /*  border-radius: 8px;*/
    /*}*/

    @media (max-width: 768px) {
      .menu-container {
        flex-direction: column;
      }
      .menu-right {
        margin-top: 30px;
      }
    }
    .img-fluid {
    max-width: 100%!important; 
    height: auto;
    /*margin-top:2rem;*/
}
.item-desc {
  color: #333; /* default black/dark */
  transition: color 0.3s ease;
}

/* On hover: change color to red */
.menu-item:hover .item-desc {
  color: #e31e24;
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


.card-text {
  font-size: 1.1rem;
  margin: 0;
  display: flex;
  align-items: center;
}

.dot {
  color: red;
  font-weight: bold;
  margin-right: 8px;
}
.card1 {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    padding: 30px 30px;
    margin-bottom: 21px;
    width: 27rem;
    display: inline-block;
    border: 1px solid black;
    margin: 2rem;
    transition: all 0.3s ease; /* Smooth transition */
}
.card1:hover {
  background-color: #000;  /* Black background on hover */
  color: #fff;             /* White text on hover */
}

.card1:hover .card-text {
  color: #fff;             /* Ensure text inside is white too */
}

.card1:hover .dot {
  color: #fff;             /* Ensure dot is white too */
}
.card:hover {
  animation: bounce 0.6s;
}
.card:hover {
  background-color: #000;  /* Black background on hover */
  color: #fff;             /* White text on hover */
}

.card:hover .card-text {
  color: #fff;             /* Ensure text inside is white too */
}

.card:hover .dot {
  color: #fff;             /* Ensure dot is white too */
}

@keyframes bounce {
  0%   { transform: translateY(0); }
  30%  { transform: translateY(-10px); }
  50%  { transform: translateY(0); }
  70%  { transform: translateY(-5px); }
  100% { transform: translateY(0); }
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
.item-desc {
  color: #333;
  margin-bottom: 20px;
}

.big-img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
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


.section-new {
  padding: 20px 0;
  background: url("../../images/section-bg.webp") center/cover no-repeat;
  position: relative;
  z-index: 1;
}

.section-new::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(255, 255, 255, 0.6); /* Soft overlay for better readability */
  backdrop-filter: blur(4px);
  z-index: -1;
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

@media (max-width: 768px) {
  .pricing-table  {
    display: flex;           /* make it flex */
    flex-direction: column;  /* stack vertically */
    gap: 20px;               /* space between cards */
  margin:0px!important;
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


.content-box {
    background: #fff;
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.content-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}

.image-wrapper {
    border-radius: 20px;
    overflow: hidden;
}

.zoom-img {
    transition: transform 0.6s ease;
}
.zoom-img:hover {
    transform: scale(1.05);
}

</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Fire Escape Lighting Solution - Maintained & Non Maintained Emergency Lighting</h4>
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
            Cause of most of the fire accidents are short circuits. Even the DG and Inverter backup wires get disconnected or melt during fire. This creates complete darkness and makes evacuation difficult. The real Fire Escape Lighting is something where the light is ON during emergencies. Presenting both maintained & non-maintained fire escape lighting fixtures. Recess, surface & industrial luminaires are available.
          </p>
        </div>

        <div class="content-box p-4 shadow-sm rounded mb-4">
          <p class="text-muted mb-0">
 Fire escape lighting, including exit signs and emergency fixtures, ensures safe evacuation during fires or power outages. Clearly marked exits, automatic illumination in key areas, and regular maintenance are essential for reliable emergency guidance.          </p>
        </div>


      </div>

      <!-- Right Column (Image large) -->
      <div class="col-md-8 text-center" data-aos="fade-left">
        <div class="image-wrapper rounded overflow-hidden">
          <img src="<?= base_url('static/frontend/'); ?>images/maintained_non_maintained_emergency_lighting.webp" 
               class="img-fluid" 
               alt="Fire Escape Lighting">
        </div>
      </div>

    </div>
  </div>
</section> <br>
<!--     <h3 id="title">-->
<!--  <span class="first-letter">F</span>eatures & -->
<!--  <span class="first-letter">B</span>enefits-->
<!--</h3>-->

<section class="features-benefits">
  <div class="container">
    <div class="fb-wrapper">
      
      <!-- Features -->
      <div class="fb-box">
        <h3 class="fb-title">Features</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Safety</li>
        </ul>
      </div>

      <!-- Benefits -->
      <div class="fb-box">
        <h3 class="fb-title">Benefits</h3>
        <ul class="fb-list">
          <li><span class="tick">✔</span> Illumination till the fixture get melted</li>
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
      <li>iFire</li>
      <li>Weather Proof</li>
      <li>Fire Escape Kit</li>
      <li>Fusion</li>
      <li>Excel</li>
      <li>Ultra</li>
    </ul>

    <!-- Applications -->
    <h4 class="section-title">
      Applications
    </h4>

    <ul class="products-inline">
      <li>Industries</li>
      <li>Commercial Buildings</li>
      <li>Warehouses</li>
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


<!-- Optional: AOS for scroll animation -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({ duration: 1000, once: true });
</script>
