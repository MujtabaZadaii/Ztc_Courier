<!-- Footer -->
  <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="footer-about">
                        <div class="footer-logo">
                            <img src="logo.png" alt="ZTC Logo" class="img-fluid" style="height: auto; width:auto">
                        </div>
                        <p>Our global logistics expertise, advanced supply chain technology & customized logistics solutions help you create and sustain a successful supply chain experience.</p>
                        <div class="social-icons">
                            <a href="https://www.facebook.com/ztcofficial" style="text-decoration: none;font-size:15px ;"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/ztcofficial" style="text-decoration: none;font-size:15px ;"><i class="fab fa-instagram"></i></a>
                            <a href="https://twitter.com/ztcofficial" style="text-decoration: none; font-size:15px ;"><i class="fab fa-twitter"></i></a>
                            <a href="https://www.linkedin.com/company/ztcofficial" style="text-decoration: none;font-size:15px ;"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://www.youtube.com/@ztcofficial" style="text-decoration: none;font-size:15px ;"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h4 class="footer-title">Who We Are</h4>
                    <ul class="footer-links">
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="ztc-group.php">ZTC Group</a></li>
                        <li><a href="careers.php">Careers</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h4 class="footer-title">What We Do</h4>
                    <ul class="footer-links">
                        <li><a href="logistics.php">Logistics</a></li>
                        <li><a href="courier.php">Courier</a></li>
                        <li><a href="cod.php">COD</a></li>
                        <li><a href="corporate-cod.php">Corporate COD</a></li>
                        <li><a href="retail-cod.php">Retail COD</a></li>
                        <li><a href="p-and-d.php">P&D</a></li>
                    </ul>
                    <h4 class="footer-title mt-4">Newsletter</h4>
                    <form class="footer-newsletter">
                        <input type="email" placeholder="Enter your email" class="form-control mb-2 rounded-pill">
                        <button type="submit" class="btn btn-sm w-100 rounded-pill" style="background: var(--gradient-primary); color: white;">Subscribe</button>
                    </form>
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="ztc-near-you.php">Find A Location</a></li>
                        <li><a href="rate-calculator.php">Calculator</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="value-added.php">Value Added</a></li>

                    </ul>
                  
                </div>
                <div class="col-lg-2 col-md-6 mb-5">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div>contact@mpgroup.com</div>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <div>923208010993</div>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <div>Mon-Sat: 9:00 AM - 6:00 PM</div>
                        </li>
                    </ul>
                    <div><br></div>
                    <h4 class="footer-title mt-4">location</h4>
                   <div class="map-container mt-3 rounded-4">
                         <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.476203562493!2d67.05761707537825!3d24.882829444974164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33eea231d0f0b%3A0x8fe51e0a3a77c44d!2sM%26P%20Express%20Logistics%20(Pvt.)%20Ltd.!5e0!3m2!1sen!2s!4v1689863433036!5m2!1sen!2s" 
                             width="200" height="100" style="border:0; border-radius: 15px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <p>© 2025 ZTC Courier. All Rights Reserved | Developed by <a href="#">Mujtaba</a></p>
                    </div>
                    <div class="col-md-6 terms">
                        <a href="terms-conditions.php">Terms & Conditions</a>
                        <a href="privacy-policy.php">Privacy Policy</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Custom JS -->
    <script>
        // Initialize AOS Animation
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.main-nav');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Hero Slider - DELETE FROM HERE
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        
        function showSlides() {
            for (let i = 0; i < slides.length; i++) {
                slides[i].classList.remove('active');
            }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}
            slides[slideIndex-1].classList.add('active');
            setTimeout(showSlides, 5000); // Change slide every 5 seconds
        }
        
        if (slides.length > 0) {
            slides[0].classList.add('active');
            setTimeout(showSlides, 5000);
        }
        // END DELETE
        
        // Customer Support Slider with Manual Navigation
        let supportIndex = 0;
        const supportSlides = document.querySelectorAll('.support-slide');
        const supportIndicators = document.querySelectorAll('.support-indicator');
        let supportInterval;
        
        function showSupportSlide(n) {
            // Reset all slides and indicators
            for (let i = 0; i < supportSlides.length; i++) {
                supportSlides[i].classList.remove('active');
                supportIndicators[i].classList.remove('active');
            }
            
            // Set current slide and indicator
            supportIndex = n;
            if (supportIndex >= supportSlides.length) {supportIndex = 0}
            if (supportIndex < 0) {supportIndex = supportSlides.length - 1}
            
            supportSlides[supportIndex].classList.add('active');
            supportIndicators[supportIndex].classList.add('active');
        }
        
        function nextSupportSlide() {
            showSupportSlide(supportIndex + 1);
        }
        
        function prevSupportSlide() {
            showSupportSlide(supportIndex - 1);
        }
        
        // Initialize support slider
        function initSupportSlider() {
            if (supportSlides.length > 0) {
                // Set up auto rotation
                supportInterval = setInterval(nextSupportSlide, 4000);
                
                // Set up manual navigation
                document.querySelector('.next-btn').addEventListener('click', function() {
                    clearInterval(supportInterval);
                    nextSupportSlide();
                    supportInterval = setInterval(nextSupportSlide, 4000);
                });
                
                document.querySelector('.prev-btn').addEventListener('click', function() {
                    clearInterval(supportInterval);
                    prevSupportSlide();
                    supportInterval = setInterval(nextSupportSlide, 4000);
                });
                
                // Set up indicator clicks
                supportIndicators.forEach((indicator, index) => {
                    indicator.addEventListener('click', function() {
                        clearInterval(supportInterval);
                        showSupportSlide(index);
                        supportInterval = setInterval(nextSupportSlide, 4000);
                    });
                });
                
                // Initialize first slide
                showSupportSlide(0);
            }
        }
        
        // Enhanced Hero Slider with Advanced Animations - DELETE FROM HERE
        let heroIndex = 0;
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDots = document.querySelectorAll('.hero-dot');
        const heroArrowPrev = document.querySelector('.hero-arrow-prev');
        const heroArrowNext = document.querySelector('.hero-arrow-next');
        let heroInterval;
        
        function showHeroSlide(n) {
            // Reset all slides
            for (let i = 0; i < heroSlides.length; i++) {
                heroSlides[i].classList.remove('active');
                heroDots[i].classList.remove('active');
            }
            
            // Set current slide
            heroIndex = n;
            if (heroIndex >= heroSlides.length) {heroIndex = 0}
            if (heroIndex < 0) {heroIndex = heroSlides.length - 1}
            
            // Add fade-in animation
            heroSlides[heroIndex].style.animation = 'none';
            setTimeout(() => {
                heroSlides[heroIndex].style.animation = '';
                heroSlides[heroIndex].classList.add('active');
                heroDots[heroIndex].classList.add('active');
            }, 10);
        }
        
        function nextHeroSlide() {
            showHeroSlide(heroIndex + 1);
        }
        
        function prevHeroSlide() {
            showHeroSlide(heroIndex - 1);
        }
        
        // Initialize hero slider
        function initHeroSlider() {
            if (heroSlides.length > 0) {
                // Set up auto rotation
                heroInterval = setInterval(nextHeroSlide, 7000);
                
                // Set up manual navigation
                if (heroArrowNext) {
                    heroArrowNext.addEventListener('click', function() {
                        clearInterval(heroInterval);
                        nextHeroSlide();
                        heroInterval = setInterval(nextHeroSlide, 7000);
                    });
                }
                
                if (heroArrowPrev) {
                    heroArrowPrev.addEventListener('click', function() {
                        clearInterval(heroInterval);
                        prevHeroSlide();
                        heroInterval = setInterval(nextHeroSlide, 7000);
                    });
                }
                
                // Set up dot navigation
                heroDots.forEach((dot, index) => {
                    dot.addEventListener('click', function() {
                        clearInterval(heroInterval);
                        showHeroSlide(index);
                        heroInterval = setInterval(nextHeroSlide, 7000);
                    });
                });
                
                // Initialize first slide
                showHeroSlide(0);
                
                // Add floating animation to tracking container
                const trackingContainer = document.querySelector('.centered-tracking-container');
                if (trackingContainer) {
                    trackingContainer.classList.add('animate-float');
                }
            }
        }
        // END DELETE
        
        // Initialize all hero section features - MODIFY THIS
        document.addEventListener('DOMContentLoaded', function() {
            // Remove these lines:
            // initHeroSlider();
            // initParallaxEffect();
            
            // Keep these lines:
            animateServiceBoxes();
            init3DEffect();
            
            // Remove these lines:
            // Add parallax class to elements
            // document.querySelectorAll('.hero-text, .tracking-container').forEach(el => {
            //     el.classList.add('parallax-element');
            //     el.setAttribute('data-speed', '0.03');
            // });
        });
        
        // Counter Animation
        const counters = document.querySelectorAll('.counter-number');
        const speed = 200;
        
        function animateCounters() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;
                
                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target;
                }
            });
        }
        
        // Intersection Observer for Counter Animation
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounters();
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        const glanceSection = document.querySelector('.at-glance');
        if (glanceSection) {
            observer.observe(glanceSection);
        }
        
        // Modal functionality for service buttons
        const serviceButtons = document.querySelectorAll('.service-btn');
        serviceButtons.forEach(button => {
            button.addEventListener('click', function() {
                const modalId = this.getAttribute('data-modal');
                const modal = document.getElementById(modalId);
                if (modal) {
                    const bsModal = new bootstrap.Modal(modal);
                    bsModal.show();
                }
            });
        });
    </script>
