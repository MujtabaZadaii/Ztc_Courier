<?php include_once 'header.php';?>

<div class="modern-slider">
    <div class="slider-container">
        <!-- Slide 1 -->
        <div class="slide active">
            <img src="imges/imgs2.png" alt="Logistics Services">
        </div>
        <!-- Slide 2 -->
        <div class="slide">
            <img src="imges/imgs3.png" alt="Express Delivery">
        </div>
        <!-- Slide 3 -->
        <div class="slide">
            <img src="imges/imgs1.png" alt="Courier Services">
        </div>
        <!-- Slide 4 -->
        <div class="slide">
            <img src="./imges/imgs.png" alt="Global Shipping">
        </div>
        <!-- New Slide 5 -->
        <div class="slide">
            <img src="imges/img5.png" alt="Slide 5">
        </div>
        <!-- New Slide 6 -->
        <div class="slide">
            <img src="imges/imgs6.png" alt="Slide 6">
        </div>
    </div>

    <!-- Tracking Box -->
    <div class="tracking-box">
        <h3>Track Your Shipment</h3>
        <form action="track.php" method="GET" class="tracking-form">
            <div class="input-group">
                <input type="text" name="tracking_id" class="form-control" placeholder="Enter your tracking number" required
                <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    onchange="this.form.submit()" 
                <?php endif; ?>>
                <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <button type="submit" class="nav-link btn btn-primary text-white ms-2 px-4">Track Now</button>
                <?php else: ?>
                    <a class="nav-link btn btn-primary text-white ms-2 px-4" href="login.php">Login first</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>



    
  
    
    <!-- Products & Services Section (keep the rest of your page as is) -->
    <section class="products-services">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Our Products & Services</h2>
                <p>We offer a wide range of courier and logistics solutions to meet your needs</p>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card card-3d">
                        <div class="card-inner">
                            <div class="service-img" style="height:300px">
                                <img src="./imges/were1.png" alt="Logistics Services">
                            </div>
                            <div class="service-content">
                                <h4>Logistics Services</h4>
                                <p>Comprehensive logistics solutions including warehousing, inventory management, and distribution services tailored to your business needs.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card card-3d">
                        <div class="card-inner">
                            <div class="service-img" style="height:300px">
                                <img src="./imges/were2.png" alt="Express Delivery">
                            </div>
                            <div class="service-content">
                                <h4>Express Delivery</h4>
                                <p>Fast and reliable delivery services for urgent packages, with options for same-day, next-day, and international express shipping.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

                    

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="about-img">
                        <img src="./imges/tea2.jpg" alt="About ZTC">
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="about-content">
                        <h2>About ZTC</h2>
                        <p>Zadaii Tracking Courier (ZTC) is a leading courier and logistics company dedicated to providing exceptional delivery services worldwide. With our state-of-the-art tracking technology and dedicated team, we ensure your packages reach their destination safely and on time.</p>
                        <p>Founded in 2010, we have grown to become one of the most trusted names in the courier industry, serving thousands of satisfied customers daily.</p>
                        <div class="about-features">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="feature-text">
                                    <h5>Reliable Service</h5>
                                    <p>We pride ourselves on our reliability and punctuality</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-globe"></i>
                                </div>
                                <div class="feature-text">
                                    <h5>Global Network</h5>
                                    <p>Our extensive network covers over 200 countries</p>
                                </div>
                            </div>
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="feature-text">
                                    <h5>Secure Handling</h5>
                                    <p>Your packages are handled with utmost care and security</p>
                                </div>
                            </div>
                        </div>
                        <a href="about.php" class="btn btn-primary mt-4">Read More About Us</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

      <!-- Services Highlight -->
      <section class="services-highlight">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Our Services</h2>
                <p>Explore our range of premium courier and logistics services</p>
            </div>
            
            <div class="service-slider-container">
                <div class="service-slider">
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser1.png" alt="Same Day Delivery">
                            <div class="service-slide-content">
                                <h4>Same Day Delivery</h4>
                                <p>Get your packages delivered on the same day within city limits</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser2.png" alt="Sunday Delivery">
                            <div class="service-slide-content">
                                <h4>Sunday Delivery</h4>
                                <p>We work 7 days a week to meet your urgent needs</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser3.png" alt="Time Choice">
                            <div class="service-slide-content">
                                <h4>Time Choice</h4>
                                <p>Select your preferred delivery time window</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser4.png" alt="Fee Payment">
                            <div class="service-slide-content">
                                <h4>Fee Payment</h4>
                                <p>Multiple payment options for your convenience</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser5.png" alt="International Shipping">
                            <div class="service-slide-content">
                                <h4>International Shipping</h4>
                                <p>Reliable delivery to over 200 countries worldwide</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser6.png" alt="Package Insurance">
                            <div class="service-slide-content">
                                <h4>Package Insurance</h4>
                                <p>Full coverage for your valuable shipments</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser7.png" alt="Warehousing">
                            <div class="service-slide-content">
                                <h4>Warehousing</h4>
                                <p>Secure storage solutions for your inventory</p>
                            </div>
                        </div>
                    </div>
                    <div class="service-slide">
                        <div class="service-slide-img">
                            <img src="./imges/ser8.png" alt="Specialized Handling">
                            <div class="service-slide-content">
                                <h4>Specialized Handling</h4>
                                <p>Custom solutions for fragile and sensitive items</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="service-slider-controls">
                    <button class="service-prev-btn"><i class="fas fa-chevron-left"></i></button>
                    <div class="service-slider-dots"></div>
                    <button class="service-next-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- At a Glance -->
    <section class="at-glance">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>ZTC at a Glance</h2>
                <p>Our achievements in numbers that speak for themselves</p>
            </div>
            <div class="row">
                <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="counter-box">
                        <i class="fas fa-box"></i>
                        <div class="counter-number" data-target="50000">0</div>
                        <div class="counter-text">Packages Delivered</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="counter-box">
                        <i class="fas fa-users"></i>
                        <div class="counter-number" data-target="10000">0</div>
                        <div class="counter-text">Happy Customers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="counter-box">
                        <i class="fas fa-globe-americas"></i>
                        <div class="counter-number" data-target="200">0</div>
                        <div class="counter-text">Countries Served</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="counter-box">
                        <i class="fas fa-building"></i>
                        <div class="counter-number" data-target="500">0</div>
                        <div class="counter-text">Branch Offices</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Customer Support -->
