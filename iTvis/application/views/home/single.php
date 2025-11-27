 <style>
     .row.d-flex {
    display: flex;
    flex-wrap: nowrap; /* Prevent wrapping if space allows */
    gap: 20px; /* Space between columns */
}

.col-sm-2, .col-md-8 {
    flex: 1; /* Allow columns to grow/shrink as needed */
}

.product-flex-gallery {
    display: flex;
    justify-content: center; /* Center the product image */
}

.info-box {
    margin-bottom: 15px;
}

.popup-table {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}
.owl-carousel .owl-wrapper, .owl-carousel .owl-item img {
    width: 76%;
    height: auto;
}

 </style>
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

 
 <!--<section class="main-header" style="background-image:url(<?//= base_url('static/frontend/'); ?>assets/images/gallery-2.jpg)">-->
 <!--           <header>-->
 <!--               <div class="container text-center">-->
 <!--                   <h2 class="h2 title">Contact</h2>-->
 <!--                   <ol class="breadcrumb breadcrumb-inverted">-->
 <!--                       <li><a href="index-2.html"><span class="icon icon-home"></span></a></li>-->
 <!--                       <li><a class="active" href="contact.html">Contact</a></li>-->
 <!--                   </ol>-->
 <!--               </div>-->
 <!--           </header>-->
 <!--       </section>-->
        
        
 <section class="tf-page-title" style="background-image:url(<?= base_url('static/frontend/'); ?>images/slider/electronic/slider-electronic-1.png)">
            <div class="container">
                <div class="box-title text-center">
                   <?php if (!empty($product)): ?>
    <h4 class="title"><?= $product->product_name; ?></h4>
<?php else: ?>
    <h4 class="title">Product not found</h4>
<?php endif; ?>
                    <div class="breadcrumb-list">
                        <a class="breadcrumb-item" href="<?= base_url('home'); ?>">Home</a>
                        <div class="breadcrumb-item dot"><span></span></div>
                        <div class="breadcrumb-item current">Details</div>
                    </div>
                </div>
            </div>
        </section>
<!-- subheader close -->




  <!-- Product Main -->
        <section class="flat-single-product">
            <div class="tf-main-product section-image-zoom">
                <div class="container">
                    <div class="row">
                        <!-- Product Images -->
                        <div class="col-md-6">
                            <div class="tf-product-media-wrap sticky-top">
                                <div class="product-thumbs-slider">
                                    <div dir="ltr" class="swiper tf-product-media-thumbs other-image-zoom"
                                        data-preview="4" data-direction="vertical">
                                        <div class="swiper-wrapper stagger-wrap">
                                            <!-- black -->
                                            <div class="swiper-slide">
   <?php if (!empty($productdata) && is_array($productdata)): ?>
    <?php foreach ($productdata as $pd): ?>
        <div class="swiper-slide">
            <img src="<?= base_url('uploads/' . $pd->product_img); ?>" 
                 alt="<?= $pd->product_name ?>">
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Products not found.</p>
<?php endif; ?>




                                    </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /Product Images -->
                        <!-- Product Info -->
                        <div class="col-md-6">
                            <div class="tf-zoom-main"></div>
                            <div class="tf-product-info-wrap other-image-zoom">
                                <div class="tf-product-info-list">
                                    <div class="tf-product-heading">
                                        <?php if (!empty($product)): ?>
  <h5 class="product-name fw-medium"><?= $product->product_name; ?></h5>
<?php else: ?>
    <h5 class="title">Product not found</h5>
