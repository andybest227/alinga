<?php 
$pageTitle = "Contact Us | Alinga Limited";
include('commons/header.php'); 
?>

<!-- Hero Section -->
<section class="contact-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-xl-7">
                <div class="contact-hero-badge">
                    <i class="fas fa-envelope me-2"></i> Get In Touch
                </div>
                <h1 class="contact-hero-title">
                    Let's Connect
                    <span>Start a Conversation</span>
                </h1>
                <p class="contact-hero-text">
                    Whether you're interested in partnering with us, deploying our solutions, 
                    or simply want to learn more about our work, we're here to listen and collaborate.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information Cards -->
<section class="info-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <span class="form-badge">Contact Information</span>
                <h2 style="color: var(--deep-navy); font-size: 2.2rem; font-weight: 700; margin-bottom: 1rem;">
                    Reach Out To Us
                </h2>
                <p style="color: var(--text-light); font-size: 1.1rem; line-height: 1.8;">
                    Our team is ready to respond to your inquiries within 24-48 hours. 
                    Choose the most convenient way to reach us.
                </p>
            </div>
            <div class="col-lg-8">
                <div class="info-grid">
                    <!-- Email -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 class="info-title">Email Us</h3>
                        <p class="info-detail">General Inquiries</p>
                        <a href="mailto: info@alinga.com.ng" class="info-link">
                             info@alinga.com.ng
                        </a>
                        <p class="info-detail mt-3">Partnerships</p>
                        <a href="mailto:partners@alingaafrica.org" class="info-link">
                            partners@alingaafrica.org
                        </a>
                        <p class="info-detail mt-3">Support</p>
                        <a href="mailto:support@alingaafrica.org" class="info-link">
                            support@alingaafrica.org
                        </a>
                    </div>

                    <!-- Phone -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h3 class="info-title">Call Us</h3>
                        <p class="info-detail">Head Office</p>
                        <a href="tel:+234XXXXXXXXX" class="info-link">
                            +234 123 456 7890
                        </a>
                        <p class="info-detail mt-3">Field Operations</p>
                        <a href="tel:+234XXXXXXXXX" class="info-link">
                            +234 123 456 7891
                        </a>
                        <p class="info-detail mt-3" style="font-size: 0.9rem;">
                            Mon-Fri: 9:00 AM - 5:00 PM (WAT)
                        </p>
                    </div>

                    <!-- Social Media -->
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <h3 class="info-title">Follow Us</h3>
                        <p class="info-detail">Stay updated on our impact</p>
                        <div class="d-flex justify-content-center gap-3 mt-3">
                            <a href="#" class="social-icon-circle">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="social-icon-circle">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="social-icon-circle">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="social-icon-circle">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="social-icon-circle">
                                <i class="fab fa-youtube"></i>
                            </a>
                        </div>
                        <style>
                            .social-icon-circle {
                                width: 45px;
                                height: 45px;
                                background: linear-gradient(135deg, rgba(46,139,87,0.1), rgba(255,127,80,0.1));
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: var(--contact-primary);
                                transition: all 0.3s ease;
                                text-decoration: none;
                            }
                            .social-icon-circle:hover {
                                background: var(--contact-gradient);
                                color: white;
                                transform: translateY(-3px);
                            }
                        </style>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="form-section" id="contact-form">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="form-container">
                    <div class="form-header text-center">
                        <span class="form-badge">Send Us a Message</span>
                        <h2 class="form-title">How Can We Help You?</h2>
                        <p style="color: var(--text-light);">
                            Fill out the form below and our team will get back to you within 24-48 hours.
                        </p>
                    </div>

                    <form id="contactForm" method="POST" action="/process-contact.php">
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Full Name *</label>
                                    <i class="fas fa-user form-icon"></i>
                                    <input type="text" class="form-control-custom" id="name" name="name" 
                                           placeholder="Enter your full name" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Email Address *</label>
                                    <i class="fas fa-envelope form-icon"></i>
                                    <input type="email" class="form-control-custom" id="email" name="email" 
                                           placeholder="Enter your email address" required>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phone Number</label>
                                    <i class="fas fa-phone form-icon"></i>
                                    <input type="tel" class="form-control-custom" id="phone" name="phone" 
                                           placeholder="Enter your phone number">
                                </div>
                            </div>

                            <!-- Organization -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Organization/Company</label>
                                    <i class="fas fa-building form-icon"></i>
                                    <input type="text" class="form-control-custom" id="organization" name="organization" 
                                           placeholder="Enter your organization name">
                                </div>
                            </div>

                            <!-- Inquiry Type -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Inquiry Type *</label>
                                    <i class="fas fa-tag form-icon"></i>
                                    <select class="form-select-custom" id="inquiry_type" name="inquiry_type" required>
                                        <option value="" disabled selected>Select inquiry type</option>
                                        <option value="partnership">Partnership Opportunity</option>
                                        <option value="product">Product Deployment (SLiMDAS+/SheLive)</option>
                                        <option value="pilot">Pilot Co-funding</option>
                                        <option value="research">Research Collaboration</option>
                                        <option value="donation">Support/Donation</option>
                                        <option value="media">Media/Press Inquiry</option>
                                        <option value="general">General Inquiry</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Subject -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Subject *</label>
                                    <i class="fas fa-heading form-icon"></i>
                                    <input type="text" class="form-control-custom" id="subject" name="subject" 
                                           placeholder="Enter message subject" required>
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Message *</label>
                                    <i class="fas fa-comment form-icon" style="top: 3.2rem;"></i>
                                    <textarea class="form-control-custom" id="message" name="message" 
                                              placeholder="Please describe how we can help you..." required></textarea>
                                </div>
                            </div>

                            <!-- Preferred Contact Method -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Preferred Contact Method</label>
                                    <div class="d-flex gap-4 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="contact_method" 
                                                   id="contact_email" value="email" checked>
                                            <label class="form-check-label" for="contact_email">
                                                Email
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="contact_method" 
                                                   id="contact_phone" value="phone">
                                            <label class="form-check-label" for="contact_phone">
                                                Phone
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="contact_method" 
                                                   id="contact_whatsapp" value="whatsapp">
                                            <label class="form-check-label" for="contact_whatsapp">
                                                WhatsApp
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-md-12">
                                <button type="submit" class="btn-submit" id="submitBtn">
                                    <i class="fas fa-paper-plane"></i>
                                    Send Message
                                </button>
                            </div>

                            <!-- Success Message (Hidden by default) -->
                            <div class="col-md-12">
                                <div class="success-message" id="successMessage">
                                    <i class="fas fa-check-circle"></i>
                                    <h4>Message Sent Successfully!</h4>
                                    <p>Thank you for contacting us. Our team will respond within 24-48 hours.</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Office Locations -->
