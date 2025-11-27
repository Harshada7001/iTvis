 <style>
 
    .about-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 5%;
      flex-wrap: wrap;
    }

    .about-left {
      flex: 1;
      position: relative;
      min-width: 300px;
      max-width: 48%;
    }

    .about-left .main-image {
      width: 100%;
      border-radius: 50%;
      overflow: hidden;
      position: relative;
    }

    .about-left img {
      width: 100%;
      display: block;
      border-radius: 50%;
    }

    .experience-badge {
      position: absolute;
      top: 50%;
      left: -30px;
      transform: translateY(-50%);
      background: linear-gradient(135deg, #ff005a, #a636e4);
      color: #fff;
      padding: 20px 15px;
      border-radius: 10px;
      font-size: 22px;
      text-align: center;
      width: 100px;
    }

    .experience-badge span {
      font-size: 14px;
      display: block;
      margin-top: 5px;
    }

   .main-image {
  width: 300px;           /* Set width */
  height: 300px;          /* Match height for circle */
  border-radius: 50%;     /* Makes it circular */
  overflow: hidden;       /* Hide overflow */
  position: relative;
  margin: auto;
}

.main-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;      /* Ensure it doesn't stretch */
  display: block;
}

.circle-img {
  position: absolute;
  width: 100px;
  height: 100px;
  border-radius: 50%;
  overflow: hidden;
  border: 6px solid #fff;
  background: #eee;
}

.circle-img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.circle-img.top {
  top: -20px;
  right: -20px;
}

.circle-img.bottom {
  bottom: -20px;
  left: -20px;
}

    .about-right {
      flex: 1;
      padding-left: 40px;
      max-width: 48%;
      min-width: 300px;
    }

    .about-right h5 {
      color: #f3276b;
      text-transform: uppercase;
      font-weight: 600;
      margin-bottom: 10px;
      opacity: .05;
      color: var(--color-dark);
    font-size: 80px;
    right: unset;
    left: 50%;
    transform: translateX(-50%);
    opacity: .05;
    z-index: -1;
    }

    .about-right h2 {
      font-size: 36px;
      font-weight: 700;
      line-height: 1.3;
      margin-bottom: 20px;
    }

    .about-right h2 span {
      color: #f3276b;
    }

    .about-right p {
      font-size: 16px;
      color: #666;
      margin-bottom: 30px;
    }

    .about-list {
      list-style: none;
      padding: 0;
      margin-bottom: 40px;
    }

    .about-list li {
      margin-bottom: 12px;
      font-weight: 600;
    }

    .about-list li::before {
      content: attr(data-num) ". ";
      color: #f3276b;
      font-weight: bold;
    }

    .discover-btn {
      display: inline-block;
      padding: 14px 30px;
      background: linear-gradient(135deg, #f3276b, #9b3de2);
      color: #fff;
      font-weight: bold;
      text-decoration: none;
      border-radius: 30px;
      transition: all 0.3s ease;
    }

    .discover-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }

    @media(max-width: 768px) {
      .about-section {
        flex-direction: column;
      }

      .about-right {
        padding-left: 0;
        margin-top: 40px;
      }
    }
    
     .services-section {
  padding: 80px;
  text-align: center;
    background-image: url('<?= base_url("static/frontend/images/section/service-bg.png"); ?>');
  background-size: cover;               /* Or 'contain' or 'cover' based on your pattern */
  background-position: center;
}

    .services-section h5 {
      color: #e02424;
      text-transform: uppercase;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .services-section h2 {
      font-size: 36px;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .services-section p {
      max-width: 600px;
      margin: 0 auto 40px;
      color: #fff;
      font-size: 16px;
    }

    .services-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 30px;
      justify-content: center;
    }

    .service-card {
      position: relative;
      width: 360px;
      height: 350px;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease;
      background-color: #fff;
    }

    .service-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.4s ease;
    }

    .service-card:hover img {
      transform: scale(1.1);
    }

    .service-overlay {
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: rgba(250, 17, 18, 0.9);
      color: #fff;
      padding: 20px;
      transition: all 0.3s ease;
      border-radius: 5px;
    padding: 28px 30px;
    position: relative;
    }

    .service-overlay h4 {
      margin: 0;
      font-size: 20px;
      font-weight: 600;
    }

   .service-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: rgba(224, 36, 36, 0.9);
  color: #fff;
  padding: 20px;
  height: 60px; /* default height: only heading visible */
  overflow: hidden;
  transition: height 0.4s ease;
}

.service-card:hover .service-overlay {
  height: 120px; /* expanded height on hover */
}

/* Paragraph hidden by default */
.service-overlay p {
  opacity: 0;
  visibility: hidden;
  transform: translateY(10px);
  transition: all 0.3s ease;
}

