<style>
    .contact .contact-block .contact-info figure figcaption>span {
    font-size: 90%;
    color: #000;
}
.contact .contact-block .contact-info figure figcaption>strong {
    display: block;
    padding: 7.5px 0;
    color: #000;
}
.contain {
  background-color: #eee;
  max-width: 1170px;
  margin-left: auto;
  margin-right: auto;
  padding: 1em;
}

div.form {
  background-color: #eee;
}
.contact-wrapper {
  margin: auto 0;
}

.submit-btn {
  float: left;
}
.reset-btn {
  float: right;
}

.form-headline:after {
  content: "";
  display: block;
  width: 10%;
  padding-top: 10px;
  border-bottom: 3px solid #ec1c24;
}

.highlight-text {
  color: #ec1c24;
}

.hightlight-contact-info {
  font-weight: 700;
  font-size: 22px;
  line-height: 1.5;
}

.highlight-text-grey {
  font-weight: 500;
}

.email-info {
    margin-top: 20px;
}

::-webkit-input-placeholder { /* Chrome */
  font-family: 'Roboto', sans-serif;
}

.required-input {
  color: black;
}
@media (min-width: 600px) {
  .contain {
    padding: 0;
  }
}

h3,
ul {
  margin: 0;
}

h3 {
  margin-bottom: 1rem;
}

.form-input:focus,
textarea:focus{
  outline: 1.5px solid #ec1c24;
}

.form-input,
textarea {
  width: 100%;
  border: 1px solid #bdbdbd;
  border-radius: 5px;
}

.wrapper > * {
  padding: 1em;
}
@media (min-width: 700px) {
  .wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
  }
  .wrapper > * {
    padding: 2em 2em;
  }
}

ul {
  list-style: none;
  padding: 0;
}

.contacts {
  color: #212d31;
}

.form {
  background: #fff;
}

form {
  /*display: grid;*/
  grid-template-columns: 1fr 1fr;
  grid-gap: 20px;
}
form label {
  display: block;
}
form p {
  margin: 0;
}

.full-width {
  grid-column: 1 / 3;
}

button,
.submit-btn,
.form-input,
textarea {
  padding: 1em;
  margin:10px;
}

