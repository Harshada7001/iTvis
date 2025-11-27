<style>
    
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

h3{
    line-height: 60px;
}

</style>


<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">About</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>




<section class="about-section">
    	<div class="container">
        	<div class="row clearfix">
            	
                <!--Content Column-->
                <div class="content-column col-md-6 col-sm-12 col-xs-12">
                	<div class="inner-column">
                    	<div class="sec-title">
                    		<div class="title">About Us</div>
                        	<h2>Welcome to iTvis</h2>
                        </div>
                        <h4>Derived from the Sanskrit word “tvisha” meaning light,</h4>
                       
                        <div class="text">iTvis Innovations Pvt. Ltd. represents our commitment to creating a brighter, more sustainable future through intelligent lighting. At iTvis, we believe that light is more than illumination — it’s a tool for efficiency, wellness, and environmental responsibility.</div>
                        <div class="text">Our focus lies in energy-efficient lighting and automation solutions that actively contribute to sustainability goals. By integrating smart sensors, DALI-2 drivers, lighting controllers, and intelligent luminaires, we enable spaces to respond dynamically to occupancy and daylight. This ensures that energy is used only when and where it’s needed — reducing wastage, optimizing comfort, and lowering carbon footprint.</div>
                        <div class="text">With the growing demand for sustainable infrastructure, our technology is leading a “Lighting First” movement — where intelligent lighting becomes the foundation of eco-conscious design in homes, offices, industries, healthcare, and retail environments.</div>
                        <div class="text">We take pride in having delivered pan-India projects across factories, warehouses, offices, hospitals, institutions, and premium residential spaces, partnering with reputed clients to drive large-scale energy savings and enhance operational efficiency.</div>
                        
                      <!--  <h3>OUR TECHNOLOGY PARTNER</h3>-->
                      <!--  <h4>ESYLUX – World's Leading Technology Solutions Provider.</h4>-->
                      <!--  <div class="text">Our hybrid partnership with European technology leaders help us design and deliver the most reliable and intelligent solutions for every projects. Solutions designed for cost saving, sustainability, reliability, wellness, safety & performance. All available under one roof!</div>-->
                      <!-- <div class="text">iTvis is leading the way in providing cutting edge Human Centric Lighting solutions & latest technologies to customers through its strategic solution partner Esylux, Germany.</div>-->
                      <!--<div class="email">Request Quote: <span class="theme_color">info@itvisinnovations.com</span></div>-->
                        <!--<a href="#" class="theme-btn btn-style-three">Read More</a>-->
                    </div>
                  
                  <!--<h3>iTvis - GreatWhite Association</h3>-->
               
                </div>
               
                <!--Image Column-->
                <div class="image-column col-md-6 col-sm-12 col-xs-12">
                	<div class="inner-column " data-wow-delay="0ms" data-wow-duration="1500ms">
                    	<div class="image">
                        	<img src="<?= base_url('static/frontend/images/about-us.webp'); ?>" alt="">

                        </div>
                    </div>
                </div>
                   <div class="content-column">
                 <div class="text">At iTvis, sustainability is not just a feature — it’s our foundation.
We are dedicated to building a greener tomorrow through smart, responsive, and energy-efficient lighting innovations that make every watt count.</div>
                    </div>
            </div>
            
            
        </div>
    </section>
    
    <section class="associate-section">
  <div class="container text-center">
    <h2 class="section-title">Associate Group</h2>
<br>
     <img src="<?= base_url('static/frontend/images/GreatWhite_Black Logo.png'); ?>" class="associate-logo" alt="Great White">
    <br>
    <a href="https://great-white.in/" target="_blank" class="associate-link">
      great-white.in
    </a>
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