/* Show paragraph only on hover */
.service-card:hover .service-overlay p {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}


    .icon-box {
      position: absolute;
      top: 15px;
      right: 15px;
      background-color: #fff;
      padding: 12px;
      border-radius: 10px;
    }

    .icon-box img {
      width: 30px;
      height: 30px;
    }

    @media(max-width: 992px) {
      .services-grid {
        flex-direction: column;
        align-items: center;
      }

      .service-card {
        width: 90%;
      }
    }
    
   .card {
  width: 95%;
  height: 85%;
  padding: 2em 1.5em;
  background:linear-gradient(#ffffff 50%, #e31e24 50%);
  background-size: 100% 200%;
  background-position: 0 2.5%;
  border-radius: 5px;
  box-shadow: 0 0 35px rgba(0, 0, 0, 0.12);
  cursor: pointer;
  transition: 0.5s;
  margin: auto;
}
h3 {
  font-size: 20px;
  font-weight: 600;
  color: #1f194c;
  margin: 1em 0;
}
p {
  color: #575a7b;
  font-size: 15px;
  line-height: 1.6;
  letter-spacing: 0.03em;
}
.icon-wrapper {
  /*background-color:#212529;*/
  position: relative;
  margin: auto;
  font-size: 30px;
  height: 2.5em;
  width: 1.5em;
  color: #000;
  border-radius: 50%;
  display: grid;
  place-items: center;
  transition: 0.5s;
}
.card:hover {
  background-position: 0 100%;
}
.card:hover .icon-wrapper {
  /*background-color: #ffffff;*/
  color: #fff;
}
.card:hover h3 {
  color: #ffffff;
}
.card:hover p {
  color: #f0f0f0;
}
@media screen and (min-width: 768px) {
  section {
    padding: 0 2em;
  }
  .column {
    flex: 0 50%;
    max-width: 50%;
  }
}
@media screen and (min-width: 992px) {
  section {
    padding: 1em 3em;
  }
  .column {
    flex: 0 0 33.33%;
    max-width: 33.33%;
  }
}
    .sidebar {
      width: 315px;
      background: #f5f5f5;
      padding: 20px;
      box-sizing: border-box;
      border-right: 1px solid #ddd;
       display:grid;
    }

    .sidebar h2 {
      margin-top: 0;
    }

    .tab {
      padding: 15px;
      margin-bottom: 10px;
      background: #fff;
      border: 1px solid #ddd;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .tab.active {
      background: #d62f2f;
      color: #fff;
    }

    .content {
      flex: 1;
      padding: 20px;
    }

    .content img {
      width: 100%;
      height: auto;
    }

    .download-btn {
      display: inline-block;
      background: #d62f2f;
      color: #fff;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 3px;
      margin: 15px 0;
    }

    .content h3 {
      margin: 15px 0 10px;
    }
    .new{
        display:flex!important;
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
@media (max-width: 768px) {
     .new {
    display: block!important;
}
.sidebar {
      width: 100%!important;
      background: #f5f5f5;
      padding: 20px;
      box-sizing: border-box;
      border-right: 1px solid #ddd;
       display:grid;
    }
}
  </style>
  <section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Hospitals</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>
 <div class="container mt-5 new">
 <div class="sidebar">
    <h2>Applications</h2><br>
    <a href="<?= base_url('home/industries'); ?>">    <div class="tab " data-tab="industries">Industries</div></a>
   <a href="<?= base_url('home/warehouses'); ?>"> <div class="tab" data-tab="warehouses">Warehouses</div></a>
   <a href="<?= base_url('home/offices'); ?>">  <div class="tab" data-tab="offices">Offices</div></a>
  <a href="<?= base_url('home/retail_show_room'); ?>">   <div class="tab" data-tab="retail">Retail Show Room</div></a>
   <a href="<?= base_url('home/hospitals'); ?>">  <div class="tab active" data-tab="hospitals">Hospitals</div></a>
  <a href="<?= base_url('home/schools'); ?>">   <div class="tab" data-tab="schools">Schools</div></a>
   <a href="<?= base_url('home/hotels'); ?>">  <div class="tab" data-tab="hotels">Hotels</div></a>
   <a href="<?= base_url('home/home_villa'); ?>">  <div class="tab" data-tab="home">Home - Villa</div></a>
  </div>

  <div class="content">
    <div class="tab-content" id="industries">
      <img src="<?= base_url('static/frontend/'); ?>images/hospital.webp" alt="Industries">
      <h3>Smart Hospitals</h3>
        <div class="feature-para">
  <div class="feature-para-icon">
    <i class="fas fa-lightbulb"></i>
  </div>
  <div class="feature-para-text">
      <p>Lighting automation offers several benefits for hospitals. Here are some key advantages:</p>
    </div>
</div>
</div>
    <div class="tab-content" id="warehouses" style="display:none;">
     
    </div>

    <div class="tab-content" id="offices" style="display:none;">
    
    </div>

   

    <div class="tab-content" id="retail" style="display:none;">
   
    </div>

    <div class="tab-content" id="hospitals" style="display:none;">
   
    </div>

    <div class="tab-content" id="schools" style="display:none;">
   
    </div>

    <div class="tab-content" id="hotels" style="display:none;">
     
    </div>

    <div class="tab-content" id="home" style="display:none;">
      
    </div>

  </div>
</div>
 <br><br>
    <section>
 
      <div class="row">
        <div class="column">
          <div class="card">
            <div class="icon-wrapper">
              <i class="fas fa-bolt"></i>
            </div>
            <h3>Patient comfort and well-being:</h3>
            <p>
  Lighting automation in hospitals adjusts brightness, color, and scenes to create a soothing, comfortable environment that supports patient recovery and well-being.          </div>
        </div>
        <div class="column">
          <div class="card">
            <div class="icon-wrapper">
              <i class="fas fa-coins"></i>
            </div>
            <h3>Energy efficiency: </h3>
            <p>
Lighting automation in hospitals uses sensors to control lighting based on need, reducing energy waste, lowering costs, and promoting sustainability. 
</p>      
</div>
        </div>
        <div class="column">
          <div class="card">
            <div class="icon-wrapper">
              <i class="fas fa-chart-line"></i>
            </div>
            <h3>Enhanced staff efficiency:</h3>
            <p>
Lighting automation provides customizable illumination for healthcare tasks like surgeries and examinations, enhancing staff productivity and reducing errors.          </div>
        </div>
        <!--<div class="column">-->
        <!--  <div class="card">-->
        <!--    <div class="icon-wrapper">-->
        <!--      <i class="fas fa-sliders-h"></i>-->
        <!--    </div>-->
        <!--    <h3>Circadian rhythm regulation:</h3>-->
        <!--    <p>-->
        <!--   Hospitals typically operate around the clock, disrupting natural light patterns. Lighting automation can simulate natural lighting conditions and adjust color temperatures throughout the day, supporting the regulation of patients' circadian rhythms and promoting better sleep patterns and overall recovery.       </p>-->
        <!--  </div>-->
        <!--</div>-->
        <!--<div class="column">-->
        <!--  <div class="card">-->
        <!--    <div class="icon-wrapper">-->
        <!--      <i class="fas fa-hard-hat"></i>-->
        <!--    </div>-->
        <!--    <h3>Infection control: </h3>-->
        <!--    <p>-->
        <!--    Hospitals have strict protocols for infection control. Lighting automation systems can be integrated with cleaning and disinfection processes, allowing lights to be activated or deactivated automatically during cleaning routines to prevent cross-contamination</p>-->
        <!--  </div>-->
        <!--</div>-->
        <!--<div class="column">-->
        <!--  <div class="card">-->
        <!--    <div class="icon-wrapper">-->
        <!--      <i class="fas fa-tools"></i>-->
        <!--    </div>-->
        <!--    <h3>Maintenance efficiency: </h3>-->
        <!--    <p>-->
        <!--    Automated monitoring and controls in lighting automation systems simplify maintenance by identifying faulty lights or equipment and providing real-time alerts, facilitating timely repairs and reducing downtime.</p>-->
        <!--  </div>-->
        <!--</div><br><br>-->
                <div class="sentences">
        <p>By creating a healing and efficient environment, lighting automation contributes to better patient outcomes, reduces operational costs, and promotes a safer and more sustainable healthcare facility</p>
      </div>
      
<?php
$page_name = 'hospitals'; // unique identifier for the page
$pdf = $this->db->get_where('page_pdfs', ['page_name' => $page_name])->row_array();
$pdf_url = isset($pdf['pdf_file']) ? base_url('uploads/pdf/' . $pdf['pdf_file']) : '#';
?>
<div class="more-info" style="font-weight:700; font-size:20px;">
    <center>
        For more info : 
        <a href="<?= $pdf_url; ?>" class="download-btn" target="_blank">Download Catalogue</a>
    </center>
</div>
      
      </div>
    </section>
   
    

<script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
 <script>
    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.tab-content');

    tabs.forEach(tab => {
      tab.addEventListener('click', () => {
        // Remove active class from all tabs
        tabs.forEach(t => t.classList.remove('active'));
        // Hide all content
        contents.forEach(c => c.style.display = 'none');

        // Add active class to clicked tab
        tab.classList.add('active');
        // Show matching content
        document.getElementById(tab.dataset.tab).style.display = 'block';
      });
    });
  </script>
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

