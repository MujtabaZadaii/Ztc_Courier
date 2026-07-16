<?php include_once 'header.php'; ?>

<!-- Contact Hero Section -->
<section class="contact-hero py-5" style="background: var(--gradient-primary); color: white;">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-6" data-aos="fade-right">
                <h1 class="display-4 fw-bold mb-4">Get In Touch</h1>
                <p class="lead mb-4">We're here to help with all your logistics and courier needs. Reach out to us and our team will respond promptly.</p>
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3 bg-white text-primary rounded-circle p-2">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-bold">Call Us</p>
                        <p class="mb-0">(021) 1234-5678</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="me-3 bg-white text-primary rounded-circle p-2">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p class="mb-0 fw-bold">Email Us</p>
                        <p class="mb-0">support@ztc.com</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="./imges/cus2.png" alt="Contact Support" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="card border-0 shadow-lg rounded-4 h-100">
                    <div class="card-body p-4 p-lg-5">
                        <h2 class="fw-bold mb-4">Send Us a Message</h2>
                        <form id="contactForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="name" placeholder="Your Name" required>
                                        <label for="name">Full Name</label>
                                        <div class="invalid-feedback">Please enter your name (min 3 letters, letters only)</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="email" placeholder="Your Email" required>
                                        <label for="email">Email Address</label>
                                        <div class="invalid-feedback">Please enter a valid email address</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <input type="tel" class="form-control" id="phone" placeholder="Your Phone">
                                        <label for="phone">Phone Number</label>
                                        <div class="invalid-feedback">Phone must be 10–15 digits</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating mb-3">
                                        <select class="form-select" id="subject" required>
                                            <option selected disabled>Select a topic</option>
                                            <option>General Inquiry</option>
                                            <option>Shipping & Delivery</option>
                                            <option>Business Partnership</option>
                                            <option>Feedback</option>
                                            <option>Other</option>
                                        </select>
                                        <label for="subject">Subject</label>
                                        <div class="invalid-feedback">Please select a subject</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-3">
                                <textarea class="form-control" id="message" rows="5" style="height: 150px" required placeholder="Your Message"></textarea>
                                <label for="message">Message</label>
                                <div class="invalid-feedback">Please enter your message (min 5 characters)</div>
                            </div>
                            <button type="submit" class="btn btn-lg w-100 text-white" style="background: var(--gradient-primary);">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Locations, Hours, Socials -->
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-lg rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">Our Locations</h3>
                        <div class="d-flex mb-3">
                            <i class="fas fa-map-marker-alt me-3 text-primary"></i>
                            <div>
                                <h5 class="fw-bold">Head Office</h5>
                                <p class="mb-0">123 Main Street, Business Bay, Karachi, Pakistan</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-lg rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">Working Hours</h3>
                        <ul class="list-unstyled">
                            <li class="d-flex justify-content-between mb-2">
                                <span><i class="fas fa-clock me-2 text-primary"></i> Monday - Friday</span>
                                <span class="fw-bold">9:00 AM - 6:00 PM</span>
                            </li>
                            <li class="d-flex justify-content-between mb-2">
                                <span><i class="fas fa-clock me-2 text-primary"></i> Saturday</span>
                                <span class="fw-bold">9:00 AM - 3:00 PM</span>
                            </li>
                            <li class="d-flex justify-content-between">
                                <span><i class="fas fa-clock me-2 text-primary"></i> Sunday</span>
                                <span class="fw-bold">Closed</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-4">
                        <h3 class="fw-bold mb-3">Connect With Us</h3>
                        <div class="d-flex justify-content-between">
                            <a href="https://www.facebook.com/ztcofficial" target="_blank" class="btn btn-lg btn-outline-primary rounded-circle" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/ztcofficial" target="_blank" class="btn btn-lg btn-outline-info rounded-circle" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://www.instagram.com/ztcofficial" target="_blank" class="btn btn-lg btn-outline-danger rounded-circle" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/company/ztcofficial" target="_blank" class="btn btn-lg btn-outline-primary rounded-circle" aria-label="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="https://www.youtube.com/@ztcofficial" target="_blank" class="btn btn-lg btn-outline-danger rounded-circle" aria-label="YouTube">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Thank You Modal -->
    <div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
                <div class="modal-header border-0">
                    <h5 class="modal-title w-100 fw-bold" id="thankYouModalLabel">Thank You!</h5>
                </div>
                <div class="modal-body">
                    <p>Your message has been sent successfully.<br>We will get back to you shortly.</p>
                    <button type="button" class="btn btn-primary mt-3" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold">Frequently Asked Questions</h2>
            <p class="lead">Find answers to common questions about our services</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">
                <div class="accordion shadow-sm rounded-4 overflow-hidden" id="contactFAQ">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                How can I track my shipment?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                You can track your shipment by entering your tracking number on our homepage or by using the ZTC mobile app. Alternatively, you can contact our customer service center with your tracking number for real-time updates on your package location and estimated delivery time.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                How do I schedule a pickup?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                You can schedule a pickup through our website's "Schedule A Pickup" section, by calling our customer service, or through the ZTC mobile app. Please provide your address, contact details, and preferred pickup time. Our team will confirm your request and arrange for a courier to collect your package at the specified time.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                What are your delivery timelines?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                Our delivery timelines vary based on the service you choose. Standard delivery typically takes 2-3 business days, express delivery is next-day, and same-day delivery is available in select cities. International shipments usually take 3-7 business days depending on the destination country and customs clearance processes.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                We accept various payment methods including credit/debit cards, online banking, mobile wallets, and cash on delivery. Corporate clients can also set up accounts with us for monthly billing and consolidated invoices. All online payments are secured with industry-standard encryption for your safety.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                How can I become a corporate client?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#contactFAQ">
                            <div class="accordion-body">
                                To become a corporate client, please contact our business development team through the form on this page or call our corporate line. We offer customized logistics solutions, volume discounts, dedicated account managers, and specialized services for businesses of all sizes. Our team will assess your needs and create a tailored package for your company.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.getElementById("contactForm").addEventListener("submit", function(e) {
        e.preventDefault();

        const name = document.getElementById("name");
        const email = document.getElementById("email");
        const phone = document.getElementById("phone");
        const subject = document.getElementById("subject");
        const message = document.getElementById("message");

        let valid = true;

        [name, email, phone, subject, message].forEach(input => input.classList.remove("is-invalid"));

        if (name.value.trim().length < 3 || /[^a-zA-Z\s]/.test(name.value)) {
            name.classList.add("is-invalid");
            valid = false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email.value.trim())) {
            email.classList.add("is-invalid");
            valid = false;
        }

        if (phone.value.trim() !== "" && !/^\d{10,15}$/.test(phone.value.trim())) {
            phone.classList.add("is-invalid");
            valid = false;
        }

        if (subject.value === "Select a topic") {
            subject.classList.add("is-invalid");
            valid = false;
        }

        if (message.value.trim().length < 5) {
            message.classList.add("is-invalid");
            valid = false;
        }

        if (valid) {
            document.getElementById("contactForm").reset();
            const modal = new bootstrap.Modal(document.getElementById('thankYouModal'));
            modal.show();
        }
    });
</script>
<?php include_once 'footer.php'; ?>