<?php endif; ?>

                                        
                                        <div class="product-rate">
                                            <div class="list-star">
                                                <i class="icon icon-star"></i>
                                                <i class="icon icon-star"></i>
                                                <i class="icon icon-star"></i>
                                                <i class="icon icon-star"></i>
                                                <i class="icon icon-star"></i>
                                            </div>
                                            <span class="count-review">(5 reviews)</span>
                                        </div>
                                        
                                        <!--<div class="product-stock">-->
                                        <!--    <span class="stock in-stock">In Stock</span>-->
                                        <!--    <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none"-->
                                        <!--        xmlns="http://www.w3.org/2000/svg">-->
                                        <!--        <path-->
                                        <!--            d="M15.2759 10.9242C15.2556 10.6149 14.9236 10.4281 14.6488 10.5714C14.4098 10.6961 13.6603 11.0196 13.0698 11.0196C12.6156 11.0196 12.3132 10.8694 12.3132 10.1362C12.3132 8.12636 15.0124 6.52078 12.6056 3.51218C12.3295 3.16719 11.773 3.41746 11.8469 3.85238C11.8484 3.86145 11.9887 4.77182 11.5632 5.27582C11.3635 5.51218 11.061 5.62711 10.6384 5.62711C9.17454 5.62711 9.27646 1.94027 11.1223 0.795793C11.5328 0.541367 11.2702 -0.0948905 10.8012 0.0119845C10.683 0.0387033 7.88684 0.701328 6.39105 3.62798C5.28035 5.80099 5.88191 7.29977 6.32116 8.39418C6.71371 9.3722 6.89283 9.81857 6.01364 10.4273C5.68251 10.6566 5.42618 10.6328 5.42618 10.6328C4.60384 10.6328 3.82489 9.42402 3.59437 8.95879C3.40712 8.57837 2.83721 8.67311 2.78314 9.09372C2.75993 9.27457 2.24057 13.5513 4.51026 16.1312C5.76076 17.5525 7.50054 18.0581 9.40742 17.9948C11.1702 17.9357 12.5768 17.3395 13.5883 16.2228C15.4639 14.152 15.2844 11.0549 15.2759 10.9242Z"-->
                                        <!--            fill="#F2721C" />-->
                                        <!--        <path-->
                                        <!--            d="M4.44845 10.1357C4.04521 9.74669 3.72761 9.22817 3.59412 8.95877C3.40688 8.57834 2.83696 8.67309 2.78289 9.0937C2.75969 9.27454 2.24032 13.5513 4.51001 16.1312C5.2812 17.0077 6.27795 17.5784 7.48458 17.8379C4.95987 16.3506 4.24181 13.0162 4.44845 10.1357Z"-->
                                        <!--            fill="#EA5513" />-->
                                        <!--        <path-->
                                        <!--            d="M3.73448 4.51577C3.70506 4.49735 3.66772 4.49735 3.6383 4.51577C2.64745 5.13712 2.64446 6.58633 3.6383 7.20955C3.66723 7.22769 3.70471 7.22825 3.73448 7.20955C4.72533 6.58816 4.72821 5.13898 3.73448 4.51577Z"-->
                                        <!--            fill="#F2721C" />-->
                                        <!--        <path-->
                                        <!--            d="M4.12025 4.85809C4.01204 4.72502 3.88239 4.60855 3.73448 4.51577C3.70506 4.49735 3.66772 4.49735 3.6383 4.51577C2.64745 5.13712 2.64446 6.58633 3.6383 7.20955C3.66723 7.22769 3.70471 7.22825 3.73448 7.20955C3.88242 7.11677 4.01208 7.00026 4.12029 6.8672C3.64157 6.28237 3.64072 5.44386 4.12025 4.85809Z"-->
                                        <!--            fill="#EA5513" />-->
                                        <!--        <path-->
                                        <!--            d="M10.8011 0.0119845C10.6829 0.0387033 7.88676 0.701328 6.39096 3.62798C4.90723 6.53083 6.48163 8.24741 6.63386 9.34639L6.63403 9.34629C6.69 9.74974 6.54569 10.0588 6.01356 10.4272C5.69392 10.6486 5.40494 10.6816 5.10034 10.5723V10.5727C5.10034 10.5727 6.17507 11.6058 7.26087 10.8972C8.33686 10.1951 8.02601 9.11809 7.85986 8.63131L7.86025 8.63103C7.46365 7.57951 7.11673 6.19027 8.09319 4.27988C8.67292 3.14557 9.44797 2.35153 10.1868 1.80263C10.426 1.38835 10.7395 1.0331 11.1223 0.795758C11.5326 0.541367 11.2701 -0.0948905 10.8011 0.0119845Z"-->
                                        <!--            fill="#EA5513" />-->
                                        <!--    </svg>-->
                                        <!--    <span class="text-dark">30 sold in last 24 hours</span>-->
                                        <!--</div>-->
                                        
                                        
                                        <!--<div class="product-progress-sale">-->
                                        <!--    <div class="title-hurry-up"><span class="text-primary fw-medium">HURRY-->
                                        <!--            UP!</span> Only <span class="count">4</span> items left!</div>-->
                                        <!--    <div class="progress-sold">-->
                                        <!--        <div class="value" style="width: 0%;" data-progress="70"></div>-->
                                        <!--    </div>-->
                                        <!--</div>-->
                                    </div>
                                    <!--<div class="tf-product-delivery-return">-->
                                    <!--    <div class="product-delivery">-->
                                    <!--        <div class="icon icon-car2"></div>-->
                                    <!--        <p class="text-md">Estimated delivery time: <span class="fw-medium">3-5 days-->
                                    <!--                international</span></p>-->
                                    <!--    </div>-->
                                    <!--    <div class="product-delivery">-->
                                    <!--        <div class="icon icon-shipping3"></div>-->
                                    <!--        <p class="text-md">Free shipping on <span class="fw-medium">all orders over-->
                                    <!--                $150</span></p>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                </div>
                            </div>
                        </div>
                        <!-- /Product Info -->

                    </div>
                </div>
            </div>
        </section>
        <!-- /Product Main -->
        <!-- Product Description -->
        <section class="flat-spacing pt-0">
            <div class="container">
            <div class="widget-accordion wd-product-descriptions">
                <div class="accordion-title collapsed" data-bs-target="#description" data-bs-toggle="collapse"
                    aria-expanded="true" aria-controls="description" role="button">
                    <span>Descriptions</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="description" class="collapse">
                    <div class="accordion-body widget-desc">
                        <?=$productdata->productdata_description ,'<p>No description available.</p>'; ?>
                    </div>
                </div>
            </div>
                
            <div class="widget-accordion wd-product-descriptions">
                <div class="accordion-title collapsed" data-bs-target="#addInformation" data-bs-toggle="collapse"
                    aria-expanded="true" aria-controls="addInformation" role="button">
                    <span>Specification</span>
                    <span class="icon icon-arrow-down"></span>
                </div>
                <div id="addInformation" class="collapse">
                    <div class="accordion-body">
                        <?= !empty($product->product_specification) ? $product->product_specification : '<p>No specification available.</p>'; ?>
                    </div>
                </div>
            </div>

                
                
                <div class="widget-accordion wd-product-descriptions">
                    <div class="accordion-title collapsed" data-bs-target="#reviews" data-bs-toggle="collapse"
                        aria-expanded="true" aria-controls="reviews" role="button">
                        <span>Reviews</span>
                        <span class="icon icon-arrow-down"></span>
                    </div>
                    <div id="reviews" class="collapse">
                        <div class="accordion-body wd-customer-review">
                            <div class="review-heading">
                                <h6 class="title">Customer review</h6>
                                <div class="box-rate-review">
                                    <div class="rating-summary">
                                        <ul class="list-star">
                                            <li><i class="icon icon-star"></i></li>
                                            <li><i class="icon icon-star"></i></li>
                                            <li><i class="icon icon-star"></i></li>
                                            <li><i class="icon icon-star"></i></li>
                                            <li><i class="icon icon-star"></i></li>
                                            <li><span class="count-star text-md">(3)</span></li>
                                        </ul>
                                        <span class="text-md rating-average">4.5/5.0</span>
                                    </div>
                                    <div class="rating-breakdown">
                                        <div class="rating-breakdown-item">
                                            <div class="rating-score">
                                                5 <i class="icon icon-star"></i>
                                            </div>
                                            <div class="rating-bar">
                                                <div class="value" style="width: 100%;"></div>
                                            </div>
                                            <span class="rating-count">10</span>
                                        </div>
                                        <div class="rating-breakdown-item">
                                            <div class="rating-score">
                                                4 <i class="icon icon-star"></i>
                                            </div>
                                            <div class="rating-bar">
                                                <div class="value" style="width: 50%;"></div>
                                            </div>
                                            <span class="rating-count">5</span>
                                        </div>
                                        <div class="rating-breakdown-item">
                                            <div class="rating-score">
                                                3 <i class="icon icon-star"></i>
                                            </div>
                                            <div class="rating-bar">
                                                <div class="value" style="width: 0%;"></div>
                                            </div>
                                            <span class="rating-count">3</span>
                                        </div>
                                        <div class="rating-breakdown-item">
                                            <div class="rating-score">
                                                2 <i class="icon icon-star"></i>
                                            </div>
                                            <div class="rating-bar">
                                                <div class="value" style="width: 0%;"></div>
                                            </div>
                                            <span class="rating-count">3</span>
                                        </div>
                                        <div class="rating-breakdown-item">
                                            <div class="rating-score">
                                                1 <i class="icon icon-star"></i>
                                            </div>
                                            <div class="rating-bar">
                                                <div class="value" style="width: 0%;"></div>
                                            </div>
                                            <span class="rating-count">3</span>
                                        </div>
                                    </div>
                                </div>
                                <!--<a href="#form-review" class="tf-btn btn-dark2 animate-btn">Write a review</a>-->
                            </div>
                            <div class="review-section">
                                <ul class="review-list">
                                    <li class="review-item">
                                        <div class="review-avt"><img src="images/avatar/blog-author-1.jpg" alt="avt">
                                        </div>
                                        <div class="review-content">
                                            <div class="review-info">
                                                <div class="review-meta">
                                                    <span class="review-author fw-medium text-md">Emily R.</span>
                                                    <span class="review-date text-sm">Mar 3rd, 2025</span>
                                                </div>
                                                <div class="list-star star-4">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div>
                                            </div>
                                            <p class="text text-sm text-main-4">Absolutely stunning! I bought a gold
                                                necklace from here, and the quality exceeded my expectations. The
                                                craftsmanship is top-notch, and the packaging was beautiful. Will
                                                definitely return for more!</p>
                                        </div>
                                    </li>
                                    <li class="review-item">
                                        <div class="review-avt"><img src="images/avatar/blog-author-2.jpg" alt="avt">
                                        </div>
                                        <div class="review-content">
                                            <div class="review-info">
                                                <div class="review-meta">
                                                    <span class="review-author fw-medium text-md">James L.</span>
                                                    <span class="review-date text-sm">Mar 3rd, 2025</span>
                                                </div>
                                                <div class="list-star">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div>
                                            </div>
                                            <p class="text text-sm text-main-4">I purchased an engagement ring, and my
                                                fiancée loves it! The diamonds sparkle beautifully, and the staff was
                                                incredibly helpful in guiding me through the selection process. Highly
                                                recommend!</p>
                                        </div>
                                    </li>
                                    <li class="review-item">
                                        <div class="review-avt"><img src="images/avatar/blog-author-3.jpg" alt="avt">
                                        </div>
                                        <div class="review-content">
                                            <div class="review-info">
                                                <div class="review-meta">
                                                    <span class="review-author fw-medium text-md">Sophia M.</span>
                                                    <span class="review-date text-sm">Mar 3rd, 2025</span>
                                                </div>
                                                <div class="list-star">
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                    <i class="icon icon-star"></i>
                                                </div>
                                            </div>
                                            <p class="text text-sm text-main-4">This jewelry shop is my go-to! The
                                                designs are elegant, and the prices are reasonable for the quality you
                                                get. I recently got a pair of silver earrings, and they are just
                                                perfect. Amazing service too!</p>
                                        </div>
                                    </li>
                                </ul>
                                <form id="form-review" action="#" class="form-review">
                                    <h6 class="title">Write a review</h6>
                                    <p class="note text-md text-main-4">Your email address will not be
                                        published. Required fields are marked *</p>
                                    <div class="box-rating">
                                        <span class="text-md">Your rating *</span>
                                        <div class="list-rating-check">
                                            <input type="radio" id="star5" name="rate" value="5" />
                                            <label for="star5" title="text"></label>
                                            <input type="radio" id="star4" name="rate" value="4" />
                                            <label for="star4" title="text"></label>
                                            <input type="radio" id="star3" name="rate" value="3" />
                                            <label for="star3" title="text"></label>
                                            <input type="radio" id="star2" name="rate" value="2" />
                                            <label for="star2" title="text"></label>
                                            <input type="radio" id="star1" name="rate" value="1" />
                                            <label for="star1" title="text"></label>
                                        </div>
                                    </div>
                                    <div class="group-2-ip">
                                        <input type="text" class="" placeholder="Name *">
                                        <input type="email" class="" placeholder="Email *">
                                    </div>
                                    <textarea name="note" id="note" placeholder="Your review *"></textarea>
                                    <div class="check-save">
                                        <input type="checkbox" class="tf-check" id="checksave">
                                        <label for="checksave" class="label text-md">Save my name, email, and website in
                                            this browser for the next time I comment.</label>
                                    </div>
                                    <button type="submit" class="tf-btn animate-btn">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Product Description -->








