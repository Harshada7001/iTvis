<style>
    .footer {
  background-color: #2d2d2d;
  color: #ccc;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 40px 20px 10px;
  position: relative;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  max-width: 1200px;
  margin: auto;
  border-bottom: 1px solid #444;
  padding-bottom: 20px;
}

.footer-column {
  flex: 1 1 250px;
  margin: 10px;
}

.footer-logo {
  max-width: 150px;
  margin-bottom: 10px;
}

.tagline {
  font-size: 0.95em;
  line-height: 1.4;
  color:#f0f8ff!important;
}

.footer-column h4 {
  color: #fff;
  margin-bottom: 10px;
}

.footer-column ul {
  list-style: none;
  padding: 0;
}

.footer-column ul li a {
  margin: 5px 0;
  cursor: pointer;
  color: #f0f8ff!important
}

.contact-item {
  display: flex;
  align-items: flex-start;
  margin-bottom: 10px;
  gap:4px;
}

.icon {
  color: #d33;
  font-size: 1.4em;
  margin-right: 10px;
}

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: auto;
  padding-top: 10px;
  font-size: 0.9em;
  color:#f0f8ff!important;
}

.social-icons img {
  width: 24px;
  margin-left: 10px;
}

.floating-button {
  position: fixed;
  bottom: 80px;
  left: 20px;
  width: 48px;
  height: 48px;
  background-color: orange;
  color: white;
  border-radius: 50%;
  text-align: center;
  line-height: 48px;
  font-size: 24px;
  text-decoration: none;
  z-index: 1000;
}

.whatsapp-button {
  bottom: 20px;
  background-color: green;
}

.back-to-top {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 48px;
  height: 48px;
  background-color: #d33;
  color: white;
  border-radius: 4px;
  text-align: center;
  line-height: 48px;
  font-size: 24px;
  text-decoration: none;
  z-index: 1000;
}
.whatsapp-float {
    position: fixed;
    width: 60px;
    height: 60px;
    bottom: 6rem;
    right: 20px;
    background-color: #25d366;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    z-index: 999;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    float:left!important;
}

.whatsapp-float img {
    width: 35px;
    height: 35px;
}

.whatsapp-float:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

@media (min-width: 1440px) {
    .category-link::before {
        content: '';
        position: absolute;
        width: 0;
        height: 100%;
        top: 0;
        left: 0;
        background: transparent!important;
        transition: width 0.4s ease;
        z-index: 0;
        color:#000!important;
    }
}
@media (min-width: 1440px) {
    .category-link:hover {
        color: #000!important;
    }
}
@media (max-width:768px){
.footer-bottom {
  display: block!important;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: auto;
  padding-top: 10px;
  font-size: 0.9em;
  color:#f0f8ff!important;
}
}
</style>


<footer class="footer">
  <div class="footer-container">
    <div class="footer-column footer-logo-column">
      <img src="<?= base_url('static/frontend/images/'); ?>iTvis_logo.png" alt="Logo" class="footer-logo">
      <p class="tagline">One Stop Source for Intelligent Lighting &amp; Automation. Emerging Technologies under One roof.</p>
    </div>
    <div class="footer-column">
      <h4>Quick</h4>
      <ul>
      <li><a href="<?= base_url('home'); ?>">Home</a></li>
      <li><a href="<?= base_url('home/about'); ?>">About Us</a></li>
      <li><a href="<?= base_url('home/subcategory/2'); ?>">Products</a></li>
      <li><a href="<?= base_url('home/switching_automation'); ?>">Solutions</a></li>
      <li><a href="<?= base_url('home/gallery'); ?>">Gallery</a></li>
      <li><a href="<?= base_url('home/industries'); ?>">Applications</a></li>
      <li><a href="<?= base_url('home/download'); ?>">Downloads</a></li>
      <li><a href="<?= base_url('home/contact'); ?>">Contact Us</a></li>
    </ul>

    </div>
    <div class="footer-column">
      <h4>Contact</h4>
      <div class="contact-item">
       <div>
          <strong> <i class="fa fa-phone"></i> Phone Number</strong><br>
         +91 94224 98376
         </div>
        
      </div>
      <div class="contact-item">
        <div>
          <strong><i class="fa-solid fa-envelope"></i> Email Address</strong><br>
          info@itvisinnovations.com
        </div>
      </div>
      <div class="contact-item">
      
        <div>
          <strong><i class="fa-solid fa-location-dot"></i> Location</strong><br>
          3, Kalika Plaza, Bhabha Nagar, Mumbai Naka, Nashik- 422011
        </div>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
<p style="color:#f0f8ff!important;">
    Copyright &copy; <span id="year"></span> <strong>iTvis Innovations</strong>. All rights reserved.
</p>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>
    
    <p style="color:#f0f8ff!important;">Designed & Developed by <span style="color:#fdd835;">SpanDigit Social</span> </p>
    <div class="social-icons">
      <a href="https://www.facebook.com/profile.php?id=100089595909347"><img src="<?= base_url('static/frontend/images/'); ?>facebook.png" alt="Facebook"></a>
      <a href="https://www.instagram.com/itvis_innovations_pvt_ltd/?hl=en"><img src="<?= base_url('static/frontend/images/'); ?>instagram.png" alt="Instagram"></a>
      <a href="https://www.linkedin.com/company/30259238/admin/dashboard/"><img src="<?= base_url('static/frontend/images/'); ?>linkedin.png" alt="LinkedIn"></a>
    </div>
  </div>

  <a href="tel:+919422498376" class="floating-button call-button">📞</a>
  
<a href="https://wa.me/919422498376" class="whatsapp-float" target="_blank" rel="noopener">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp" />
</a>

  <a href="#" class="back-to-top">⬆</a>
</footer>
       
         <!-- Javascript -->
    <script src="<?= base_url('static/frontend/'); ?>js/bootstrap.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/jquery.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/swiper-bundle.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/carousel.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/lazysize.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/count-down.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/wow.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/bootstrap-select.min.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/multiple-modal.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/infinityslide.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/main.js"></script>
    <script src="<?= base_url('static/frontend/'); ?>js/sibforms.js" defer></script>
    <script>
        window.REQUIRED_CODE_ERROR_MESSAGE = 'Please choose a country code';
        window.LOCALE = 'en';
        window.EMAIL_INVALID_MESSAGE = window.SMS_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.REQUIRED_ERROR_MESSAGE = "This field cannot be left blank. ";

        window.GENERIC_INVALID_MESSAGE = "The information provided is invalid. Please review the field format and try again.";

        window.translation = {
            common: {
                selectedList: '{quantity} list selected',
                selectedLists: '{quantity} lists selected'
            }
        };

        var AUTOHIDE = Boolean(0);
    </script>
    </body>


</html>