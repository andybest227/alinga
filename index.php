<?php include('commons/header.php'); ?>

<div class="container-fluid p-0">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Text Content -->
                <div class="col-lg-6">
                    <span class="badge text-dark mb-3">
                        Women-Led | 100% Youth-Driven | Community-Built
                    </span>

                    <h1 class="fw-bold mt-3">
                        Building Africa’s Future Through Women-Led, Youth-Driven Innovation
                    </h1>

                    <p class="lead mt-3">
                        Alinga Limited is a Nigerian impact company developing practical 
                        technology and social solutions that protect livelihoods, 
                        empower womenn, girls, and people living with disabilities 
                        and strengthen rural communities.
                    </p>

                    <div class="mt-4">
                        <a href="contact.php" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-handshake me-2"></i>Partner With Us
                        </a>
                        <a href="#products" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-cube me-2"></i>Explore Our Products
                        </a>
                    </div>
                </div>

                <!-- Visual / Illustration -->
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <img src="images/building_african_feature.jpeg"
                         class="img-fluid"
                         alt="Women-led youth innovation in Africa"
                         loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK VALUE PROPOSITION -->
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Why Choose Alinga?</h2>
            <p class="section-subtitle">Our unique approach combines lived experience with innovative solutions</p>
            
            <div class="row g-4 mt-4">
                <!-- Column 1 -->
                <div class="col-md-4">
                    <div class="value-card p-5">
                        <div class="value-icon">
                            <i class="fas fa-female fa-2x"></i>
                        </div>
                        <h5>Women-Led Leadership</h5>
                        <p class="text-muted">
                            Solutions designed and led by women with lived experience.
                            Women who understand the challenges because they've lived them.
                        </p>
                    </div>
                </div>

                <!-- Column 2 -->
                <div class="col-md-4">
                    <div class="value-card p-5">
                        <div class="value-icon">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h5>100% Youth-Driven Team</h5>
                        <p class="text-muted">
                            Young Africans building, deploying, and maintaining impact solutions.
                            Creating local jobs and building technical capacity.
                        </p>
                    </div>
                </div>

                <!-- Column 3 -->
                <div class="col-md-4">
                    <div class="value-card p-5">
                        <div class="value-icon">
                            <i class="fas fa-seedling fa-2x"></i>
                        </div>
                        <h5>Built for Rural Africa</h5>
                        <p class="text-muted">
                            Offline, affordable, and locally maintainable products.
                            Designed specifically for low-resource environments.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Snapshot -->
    <section class="about-snapshot">
        <div class="container">
            <div class="snapshot-content">
                <h2>About Alinga Limited</h2>
                <p class="snapshot-highlight">
                    Alinga Limited is a women-led, youth-driven impact company creating 
                    <strong>scalable products</strong>, not charity projects.
                    We design solutions that work in <strong>low-resource environments</strong> 
                    and are <strong>owned by the communities they serve</strong>.
                </p>
                <div class="text-center mt-4">
                    <a href="about.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-book-open me-2"></i>Learn Our Story
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="products-section" id="products">
        <div class="container">
            <h2 class="section-title">Our Impact Products</h2>
            <p class="section-subtitle">Practical solutions solving real problems in African communities</p>
            
            <div class="row g-4 mt-2">
                <!-- SLiMDAS+ Product Card -->
                <div class="col-lg-6">
                    <div class="product-card">
                        <div class="product-badge">AgriTech Security</div>
                        <div class="product-image">
                            <img src="images/atoki.jpeg" alt="SLiMDAS+ Farm Protection System" loading="lazy">
                        </div>
                        <div class="product-content">
                            <h3>SLiMDAS+</h3>
                            <p class="product-subtitle">Smart Land Intrusion Monitoring & Deterrence System</p>
                            <p>Solar-powered farm protection system that detects intrusion and alerts farmers in real time without internet connectivity.</p>
                            <ul class="product-features">
                                <li>No internet required</li>
                                <li>Solar powered operation</li>
                                <li>SMS alerts for feature phones</li>
                                <li>Local installation & maintenance</li>
                            </ul>
                            <a href="slimdas.php" class="product-link">
                                Learn More <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- SheLive Africa Product Card -->
                <div class="col-lg-6">
                    <div class="product-card">
                        <div class="product-badge">Women Empowerment</div>
                        <div class="product-image">
                            <img src="images/shelives.jpeg" alt="SheLive Africa Program" loading="lazy">
                        </div>
                        <div class="product-content">
                            <h3>SheLive Africa</h3>
                            <p class="product-subtitle">Livelihood & Graduation Program for Vulnerable Girls</p>
                            <p>Women-led program equipping girls with income-generating skills, mentorship, and savings tools for sustainable livelihoods.</p>
                            <ul class="product-features">
                                <li>Skills training & starter kits</li>
                                <li>Women mentorship network</li>
                                <li>Savings & reinvestment system</li>
                                <li>Self-replicating model</li>
                            </ul>
                            <a href="shelive.php" class="product-link">
                                Learn More <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Stats -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number text-light">38M+</div>
                        <div class="stat-label">Farmers Needing Protection</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number text-light">100%</div>
                        <div class="stat-label">Youth-Driven Team</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number text-light">50%</div>
                        <div class="stat-label">Reduction in Farm Intrusions</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number text-light">∞</div>
                        <div class="stat-label">Community Impact</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Animation Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate stats counter
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const target = parseInt(stat.textContent);
            if (!isNaN(target)) {
                let current = 0;
                const increment = target / 50;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    stat.textContent = Math.floor(current) + (stat.textContent.includes('%') ? '%' : '+');
                }, 30);
            }
        });

        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);

        // Observe value cards and product cards
        document.querySelectorAll('.value-card, .product-card').forEach(card => {
            observer.observe(card);
        });
    });
</script>

<?php include('commons/footer.php'); ?>