<!-- Cookie Consent Banner -->
<div class="cookie-consent-banner" id="cookieConsentBanner" style="display: none; position: fixed; bottom: 0; left: 0; right: 0; background-color: rgba(30, 41, 59, 0.95); color: white; padding: 15px 0; z-index: 9999; box-shadow: 0 -5px 15px rgba(0,0,0,0.1);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-7 mb-3 mb-md-0">
                <div class="d-flex align-items-center">
                    <i class="fas fa-cookie-bite fa-2x me-3"></i>
                    <p class="mb-0">We use cookies to enhance your experience on our website. By continuing to browse, you agree to our <a href="privacy-policy.php" class="text-light text-decoration-underline">Privacy Policy</a> and use of cookies.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-5 text-md-end">
                <button id="acceptCookies" class="btn btn-light rounded-pill px-4 me-2">Accept</button>
                <button id="cookieSettings" class="btn btn-outline-light rounded-pill px-4">Cookie Settings</button>
            </div>
        </div>
    </div>
</div>

<!-- Cookie Settings Modal -->
<div class="modal fade" id="cookieSettingsModal" tabindex="-1" aria-labelledby="cookieSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="cookieSettingsModalLabel">Cookie Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>We use cookies to enhance your browsing experience, serve personalized ads or content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies.</p>
                
                <div class="cookie-options mt-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="necessaryCookies" checked disabled>
                        <label class="form-check-label fw-bold" for="necessaryCookies">Necessary Cookies</label>
                        <p class="text-muted small ms-4">These cookies are essential for the website to function properly and cannot be disabled.</p>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="functionalCookies" checked>
                        <label class="form-check-label fw-bold" for="functionalCookies">Functional Cookies</label>
                        <p class="text-muted small ms-4">These cookies enable personalized features and functionality.</p>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="analyticsCookies" checked>
                        <label class="form-check-label fw-bold" for="analyticsCookies">Analytics Cookies</label>
                        <p class="text-muted small ms-4">These cookies help us understand how visitors interact with our website.</p>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="marketingCookies">
                        <label class="form-check-label fw-bold" for="marketingCookies">Marketing Cookies</label>
                        <p class="text-muted small ms-4">These cookies are used to track visitors across websites to display relevant advertisements.</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-primary rounded-pill px-4" id="savePreferences">Save Preferences</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" id="acceptAllCookies">Accept All</button>
            </div>
        </div>
    </div>