button, .submit-btn {
  background: transparent;
  border: 1px solid #ec1c24;
  color: #ec1c24;
  border-radius: 15px;
  padding: 5px 20px;
  text-transform: uppercase;
}
button:hover, .submit-btn:hover,
button:focus , .submit-btn:focus{
  background: #ec1c24;
  outline: 0;
  color: #eee;
}
.error {
  color: #ec1c24;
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

</style>


<section class="features-section" id="particles-bg">
    <div id="particles-js"></div>
            <div class="container">
                <div class="box-title text-center">
                    <h4 class="title" style="color:#ffffff;font-size: 30px;">Contact</h4>
                    <!--<div class="breadcrumb-list">-->
                    <!--    <a class="breadcrumb-item" href="<?= base_url('home/'); ?>"  style="color:#ffffff;">Home</a>-->
                    <!--    <div class="breadcrumb-item dot"><span></span></div>-->
                    <!--    <div class="breadcrumb-item current"  style="color:#ffffff;">Switching Automation</div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>






        <!-- ========================  Contact ======================== -->
<div class="container mt-5">
<section class="contact-section-alt">
  <div class="container">
    <div class="row no-gutters">

      <!-- Contact Info Left -->
      <div class="col-md-5 contact-info-panel">
        <div class="contact-info-content">
          <h3>Let’s Talk</h3>
          <p>Let’s chat with our live experts to get answer your questions.</p>

          <ul class="contact-list">
            <li><i class="fa fa-envelope"></i>info@itvisinnovations.com</li>
            <li><i class="fa fa-phone"></i> +91 94224 98376</li>
          </ul>
        </div>
      </div>

      <!-- Form Right -->
      <div class="col-md-7 form-panel">
        <div class="form-box-alt">
          <h4 class="sub-heading">Get In Touch</h4>
          <h2 class="form-headline">Send us a message</h2>

          <form id="submit-form" action="/contact_mail.php" method="POST">
            <div class="row">
              <div class="col-md-6">
                <input id="name" name="name" class="form-input" type="text" placeholder="Your Name*" required>
              </div>
              <div class="col-md-6">
                <input id="email" name="email" class="form-input" type="email" placeholder="Your Email*" required>
              </div>
              <div class="col-12">
                <input id="company-name" name="company" class="form-input" type="text" placeholder="Company Name*" required>
              </div>
              <div class="col-12">
                <textarea minlength="20" id="message" name="message" rows="6" placeholder="Your Message*" required></textarea>
              </div>
              <div class="col-12">
                <label class="form-check">
                  <input type="checkbox" id="checkbox" name="agree" checked>
                  <span>Yes, I would like to receive communications by call / email about Company's services.</span>
                </label>
              </div>
              <div class="col-12">
                <button type="submit" class="submit-btn">Submit</button>
                <!--<button type="reset" class="reset-btn">Reset</button>-->
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>
<section class="branch-section py-5">
  <div class="container">
    <div class="row justify-content-center g-4">

      <!-- Mumbai -->
      <div class="col-md-6 col-lg-5">
        <div class="branch-modern">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3772.454111389463!2d72.82532862373425!3d18.99970110436627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7cef2938c06e5%3A0x8e1319d753a20960!2sGreatWhite%20Global%20Pvt.%20Ltd.!5e0!3m2!1sen!2sin!4v1759052844041!5m2!1sen!2sin" width="500" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe><div class="branch-modern-info">
            <h5>Mumbai</h5>
            <!--<p>-->
            <!--  13th Floor, B-Wing, Peninsula Business Park,<br>-->
            <!--  Senapati Bapat Marg,<br>-->
            <!--  Lower Parel (W), Mumbai – 400013-->
            <!--</p>-->
            <a href="https://maps.app.goo.gl/9dJjNc2asujFa8NG7" class="branch-modern-btn" target="_blank">📍 View on Map</a>
          </div>
        </div>
      </div>

      <!-- Nashik -->
      <div class="col-md-6 col-lg-5">
        <div class="branch-modern">
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14997.983153043007!2d73.76747439338278!3d19.98769601108841!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7cf6d331eeec3%3A0x51a08003e75d1b40!2siTvis%20Innovations%20Pvt.Ltd.!5e0!3m2!1sen!2sin!4v1755672647411!5m2!1sen!2sin" width="500" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>          <div class="branch-modern-info">
            <h5>Nashik</h5>
            <!--<p>-->
            <!--  3, Kalika Plaza, Bhabha Nagar,<br>-->
            <!--  Mumbai Naka, Nashik – 422011-->
            <!--</p>-->
            <a href="https://maps.app.goo.gl/aK7eY6FFoaYpv5W37" class="branch-modern-btn" target="_blank">📍 View on Map</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

</div>

<script>
        const nameEl = document.querySelector("#name");
const emailEl = document.querySelector("#email");
const companyNameEl = document.querySelector("#company-name");
const messageEl = document.querySelector("#message");

const form = document.querySelector("#submit-form");

function checkValidations() {
  let letters = /^[a-zA-Z\s]*$/;
  const name = nameEl.value.trim();
  const email = emailEl.value.trim();
  const companyName = companyNameEl.value.trim();
  const message = messageEl.value.trim();
  if (name === "") {
     document.querySelector(".name-error").classList.add("error");
      document.querySelector(".name-error").innerText =
        "Please fill out this field!";
  } else {
    if (!letters.test(name)) {
      document.querySelector(".name-error").classList.add("error");
      document.querySelector(".name-error").innerText =
        "Please enter only characters!";
    } else {
      
    }
  }
  if (email === "") {
     document.querySelector(".name-error").classList.add("error");
      document.querySelector(".name-error").innerText =
        "Please fill out this field!";
  } else {
    if (!letters.test(name)) {
      document.querySelector(".name-error").classList.add("error");
      document.querySelector(".name-error").innerText =
        "Please enter only characters!";
    } else {
      
    }
  }
}

function reset() {
  nameEl = "";
  emailEl = "";
  companyNameEl = "";
  messageEl = "";
  document.querySelector(".name-error").innerText = "";
}
</script>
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