<section class="customer-support py-5">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2 class="display-4 mb-3">Customer Support</h2>
            <p class="lead">We're always here to help you with your shipping needs</p>
        </div>
        
        <div class="support-slider">
            <!-- Slide 1 (Image Left/Text Right) -->
            <div class="support-slide active">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-1 order-2">
                        <div class="support-content p-4 p-lg-5" data-aos="fade-left">
                            <h3 class="mb-4">24/7 Customer Service</h3>
                            <p class="mb-3">Our dedicated customer service team is available 24/7 to assist you with any queries or concerns. We believe in providing prompt and efficient support to ensure a seamless shipping experience.</p>
                            <p>Whether you need help tracking a package, scheduling a pickup, or have questions about our services, our friendly representatives are just a call or click away.</p>
                            <div class="d-flex mt-4">
                                <a href="tel:+1(309)-7093877" class="btn btn-primary me-3">
                                    <i class="fas fa-phone me-2"></i> Call Now
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                        <div class="support-img-container" data-aos="fade-right">
                            <img src="./imges/cus-24.png" alt="24/7 Customer Support" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2 (Image Right/Text Left) -->
            <div class="support-slide">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <div class="support-img-container" data-aos="fade-left">
                            <img src="./imges/cus-live.png" alt="Live Chat Support" class="img-fluid rounded shadow">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="support-content p-4 p-lg-5" data-aos="fade-right">
                            <h3 class="mb-4">Instant Live Chat</h3>
                            <p class="mb-3">Get immediate assistance through our live chat feature. Our average response time is under 2 minutes during business hours.</p>
                            <p>Chat with our knowledgeable support agents who can help with tracking, documentation, customs clearance, and any other shipping-related questions.</p>
                            <a href="https://mail.google.com" class="btn btn-primary mt-4">
                                 <i class="fas fa-envelope me-2"></i> Email Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3 (Image Left/Text Right) -->
            <div class="support-slide">
                <div class="row align-items-center">
                    <div class="col-lg-6 order-lg-1 order-2">
                        <div class="support-content p-4 p-lg-5" data-aos="fade-left">
                            <h3 class="mb-4">Help Center</h3>
                            <p class="mb-3">Access our comprehensive knowledge base with FAQs, how-to guides, and video tutorials available 24/7.</p>
                            <p>Find answers to common questions, learn about our services, and get tips for international shipping all in one place.</p>
                            <a href="contact.php" class="btn btn-primary mt-4">
                                <i class="fas fa-question-circle me-2"></i> Contact us
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-2 order-1 mb-4 mb-lg-0">
                        <div class="support-img-container" data-aos="fade-right">
                            <img src="./imges/cus-help.png" alt="Help Center" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 (Image Right/Text Left) -->
 <div class="support-slide">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="support-img-container" data-aos="fade-left">
                <img src="./imges/cus-soc.png" alt="Social Media Support" class="img-fluid rounded shadow">
            </div>
             </div>
                <div class="col-lg-6">
            <div class="support-content p-4 p-lg-5" data-aos="fade-right">
                <h3 class="mb-4">Social Media Support</h3>
                <p class="mb-3">Connect with us through your favorite social platforms. We monitor our social channels regularly and respond quickly.</p>
                <p>Message us on Facebook, Twitter, or Instagram for general inquiries or to share your shipping experience with us.</p>
                <div class="social-links mt-4">
                    <a href="https://web.facebook.com/ZTCtrackingcourier/" class="btn btn-primary me-2">
                        <i class="fab fa-facebook-f me-2"></i> Facebook
                    </a>
                    <a href="https://x.com/ZTCtrackingcourier" class="btn btn-primary me-2">
                        <i class="fab fa-twitter me-2"></i> Twitter
                    </a>
                </div>
            </div>
                    </div>
                 </div>
            </div>
        </div>
    </div>
