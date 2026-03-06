<?php
$pageTitle = "SLiMDAS+ | Smart Farm Protection System";
include('commons/header.php');
?>

<!-- Hero Section -->
<section class="product-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="product-badge">AgriTech Innovation</span>
                <h1 class="display-4 fw-bold mb-4 mt-5">
                    SLiMDAS+
                    <span style="color: #FFD700;">+</span>
                </h1>
                <h3 class="mb-4" style="color: rgba(255, 255, 255, 0.9);">
                    Smart Land Intrusion Monitoring and Deterrence Alarm System
                </h3>

                <div class="mb-4">
                    <span class="product-tag">Solar-Powered</span>
                    <span class="product-tag">No Internet Required</span>
                    <span class="product-tag">Real-Time Alerts</span>
                    <span class="product-tag">Rural-Ready</span>
                </div>

                <p class="lead mb-4" style="color: rgba(255, 255, 255, 0.9);">
                    A solar-powered, offline farm protection system that detects intrusion,
                    alerts farmers in real-time, and actively deters threats without requiring
                    internet connectivity or grid power.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <!-- <a href="#demo" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-play-circle me-2"></i> Watch Demo
                    </a> -->
                    <a href="#features" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-list-alt me-2"></i> View Features
                    </a>
                </div>
            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="product-visual mt-5 pt-5 pb-5">
                    <!-- Video Thumbnail with Play Button -->
                    <div class="video-wrapper" style="position: relative; width: 100%; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.15);">
                        <div class="video-thumbnail-wrapper" style="position: relative; width: 100%; cursor: pointer;" onclick="loadVideo(this)">
                            <img src="https://img.youtube.com/vi/7JkIp3tTnLU/maxresdefault.jpg"
                                alt="SLiMDAS+ Demo Video Thumbnail"
                                style="width: 100%; display: block; aspect-ratio: 16/9; object-fit: cover;">
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 80px; height: 80px; background: linear-gradient(135deg, #2E8B57, #FF7F50); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem; box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: all 0.3s ease; z-index: 10;">
                                <i class="fas fa-play"></i>
                            </div>
                        </div>
                    </div>

                    <p class="text-center text-muted mt-3 small">
                        <i class="fas fa-eye me-1"></i> Watch the SLiMDAS+ demo (click to play)
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Problem Statement -->
<section class="problem-section" id="problem">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            The Problem We're Solving
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Across Nigeria and parts of Africa, smallholder farmers face constant threats
            that destroy livelihoods and food security.
        </p>

        <div class="problem-cards">
            <div class="problem-card">
                <div class="problem-number">38M+</div>
                <h5 style="color: var(--deep-navy);">Smallholder Farmers</h5>
                <p class="text-muted">
                    Lack affordable farm protection systems
                </p>
            </div>

            <div class="problem-card">
                <div class="problem-number">200K+</div>
                <h5 style="color: var(--deep-navy);">Farms Abandoned</h5>
                <p class="text-muted">
                    In Benue State alone due to insecurity
                </p>
            </div>

            <div class="problem-card">
                <div class="problem-number">60%</div>
                <h5 style="color: var(--deep-navy);">Crop Loss</h5>
                <p class="text-muted">
                    Annual losses from birds, cattle, and intruders
                </p>
            </div>

            <div class="problem-card">
                <div class="problem-number">N0</div>
                <h5 style="color: var(--deep-navy);">Available Solutions</h5>
                <p class="text-muted">
                    No affordable, rural-ready early warning systems
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="how-it-works-section" id="how-it-works">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            How SLiMDAS+ Works
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Simple, automated protection in 5 easy steps
        </p>

        <div class="steps-container">
            <div class="step-line"></div>

            <!-- Step 1 -->
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 style="color: var(--deep-navy);">24/7 Smart Monitoring</h4>
                    <p class="text-muted mt-3">
                        SLiMDAS stands in your farm like a traditional scarecrow - but smarter. Powered by solar energy, 
                        it uses motion and heat sensors to continuously monitor your farm day and night.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h4 style="color: var(--deep-navy);">Intelligent Threat Detection</h4>
                    <p class="text-muted">
                        When movement is detected, the built-in AI system analyzes 
                        it and identifies whether it is cattle, 
                        a human intruder, or a large flock of birds.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-sms"></i>
                    </div>
                    <h4 style="color: var(--deep-navy);">Instant SMS Alert</h4>
                    <p class="text-muted">
                        Immediately, SLiMDAS sends an SMS alert with the farm’s 
                        GPS location to the farmer and selected security contacts. 
                        No internet is required.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="step">
                <div class="step-number">4</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h4 style="color: var(--deep-navy);">Immediate Local Deterrence</h4>
                    <p class="text-muted">
                        At the same time, the device activates 
                        loud warning sounds or bright lights 
                        to scare birds away and discourage intruders.
                    </p>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="step">
                <div class="step-number">5</div>
                <div class="step-content">
                    <div class="step-icon">
                        <i class="fas fa-sync"></i>
                    </div>
                    <h4 style="color: var(--deep-navy);">Peace of Mind</h4>
                    <p class="text-muted">
                        Farmers receive early warning, crops are protected, 
                        and conflict is prevented before it escalates.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Features -->
<section class="features-section" id="features">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            Key Features & Benefits
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Designed specifically for Africa's rural farming communities
        </p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h5 style="color: var(--deep-navy);">No Internet Required</h5>
                <p class="text-muted">
                    Works completely offline using GSM networks. Perfect for remote areas.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <h5 style="color: var(--deep-navy);">Solar Powered</h5>
                <p class="text-muted">
                    72-hour battery backup. Charges in 4-6 hours of sunlight.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-sms"></i>
                </div>
                <h5 style="color: var(--deep-navy);">SMS Alerts</h5>
                <p class="text-muted">
                    Sends alerts to up to 5 phone numbers. Works with basic feature phones.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 style="color: var(--deep-navy);">Multi-Threat Protection</h5>
                <p class="text-muted">
                    Deters birds, cattle, and human intruders with different sound patterns.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tools"></i>
                </div>
                <h5 style="color: var(--deep-navy);">Easy Installation</h5>
                <p class="text-muted">
                    Locally installable by trained youth technicians in under 30 minutes.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-cog"></i>
                </div>
                <h5 style="color: var(--deep-navy);">Youth Maintained</h5>
                <p class="text-muted">
                    Creates local technical jobs and builds community capacity.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Results & Impact -->
<section class="results-section" id="results">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            Proven Results & Impact
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Tested and validated across multiple farming communities
        </p>

        <div class="results-stats">
            <div class="stat-card animate-stat animate-stat-delay-1">
                <div class="stat-number" data-count="5">0</div>
                <div class="stat-label">Villages Tested</div>
                <div class="stat-decoration circle"></div>
            </div>

            <div class="stat-card animate-stat animate-stat-delay-2">
                <div class="stat-number" data-count="50">30-50%</div>
                <div class="stat-label">Reduction in Intrusions</div>
                <div class="stat-decoration line"></div>
            </div>

            <div class="stat-card animate-stat animate-stat-delay-3">
                <div class="stat-number" data-count="2">2</div>
                <div class="stat-label">Weeks to Show Results</div>
            </div>

            <div class="stat-card animate-stat animate-stat-delay-4">
                <div class="stat-number" data-count="95">95%</div>
                <div class="stat-label">Farmer Confidence</div>
            </div>
        </div>

        <div class="row mt-5 g-4">
    <!-- First Testimonial -->
    <div class="col-lg-6">
        <div class="testimonial-card bg-light p-4 rounded-3 h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="testimonial-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <i class="fas fa-user"></i>
                </div>
                <div class="ms-3">
                    <h6 class="testimonial-author fw-bold mb-1">Nathaniel Hur</h6>
                    <small class="testimonial-role text-muted">
                        <i class="fas fa-map-marker-alt me-1" style="color: var(--slimdas-secondary);"></i>
                        Benue State Farmer
                    </small>
                </div>
            </div>
            <div class="testimonial-quote position-relative">
                <i class="fas fa-quote-left position-absolute" style="color: var(--slimdas-primary); opacity: 0.2; font-size: 2rem; top: -10px; left: -5px;"></i>
                <p class="mb-0 ps-4" style="color: var(--text-light); position: relative; z-index: 2;">
                    Before SLiMDAS+, I lost 40% of my crops to cattle intrusion.
                    Now I sleep peacefully knowing my farm is protected.
                    This system has saved my livelihood.
                </p>
            </div>
            <div class="mt-3 text-end">
                <span class="badge" style="background: rgba(46, 139, 87, 0.1); color: var(--slimdas-primary);">
                    <i class="fas fa-check-circle me-1"></i> Verified Farmer
                </span>
            </div>
        </div>
    </div>
    
    <!-- Second Testimonial -->
    <div class="col-lg-6">
        <div class="testimonial-card bg-light p-4 rounded-3 h-100">
            <div class="d-flex align-items-center mb-3">
                <div class="testimonial-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                    style="width: 60px; height: 60px; font-size: 1.5rem;">
                    <i class="fas fa-user"></i>
                </div>
                <div class="ms-3">
                    <h6 class="testimonial-author fw-bold mb-1">Doose Nave</h6>
                    <small class="testimonial-role text-muted">
                        <i class="fas fa-map-marker-alt me-1" style="color: var(--slimdas-secondary);"></i>
                        Benue State Farmer
                    </small>
                </div>
            </div>
            <div class="testimonial-quote position-relative">
                <i class="fas fa-quote-left position-absolute" style="color: var(--slimdas-primary); opacity: 0.2; font-size: 2rem; top: -10px; left: -5px;"></i>
                <p class="mb-0 ps-4" style="color: var(--text-light); position: relative; z-index: 2;">
                    Since installing SLiMDAS+, my farm has been completely protected.
                    The SMS alerts give me peace of mind even when I'm away.
                    I recommend this to every farmer in my community.
                </p>
            </div>
            <div class="mt-3 text-end">
                <span class="badge" style="background: rgba(46, 139, 87, 0.1); color: var(--slimdas-primary);">
                    <i class="fas fa-check-circle me-1"></i> Verified Farmer
                </span>
            </div>
        </div>
    </div>
</div>
    </div>
</section>



<!-- Comparison Table -->
<section class="comparison-section" id="comparison">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            Why SLiMDAS+ Stands Out
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Compare with traditional security methods
        </p>

        <div class="comparison-table">
            <div class="table-header">
                <h5 class="mb-0">Security Feature</h5>
                <div class="text-end">
                    <span class="badge bg-light text-primary me-3">Traditional Methods</span>
                    <span class="badge bg-warning">SLiMDAS+</span>
                </div>
            </div>

            <div class="table-row">
                <div class="feature-name">Real-Time Alerts</div>
                <div class="feature-value">❌ No</div>
                <div class="feature-value">✅ Yes</div>
            </div>

            <div class="table-row">
                <div class="feature-name">Solar Powered</div>
                <div class="feature-value">❌ No</div>
                <div class="feature-value">✅ Yes</div>
            </div>

            <div class="table-row">
                <div class="feature-name">Works Offline</div>
                <div class="feature-value">❌ No</div>
                <div class="feature-value">✅ Yes</div>
            </div>

            <div class="table-row">
                <div class="feature-name">Cost per Month</div>
                <div class="feature-value">$50+</div>
                <div class="feature-value">$15</div>
            </div>

            <div class="table-row">
                <div class="feature-name">24/7 Protection</div>
                <div class="feature-value">❌ No</div>
                <div class="feature-value">✅ Yes</div>
            </div>

            <div class="table-row">
                <div class="feature-name">Local Maintenance</div>
                <div class="feature-value">❌ No</div>
                <div class="feature-value">✅ Yes</div>
            </div>
        </div>
    </div>
</section>

<!-- Roadmap -->
<section class="roadmap-section" id="roadmap">
    <div class="container">
        <h2 class="text-center mb-4" style="color: var(--deep-navy); font-size: 2.5rem; font-weight: 700;">
            Scale & Roadmap
        </h2>
        <p class="text-center lead mb-5" style="color: var(--text-light); max-width: 800px; margin: 0 auto;">
            Our vision for protecting farmers across Africa
        </p>

        <div class="roadmap-timeline">
            <!-- Milestone 1 -->
            <div class="milestone">
                <span class="milestone-year">Now</span>
                <h5 style="color: var(--deep-navy);">Pilot Success</h5>
                <p class="text-muted">
                    Successfully deployed in 3 villages with proven results.
                    Building local youth technician networks.
                </p>
            </div>

            <!-- Milestone 2 -->
            <div class="milestone">
                <span class="milestone-year">2025</span>
                <!-- <h5 style="color: var(--deep-navy);">Scale Phase 1</h5> -->
                <p class="text-muted">
                    Deploy to 10,000 farmers across 5 states.
                    Establish regional service centers.
                </p>
            </div>

            <!-- Milestone 3 -->
            <div class="milestone">
                <span class="milestone-year">2026</span>
                <!-- <h5 style="color: var(--deep-navy);">Scale Phase 2</h5> -->
                <p class="text-muted">
                    Reach 500,000 farmers across West Africa.
                    Launch SLiMDAS v2.0 with enhanced features.
                </p>
            </div>

            <!-- Milestone 4 -->
            <div class="milestone">
                <span class="milestone-year">2030</span>
                <h5 style="color: var(--deep-navy);">Pan-African Impact</h5>
                <p class="text-muted">
                    Protect 2 million farmers across Africa.
                    Develop integrated agricultural security ecosystem.
                </p>
            </div>
        </div>

        <!-- Version 2.0 Preview -->
        <div class="row mt-5 pt-5">
            <div class="col-lg-10 mx-auto">
                <div class="bg-light p-5 rounded-4">
                    <h3 class="text-center mb-4" style="color: var(--deep-navy);">
                        <i class="fas fa-rocket me-2 text-warning"></i>
                        Coming Soon: SLiMDAS v2.0
                    </h3>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="text-center p-3">
                                <div class="feature-icon bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 70px; height: 70px;">
                                    <i class="fas fa-broadcast-tower"></i>
                                </div>
                                <h6>Radio-wave Alerts</h6>
                                <small class="text-muted">For GSM-dark areas</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-center p-3">
                                <div class="feature-icon bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 70px; height: 70px;">
                                    <i class="fas fa-battery-full"></i>
                                </div>
                                <h6>Improved Battery</h6>
                                <small class="text-muted">7-day backup power</small>
                            </div>
                        </div>
                        <!-- <div class="col-md-4">
                            <div class="text-center p-3">
                                <div class="feature-icon bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 70px; height: 70px;">
                                    <i class="fas fa-network-wired"></i>
                                </div>
                                <h6>Network Integration</h6>
                                <small class="text-muted">Connected security networks</small>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="product-cta" id="cta">
    <div class="container">
        <h2 class="display-5 fw-bold mb-4">Ready to Protect Your Farmers?</h2>
        <p class="lead mb-5" style="color: rgba(255, 255, 255, 0.9); max-width: 700px; margin: 0 auto;">
            Join us in deploying SLiMDAS+ across rural Africa and help secure
            food systems while creating youth employment opportunities.
        </p>

        <div class="cta-buttons">
            <a href="contact.php?product=slimdas" class="btn btn-light btn-lg px-5">
                <i class="fas fa-handshake me-2"></i>Partner With Us
            </a>
            <a href="contact.php?demo=slimdas" class="btn-demo">
                <i class="fas fa-play-circle me-2"></i>Request Demo
            </a>
            <a href="impact.php" class="btn btn-outline-light btn-lg px-5">
                <i class="fas fa-chart-line me-2"></i>See Full Impact
            </a>
        </div>

        <div class="row mt-5 pt-5">
            <div class="col-md-4">
                <div class="text-center">
                    <div class="display-6 fw-bold mb-2" style="color: var(--slimdas-accent);">10,000</div>
                    <small>Target Farmers (12 Months)</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="display-6 fw-bold mb-2" style="color: var(--slimdas-accent);">500K</div>
                    <small>Target Farmers (2 Years)</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <div class="display-6 fw-bold mb-2" style="color: var(--slimdas-accent);">2M</div>
                    <small>Target Farmers (2030)</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Demo Modal -->
<div class="modal fade" id="demoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">SLiMDAS+ Demo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="ratio ratio-16x9">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                        title="SLiMDAS+ Demonstration"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('commons/footer.php'); ?>
<script>
    // Animation for counting numbers
    $(document).ready(function() {
        const statNumbers = $('.stat-number');

        // Check if element is in viewport
        function isInViewport(element) {
            const rect = element.getBoundingClientRect();
            return (
                rect.top >= 0 &&
                rect.left >= 0 &&
                rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
                rect.right <= (window.innerWidth || document.documentElement.clientWidth)
            );
        }

        // Animate numbers
        function animateNumbers() {
            statNumbers.each(function() {
                if (isInViewport(this) && !$(this).hasClass('animated')) {
                    const $this = $(this);
                    const target = $this.data('count');
                    const currentText = $this.text();

                    // Don't animate if it's a range or percentage
                    if (currentText.includes('-') || currentText.includes('%')) {
                        $this.addClass('animated');
                        return;
                    }

                    const num = parseInt(target);
                    if (!isNaN(num)) {
                        $this.addClass('animating');

                        let current = 0;
                        const increment = Math.ceil(num / 30);
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= num) {
                                current = num;
                                clearInterval(timer);
                                $this.removeClass('animating').addClass('animated');
                            }
                            $this.text(current);
                        }, 50);
                    }
                }
            });
        }

        // Initial check
        animateNumbers();

        // Check on scroll
        $(window).on('scroll', animateNumbers);

        // Testimonial hover effect
        $('.testimonial-card').hover(
            function() {
                $(this).find('.testimonial-avatar').addClass('hover');
            },
            function() {
                $(this).find('.testimonial-avatar').removeClass('hover');
            }
        );


    });

    function loadVideo(element) {
        const videoId = '7JkIp3tTnLU';
        const wrapper = element.parentNode; // Get the video-wrapper

        // Create a new container for the iframe that maintains aspect ratio
        const videoContainer = document.createElement('div');
        videoContainer.style.position = 'relative';
        videoContainer.style.width = '100%';
        videoContainer.style.paddingBottom = '56.25%'; // 16:9 aspect ratio
        videoContainer.style.height = '0';
        videoContainer.style.overflow = 'hidden';
        videoContainer.style.borderRadius = '20px';

        // Create iframe
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1&showinfo=0&controls=1`;
        iframe.title = "SLiMDAS+ Demo - Farm Protection System";
        iframe.frameBorder = "0";
        iframe.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share";
        iframe.allowFullscreen = true;
        iframe.style.position = "absolute";
        iframe.style.top = "0";
        iframe.style.left = "0";
        iframe.style.width = "100%";
        iframe.style.height = "100%";
        iframe.style.borderRadius = "20px";

        // Append iframe to container
        videoContainer.appendChild(iframe);

        // Replace the thumbnail wrapper with the video container
        wrapper.innerHTML = '';
        wrapper.appendChild(videoContainer);
    }

    // Add hover effect CSS
    $('<style>')
        .text(`
        .video-thumbnail-wrapper:hover div[style*="border-radius: 50%"] {
            transform: translate(-50%, -50%) scale(1.1) !important;
            box-shadow: 0 15px 40px rgba(46, 139, 87, 0.5) !important;
        }
        .video-thumbnail-wrapper:hover img {
            filter: brightness(0.9);
        }
    `)
        .appendTo('head');
</script>