<div id="content" class="no-top no-bottom">
            <section >
                <div class="container">
                     
                    <div class="row">
                        <div class="col-md-6">
                            <h3>Get In Touch</h3>
                              <form name="contactForm" id="contact_form" method="post" action="<?php echo base_url('home/contact'); ?>">
        <div class="row">
            <div class="col-md-6">
                <div id="name_error" class="error">Please enter your name.</div>
                <div>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" required>
                </div>

                <div id="email_error" class="error">Please enter a valid email address.</div>
                <div>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Your Email" required>
                </div>

                <div id="phone_error" class="error">Please enter a valid phone number.</div>
                <div>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="Your Phone" required>
                </div>
            </div>
            <div class="col-md-6">
                <div id="message_error" class="error">Please enter your message.</div>
                <div>
                    <textarea name="message" id="message" class="form-control" placeholder="Your Message" required></textarea>
                </div>
                <p id="submit">
                    <input type="submit" id="send_message" value="Submit Form" class="btn btn-line">
                </p>
                <!--<div id='mail_success' class='success'>Your message has been sent successfully.</div>-->
                <!--<div id='mail_fail' class='error'>Sorry, error occurred this time sending your message.</div>-->
            </div>
        </div>
    </form>
    
    
    
       <style>
        .error {
            display: none;
            color: red;
        }
        .visible {
            display: block;
        }
    </style>
    

                        </div>

                        <div class="col-md-6">

                             <section style="height: 44vh;" id="de-map" class="no-top" aria-label="map-container">
                <div class="map-container map-fullwidth">
					<!--<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3787.062133430126!2d73.76588871442717!3d19.988672986565456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bdd5cb34f93427b%3A0x6b7f5d631d72e011!2sSatpur%2C%20Nashik%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sid!4v1643546740295!5m2!1sen!2sid" width="600" height="150" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>-->
<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d46972.76873257187!2d-71.27264615006128!3d42.06012250249336!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89e373d2e34d75cd%3A0x9b53923d8f78dd3b!2s56%20Leonard%20St%20%235%2C%20Foxborough%2C%20MA%2002035%2C%20USA!5e0!3m2!1sen!2suk!4v1645901501836!5m2!1sen!2suk" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

				</div>
            </section>
                        </div>

                    </div>
                </div>
            </section>

        </div>
<script>
$(document).ready(function () {
    $(".owl-product-gallery").owlCarousel({
        loop: true, // Enables infinite looping
        margin: 10, // Margin between items
        nav: true, // Show next/prev buttons
        dots: true, // Show pagination dots
        autoplay: true, // Auto slides
        autoplayTimeout: 3000, // 3-second autoplay interval
        responsive: {
            0: { items: 1 }, // Show 1 item for small screens
            600: { items: 2 }, // Show 2 items for medium screens
            1000: { items: 3 } // Show 3 items for large screens
        }
    });
});
</script>

              <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
   