</div>

<!-- Cookie Consent JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check if user has already made a cookie choice
        if (!localStorage.getItem('cookieConsent')) {
            // Show the cookie banner after a short delay
            setTimeout(function() {
                document.getElementById('cookieConsentBanner').style.display = 'block';
            }, 1000);
        }
        
        // Accept cookies button
        document.getElementById('acceptCookies').addEventListener('click', function() {
            acceptAllCookies();
        });
        
        // Cookie settings button
        document.getElementById('cookieSettings').addEventListener('click', function() {
            const cookieModal = new bootstrap.Modal(document.getElementById('cookieSettingsModal'));
            cookieModal.show();
        });
        
        // Accept all cookies button in modal
        document.getElementById('acceptAllCookies').addEventListener('click', function() {
            acceptAllCookies();
            const cookieModal = bootstrap.Modal.getInstance(document.getElementById('cookieSettingsModal'));
            cookieModal.hide();
        });
        
        // Save preferences button in modal
        document.getElementById('savePreferences').addEventListener('click', function() {
            const preferences = {
                functional: document.getElementById('functionalCookies').checked,
                analytics: document.getElementById('analyticsCookies').checked,
                marketing: document.getElementById('marketingCookies').checked
            };
            
            localStorage.setItem('cookieConsent', 'true');
            localStorage.setItem('cookiePreferences', JSON.stringify(preferences));
            
            document.getElementById('cookieConsentBanner').style.display = 'none';
            
            const cookieModal = bootstrap.Modal.getInstance(document.getElementById('cookieSettingsModal'));
            cookieModal.hide();
        });
        
        function acceptAllCookies() {
            const preferences = {
                functional: true,
                analytics: true,
                marketing: true
            };
            
            localStorage.setItem('cookieConsent', 'true');
            localStorage.setItem('cookiePreferences', JSON.stringify(preferences));
            
            document.getElementById('cookieConsentBanner').style.display = 'none';
        }
    });