</section>

<style>
    .customer-support {
        background-color: #fafafa;
        position: relative;
        overflow: hidden;
    }
    
    .support-slide {
        display: none;
        transition: all 0.5s ease;
    }
    
    .support-slide.active {
        display: block;
        animation: fadeIn 0.8s ease;
    }
    
    .support-img-container {
        height: 100%;
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .support-img-container img {
        max-height: 800px;
        max-width: 600px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .support-content {
            text-align: center;
        }
        
        .support-content .btn {
            display: block;
            width: 100%;
            margin-bottom: 10px;
        }
        
        .d-flex {
            flex-direction: column;
        }
        
        .me-3 {
            margin-right: 0 !important;
            margin-bottom: 10px;
        }
        
        .support-img-container {
            min-height: 300px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.support-slide');
        let currentSlide = 0;
        
        // Function to show current slide
        function showSlide(n) {
            slides.forEach(slide => slide.classList.remove('active'));
            
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        // Auto-rotate slides every 3 seconds (3000 milliseconds)
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        // Start auto-rotation with 3-second interval
        let slideInterval = setInterval(nextSlide, 2500);
        
        // Pause auto-rotate when hovering over slider
        const slider = document.querySelector('.support-slider');
        slider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        slider.addEventListener('mouseleave', () => {
            clearInterval(slideInterval);
            slideInterval = setInterval(nextSlide, 2500);
        });
        
        // Initialize first slide
        showSlide(0);
    });
</script>
    

    <!-- News Section -->
    <section class="news-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Latest News</h2>
                <p>Stay updated with the latest developments and announcements from ZTC</p>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="news-card">
                        <div class="news-img" style="height:300px">
                            <img src="./imges/electric.png" alt="News 1">
                        </div>
                        <div class="news-content">
                            <div class="news-date">June 15, 2025</div>
                            <h4>ZTC Expands Its Fleet with Electric Vehicles</h4>
                            <p>As part of our commitment to sustainability, we've added 100 electric vehicles to our delivery fleet...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="news-card">
                        <div class="news-img" style="height:300px">
                            <img src="./imges/e com.jpeg" alt="News 2">
                        </div>
                        <div class="news-content">
                            <div class="news-date">May 28, 2025</div>
                            <h4>ZTC Partners with Major E-commerce Platform</h4>
                            <p>We're excited to announce our strategic partnership with a leading e-commerce platform to enhance delivery services...</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="news-card">
                        <div class="news-img" style="height:300px">
                            <img src="./imges/apk.png" alt="News 3">
                        </div>
                        <div class="news-content">
                            <div class="news-date">April 10, 2025</div>
                            <h4>ZTC Launches New Mobile App with Enhanced Features</h4>
                            <p>Our new mobile app is now available with real-time tracking, instant notifications, and more user-friendly features...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 

   <?php include_once 'footer.php';?>