<section class="locations-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="form-badge">Visit Us</span>
            <h2 style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
                Our Offices
            </h2>
            <p style="color: var(--text-light); max-width: 700px; margin: 0 auto;">
                We're headquartered in Nigeria with field offices serving communities across the region.
            </p>
        </div>

        <div class="row g-4">
            <!-- Headquarters -->
            <div class="col-lg-4 col-md-6">
                <div class="location-card">
                    <div class="location-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="location-name">Headquarters</h3>
                    <div class="location-address">
                        <p class="mb-1">123 Innovation Drive,</p>
                        <p class="mb-1">Central Business District,</p>
                        <p class="mb-1">Makurdi, Benue State,</p>
                        <p>Nigeria</p>
                    </div>
                    <div class="location-hours">
                        <i class="fas fa-clock me-2"></i> Mon-Fri: 9:00 AM - 5:00 PM
                    </div>
                    <a href="tel:+2341234567890" class="info-link">
                        <i class="fas fa-phone me-2"></i> +234 123 456 7890
                    </a>
                </div>
            </div>

            <!-- Field Office - North Central -->
            <div class="col-lg-4 col-md-6">
                <div class="location-card">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 class="location-name">North Central Office</h3>
                    <div class="location-address">
                        <p class="mb-1">15 Agricultural Road,</p>
                        <p class="mb-1">Lafia, Nasarawa State,</p>
                        <p>Nigeria</p>
                    </div>
                    <div class="location-hours">
                        <i class="fas fa-clock me-2"></i> Mon-Fri: 9:00 AM - 5:00 PM
                    </div>
                    <a href="tel:+2341234567891" class="info-link">
                        <i class="fas fa-phone me-2"></i> +234 123 456 7891
                    </a>
                </div>
            </div>

            <!-- Field Office - North East -->
            <div class="col-lg-4 col-md-6">
                <div class="location-card">
                    <div class="location-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 class="location-name">North East Office</h3>
                    <div class="location-address">
                        <p class="mb-1">7 Community Link Road,</p>
                        <p class="mb-1">Jalingo, Taraba State,</p>
                        <p>Nigeria</p>
                    </div>
                    <div class="location-hours">
                        <i class="fas fa-clock me-2"></i> Mon-Fri: 9:00 AM - 5:00 PM
                    </div>
                    <a href="tel:+2341234567892" class="info-link">
                        <i class="fas fa-phone me-2"></i> +234 123 456 7892
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <span class="form-badge">Find Us</span>
                <h2 style="color: var(--deep-navy); font-size: 2.2rem; font-weight: 700; margin-bottom: 1.5rem;">
                    Our Location
                </h2>
                <p style="color: var(--text-light); font-size: 1.1rem; line-height: 1.8; margin-bottom: 2rem;">
                    Visit our headquarters in Makurdi, Benue State. We welcome partners, 
                    stakeholders, and community members to schedule a visit.
                </p>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-check-circle me-3" style="color: var(--contact-primary); font-size: 1.2rem;"></i>
                    <span>Parking available on-site</span>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-check-circle me-3" style="color: var(--contact-primary); font-size: 1.2rem;"></i>
                    <span>Wheelchair accessible</span>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <i class="fas fa-check-circle me-3" style="color: var(--contact-primary); font-size: 1.2rem;"></i>
                    <span>Appointments recommended</span>
                </div>
                <a href="#" class="btn btn-outline-success btn-lg px-4">
                    <i class="fas fa-directions me-2"></i>Get Directions
                </a>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126743.5858590111!2d8.51520945!3d7.73260325!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x105081b2a0b2b2b3%3A0x8c5a3c9b2b2b2b!2sMakurdi!5e0!3m2!1sen!2sng!4v1620000000000!5m2!1sen!2sng" 
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="form-badge">FAQs</span>
            <h2 style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem;">
                Frequently Asked Questions
            </h2>
            <p style="color: var(--text-light); max-width: 700px; margin: 0 auto;">
                Find quick answers to common questions about partnering with us and our solutions.
            </p>
        </div>

        <div class="faq-grid">
            <!-- FAQ Item 1 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>How quickly do you respond to partnership inquiries?</h5>
                </div>
                <div class="faq-answer">
                    We typically respond to all inquiries within 24-48 business hours. 
                    For urgent partnership matters, please indicate "Urgent" in your subject line.
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>What information should I include in my inquiry?</h5>
                </div>
                <div class="faq-answer">
                    Please include your organization name, the nature of your interest 
                    (partnership, product deployment, research, etc.), and any specific 
                    questions or requirements you have. This helps us direct your inquiry 
                    to the right team member.
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>Do you accept international partnership inquiries?</h5>
                </div>
                <div class="faq-answer">
                    Yes! We welcome partnership inquiries from international organizations, 
                    donors, foundations, and corporations interested in supporting or scaling 
                    our solutions in Africa.
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>Can I request a demo of SLiMDAS+ or SheLive Africa?</h5>
                </div>
                <div class="faq-answer">
                    Absolutely. Please use our contact form and select "Product Deployment" 
                    as your inquiry type, or email us directly at demo@alingaafrica.org. 
                    We'll schedule a virtual demo or arrange an in-person demonstration 
                    if you're in Nigeria.
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>How can my organization become a funding partner?</h5>
                </div>
                <div class="faq-answer">
                    We welcome funding partnerships with foundations, corporations, and 
                    development agencies. Please select "Partnership Opportunity" in the 
                    inquiry type and include information about your funding priorities 
                    and geographic focus.
                </div>
            </div>

            <!-- FAQ Item 6 -->
            <div class="faq-item">
                <div class="faq-question">
                    <i class="fas fa-chevron-right"></i>
                    <h5>Do you offer volunteer or internship opportunities?</h5>
                </div>
                <div class="faq-answer">
                    Yes, we occasionally offer volunteer and internship positions. Please 
                    send your CV and cover letter to careers@alingaafrica.org with the 
                    subject line "Volunteer Application" or "Internship Application".
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="partners-cta" style="background: linear-gradient(135deg, var(--contact-primary), #1a472a);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 style="color: white; font-size: 2.5rem; font-weight: 700; margin-bottom: 1.5rem;">
                    Prefer to Email Us Directly?
                </h2>
                <p style="color: rgba(255, 255, 255, 0.95); font-size: 1.2rem; margin-bottom: 2rem;">
                    Send us an email and we'll respond within 24-48 hours.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 gap-sm-0 justify-content-center">
                    <a href="mailto:info@alingaafrica.org" class="btn-partner me-sm-3">
                        <i class="fas fa-envelope me-2"></i>info@alingaafrica.org
                    </a>
                    <a href="mailto:partners@alingaafrica.org" class="btn-partner-outline">
                        <i class="fas fa-handshake me-2"></i>partners@alingaafrica.org
                    </a>
                </div>
                <p style="color: rgba(255, 255, 255, 0.8); font-size: 0.95rem; margin-top: 2rem;">
                    <i class="fas fa-clock me-2"></i> Response time: 24-48 hours | Mon-Fri: 9:00 AM - 5:00 PM WAT
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form JavaScript -->
<script>
$(document).ready(function() {
    // Form validation and submission
    $('#contactForm').on('submit', function(e) {
        e.preventDefault();
        
        // Basic validation
        let isValid = true;
        const requiredFields = ['name', 'email', 'inquiry_type', 'subject', 'message'];
        
        requiredFields.forEach(field => {
            const $field = $(`#${field}`);
            if (!$field.val()) {
                $field.addClass('error');
                isValid = false;
            } else {
                $field.removeClass('error');
            }
        });
        
        // Email validation
        const email = $('#email').val();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email && !emailPattern.test(email)) {
            $('#email').addClass('error');
            isValid = false;
        }
        
        if (isValid) {
            // Show loading state
            const $btn = $('#submitBtn');
            const originalText = $btn.html();
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Sending...').prop('disabled', true);
            
            // Simulate form submission (replace with actual AJAX)
            setTimeout(() => {
                // Hide form
                $('#contactForm .row').slideUp();
                
                // Show success message
                $('#successMessage').slideDown();
                
                // Reset button
                $btn.html(originalText).prop('disabled', false);
                
                // Reset form
                $('#contactForm')[0].reset();
                
                // In production, replace with actual AJAX call
                /*
                $.ajax({
                    url: '/process-contact.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        // Handle success
                    },
                    error: function(xhr, status, error) {
                        // Handle error
                    }
                });
                */
            }, 2000);
        }
    });
    
    // Remove error class on input
    $('.form-control-custom, .form-select-custom').on('input change', function() {
        $(this).removeClass('error');
    });
    
    // FAQ Accordion
    $('.faq-question').on('click', function() {
        const $faqItem = $(this).parent();
        $faqItem.toggleClass('active');
        
        // Close other FAQs
        $('.faq-item').not($faqItem).removeClass('active');
    });
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    $(entry.target).addClass('animate__animated animate__fadeInUp');
                }, index * 100);
            }
        });
    }, observerOptions);

    // Observe elements
    $('.info-card, .location-card, .faq-item').each((i, el) => {
        observer.observe(el);
    });

    // Smooth scroll
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this).attr('href');
        
        if ($(target).length) {
            $('html, body').animate({
                scrollTop: $(target).offset().top - 80
            }, 800);
        }
    });
});
</script>

<?php include('commons/footer.php'); ?>