</script>
    
<script>
    // Image Slider Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.modern-slider .slide');
        let currentSlide = 0;
        
        function showSlide(index) {
            // Hide all slides
            slides.forEach(slide => {
                slide.classList.remove('active');
            });
            
            // Deactivate all dots
            dots.forEach(dot => {
                dot.classList.remove('active');
            });
            
            // Show the selected slide and activate the corresponding dot
            slides[index].classList.add('active');
            dots[index].classList.add('active');
            
            currentSlide = index;
        }
        
        // Add click event to dots
        dots.forEach(dot => {
            dot.addEventListener('click', function() {
                const slideIndex = parseInt(this.getAttribute('data-index'));
                showSlide(slideIndex);
            });
        });
        
        // Auto slide functionality
        function nextSlide() {
            let nextIndex = currentSlide + 1;
            if (nextIndex >= slides.length) {
                nextIndex = 0;
            }
            showSlide(nextIndex);
        }
        
        // Change slide every 5 seconds
        setInterval(nextSlide, 4000);
    });
</script>

    <script>
        // Service Slider Functionality
document.addEventListener('DOMContentLoaded', function() {
    const serviceSlider = document.querySelector('.service-slider');
    const slides = document.querySelectorAll('.service-slide');
    const prevBtn = document.querySelector('.service-prev-btn');
    const nextBtn = document.querySelector('.service-next-btn');
    const dotsContainer = document.querySelector('.service-slider-dots');
    
    let currentIndex = 0;
    let slideWidth = 100;
    let slidesPerView = 1;
    let autoplayInterval;
    
    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('service-dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
    
    const dots = document.querySelectorAll('.service-dot');
    
    // Update slides per view based on screen size
    function updateSlidesPerView() {
        if (window.innerWidth >= 1200) {
            slidesPerView = 4;
        } else if (window.innerWidth >= 992) {
            slidesPerView = 3;
        } else if (window.innerWidth >= 768) {
            slidesPerView = 2;
        } else {
            slidesPerView = 1;
        }
        
        slideWidth = 100 / slidesPerView;
        updateSlider();
    }
    
    // Update slider position
    function updateSlider() {
        serviceSlider.style.transform = `translateX(-${currentIndex * slideWidth}%)`;
        
        // Update active dot
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    
    // Go to specific slide
    function goToSlide(index) {
        currentIndex = index;
        if (currentIndex > slides.length - slidesPerView) {
            currentIndex = slides.length - slidesPerView;
        }
        if (currentIndex < 0) {
            currentIndex = 0;
        }
        updateSlider();
    }
    
    // Next slide
    function nextSlide() {
        goToSlide(currentIndex + 1);
    }
    
    // Previous slide
    function prevSlide() {
        goToSlide(currentIndex - 1);
    }
    
    // Start autoplay
    function startAutoplay() {
        stopAutoplay();
        autoplayInterval = setInterval(() => {
            if (currentIndex >= slides.length - slidesPerView) {
                goToSlide(0);
            } else {
                nextSlide();
            }
        }, 5000); // Change slide every 5 seconds
    }
    
    // Stop autoplay
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
        }
    }
    
    // Event listeners
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Pause autoplay on hover
    serviceSlider.addEventListener('mouseenter', stopAutoplay);
    serviceSlider.addEventListener('mouseleave', startAutoplay);
    
    // Update on window resize
    window.addEventListener('resize', updateSlidesPerView);
    
    // Initialize
    updateSlidesPerView();
    startAutoplay();
});
    </script>
    
<!-- Thank You Modal for Newsletter -->
<div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="thankYouModalLabel">Thank You for Subscribing!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="mb-4">
                    <i class="fas fa-envelope-open-text" style="font-size: 4rem; color: var(--primary-color);"></i>
                </div>
                <h4>Subscription Successful!</h4>
                <p class="mb-4">Thank you for subscribing to our newsletter. You'll now receive updates about our services and special offers.</p>
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Continue Browsing</button>
            </div>
        </div>
    </div>
</div>
<script>
    // Newsletter Form Submission
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterForm = document.querySelector('.footer-newsletter');
        
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent actual form submission
                
                const emailInput = this.querySelector('input[type="email"]');
                const email = emailInput.value.trim();
                
                // Basic validation
                if (email && email.includes('@')) {
                    // Show thank you modal
                    const thankYouModal = new bootstrap.Modal(document.getElementById('thankYouModal'));
                    thankYouModal.show();
                    
                    // Reset form
                    this.reset();
                    
                    // Here you would typically send the email to your server
                    // For now, we're just showing the modal
                    console.log('Newsletter subscription for:', email);
                }
            });
        }
    });
</script>
</body>
</html>