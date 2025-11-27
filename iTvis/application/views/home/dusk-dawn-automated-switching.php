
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
  background-color:#e31e24;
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
  color: #333;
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

   
    .menu-item {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      padding: 16px 0;
      border-bottom: 1px solid #ccc;
    }

    
    .item-desc {
      font-style: italic;
      color: #555;
      margin-top: 5px;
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
.item-desc {
  color: #333;
  margin-bottom: 20px;
}
 .item-desc {
      font-style: italic;
      color: #555;
      text-align: left;
      margin-top: 5px;
      transition: color 0.3s ease;
    }


.big-img {
  max-width: 100%;
  height: auto;
  border-radius: 10px;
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


@keyframes bounce {
  0%   { transform: translateY(0); }
  30%  { transform: translateY(-10px); }
  50%  { transform: translateY(0); }
  70%  { transform: translateY(-5px); }
  100% { transform: translateY(0); }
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
</style>




<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Dusk To Dawn Automated Switching</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>
<section>
      
  <div class="container mt-5">
      
    <div class="row align-items-center">
      
      <!-- Left Column -->
            <div class="col-md-6">

      <div class="menu-item mb-4">
        <div class="item-desc">
         
Dusk to dawn automated switching is a common method used in many outdoor lighting systems, such as streetlights, parking lot lights, and building perimeter lights. This technology uses a light sensor to detect changes in ambient light levels and trigger an electronic circuit that controls the lighting system.            </div>
          
       </div>
      <div class="menu-item">

        <div class="item-desc">
         
           When the ambient light levels drop below a certain threshold, the light sensor detects this change and triggers the circuit to turn on the lights. Conversely, when the ambient light levels increase above the threshold, the light sensor detects this change and triggers the circuit to turn off the lights.            </div>
        
     </div>
      <div class="menu-item">

            <div class="item-desc">
             Dusk to dawn automated switching is an effective way to reduce energy consumption and improve the efficiency of outdoor lighting systems. By ensuring that lights are only on when they are needed, this technology can significantly reduce energy waste and lower operating costs.            </div>
        </div>
              
                <div class="menu-item">

            <div class="item-desc">
     In addition to energy savings, dusk to dawn automated switching of lights can also improve safety and security by ensuring that outdoor areas are always well-lit at night. This can help deter crime and accidents by providing clear visibility and increasing the perception of safety.

Overall, dusk to dawn automated switching of lights is an effective and convenient way to reduce energy consumption, improve efficiency, and enhance safety and security in outdoor lighting systems.          </div>
        </div>
        </div>
      <!-- Right Column -->
      <div class="col-md-6 text-center">
        <img src="<?= base_url('static/frontend/'); ?>images/switching-automation-dusk-down.webp" class="img-fluid big-img" alt="Automation">
      </div>
      </div>
    </div>
  </section>
  
</section>
 <div class="tools" id="tools">
     <h3 id="title">
  <span class="first-letter">F</span>eatures & 
  <span class="first-letter">B</span>enefits
</h3>

      <div class="container">
        <div class="box green">
          <div class="info">
            <h3>Day & Night based Switching</h3>
            <p>
           "Switches on lights, fans, or appliances automatically when motion is detected — no need to touch switches, ensuring better cleanliness and comfort."
            </p>
          </div>
          <div class="box-img"><img src="<?= base_url('static/frontend/'); ?>images/day-and-night-switch-sensor-500x500.webp" alt="" /></div>
        </div>
        <div class="box blue">
          <div class="info">
            <h3>Time based Switch off</h3>
            <p>
             "Lighting automatically adjusts based on room occupancy or daylight levels, ensuring illumination only when and where it's needed — reducing energy waste."
            </p>
          </div>
          <div class="box-img"><img src="<?= base_url('static/frontend/'); ?>images/417Zl5MROQL._UF1000,1000_QL80_.webp" alt="" /></div>
        </div>
        <div class="box blue">
          <div class="info">
            <h3>Energy saving & Safety</h3>
            <p>
              "Smart usage patterns and optimized operation extend the lifespan of lighting, fans, and air conditioners, reducing maintenance costs and replacements.".
            </p>
          </div>
          <div class="box-img"><img src="<?= base_url('static/frontend/'); ?>images/prod0-English-8275.webp" alt="" /></div>
        </div>
        <!-- <div class="box blue">-->
        <!--  <div class="info">-->
        <!--    <h3>Energy Saving</h3>-->
        <!--    <p>-->
        <!--     "Intelligent control systems minimize unnecessary power usage, helping you cut down on electricity bills while supporting a greener, eco-friendly lifestyle."-->
        <!--    </p>-->
        <!--  </div>-->
        <!--  <div class="box-img"><img src="<//?= base_url('static/frontend/'); ?>images/Maximize-Lighting-Efficiency-With-Intellisense-banner.jpg" alt="" /></div>-->
        <!--</div>-->
      </div>
    </div>
       <section class="section-new">

    <div class="section-fir">
  <div class="container">
    <h3 class="headline">
      <span class="underline-word">  <span class="first-letter">P</span>roduc</span>ts
    </h3>
      <div class="products-grid">
    <div class="product-card">
      <p>
        <span class="dot">.</span> Fixture Inbuilt Twilight Sensor
      </p>
    </div>

    <div class="product-card">
      <p>
        <span class="dot">.</span>Twilight Switch with Timer
      </p>
    </div>
      <div class="product-card">
      <p>
        <span class="dot">.</span>Defensor Sensors
      </p>
    </div>
  </div>
</div>
</div>
     <div class="section-one">
  <div class="container">
    <h3 class="headline">
      <span class="underline-word">  <span class="first-letter">A</span>pplicati</span>on
    </h3>
 

    <div class="application-grid">
        <div class="app-card"
      <p>
        <span class="dot">.</span> Outdoor Lights </p>
    </div>

    <div class="app-card">
      <p>
        <span class="dot">.</span> Garden Lights
      </p>
    </div>
     <div class="app-card">
      <p>
        <span class="dot">.</span> Street Light feeder
      </p>
    </div>
  </div>
</div>
</div>
</section>
<section style="background-color:#000;text-align:center;padding:4rem;">
        <div class="container">
            <h2 style="color:#fff;font-size: 50px;">  <span class="first-letter">C</span>ontact
              <span class="first-letter">u</span>s</h2><br><br>
            <h4 style="color:#fff">For More Details About Products & Solutions</h4><br>
            <!--<p style="color:#fff">Feel free to contact us</p>-->
           <a href="<?= base_url('home/contact/'); ?>">   <button style="background-color:#e31e24;">Get in Touch</button></a> 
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