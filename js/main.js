$(document).ready(function() {
    // Mobile Menu Toggle
    const $mobileMenuBtn = $('.mobile-menu-btn');
    const $navMenu = $('.nav-menu');
    const $navbar = $('.navbar');
    const $newsletterButton = $('.btn-newsletter');
    const $newsletterInput = $('.newsletter .form-control');
    
    // Mobile Menu Functions
    if ($mobileMenuBtn.length) {
        $mobileMenuBtn.on('click', function() {
            $navMenu.toggleClass('mobile-visible');
            $navMenu.css('display', $navMenu.hasClass('mobile-visible') ? 'flex' : 'none');
        });
        
        $(document).on('click', function(event) {
            if (!$(event.target).closest('.nav-container').length && $(window).width() <= 768) {
                $navMenu.removeClass('mobile-visible').css('display', 'none');
            }
        });
        
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $navMenu.css('display', 'flex').removeClass('mobile-visible');
            } else {
                $navMenu.css('display', 'none');
            }
        });
    }
    
    // Navbar Scroll Effect
    $(window).on('scroll', function() {
        $navbar.toggleClass('scrolled', $(window).scrollTop() > 50);
    });
    
    // Active Navigation Links
    const currentPage = window.location.pathname.split('/').pop();
    $('.nav-link').each(function() {
        const $link = $(this);
        const linkHref = $link.attr('href');
        
        if (linkHref && linkHref.includes(currentPage) && !$link.hasClass('dropdown-toggle')) {
            $link.addClass('active');
        }
        
        $link.on('click', function() {
            if (!$(this).hasClass('dropdown-toggle')) {
                $('.nav-link').removeClass('active');
                $(this).addClass('active');
            }
        });
    });
    
    // Dropdown Hover Effects
    $('.dropdown-toggle').hover(
        function() {
            $(this).next('.dropdown-menu').addClass('show');
        },
        function() {
            const $dropdownMenu = $(this).next('.dropdown-menu');
            setTimeout(() => {
                if (!$dropdownMenu.is(':hover')) {
                    $dropdownMenu.removeClass('show');
                }
            }, 100);
        }
    );
    
    $('.dropdown-menu').on('mouseleave', function() {
        $(this).removeClass('show');
    });
    
    // Newsletter Form
    if ($newsletterButton.length) {
        $newsletterButton.on('click', function(e) {
            e.preventDefault();
            const email = $newsletterInput.val().trim();
            
            if (email && validateEmail(email)) {
                // Show success
                $newsletterButton.html('<i class="fas fa-check"></i>')
                    .css('background', 'var(--success-green)');
                $newsletterInput.val('Thank you!').prop('disabled', true);
                
                setTimeout(() => {
                    $newsletterButton.html('<i class="fas fa-paper-plane"></i>')
                        .css('background', '');
                    $newsletterInput.val('').prop('disabled', false);
                }, 3000);
            } else {
                $newsletterInput.css('border', '2px solid var(--secondary-coral)');
                setTimeout(() => $newsletterInput.css('border', ''), 2000);
            }
        });
    }
    
    // Social Icons Animation
    $('.social-icon').hover(
        function() {
            $(this).css('transform', 'translateY(-3px) scale(1.1)');
        },
        function() {
            $(this).css('transform', '');
        }
    );
    
    // Scroll Animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    // Timeline Items Animation
    const $timelineItems = $('.timeline-item');
    $timelineItems.each(function() {
        $(this).css({
            'opacity': '0',
            'transform': 'translateY(30px)',
            'transition': 'opacity 0.5s ease, transform 0.5s ease'
        });
    });
    
    const timelineObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    $(entry.target).css({
                        'opacity': '1',
                        'transform': 'translateY(0)'
                    });
                }, index * 200);
            }
        });
    }, observerOptions);
    
    $timelineItems.each((index, element) => timelineObserver.observe(element));
    
    // Value Cards Animation
    const $valueCards = $('.value-card');
    $valueCards.each(function() {
        $(this).css({
            'opacity': '0',
            'transform': 'translateY(20px)',
            'transition': 'opacity 0.5s ease, transform 0.5s ease'
        });
    });
    
    const valueObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    $(entry.target).css({
                        'opacity': '1',
                        'transform': 'translateY(0)'
                    });
                }, index * 100);
            }
        });
    }, { threshold: 0.1 });
    
    $valueCards.each((index, element) => valueObserver.observe(element));
    
    // Stats Counter Animation
    const $statNumbers = $('.stat-number');
    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const $target = $(entry.target);
                const number = $target.text();
                
                if (!number.includes('%') && !number.includes('+') && number !== '∞') {
                    const num = parseInt(number);
                    if (!isNaN(num)) {
                        animateCounter($target, num);
                    }
                }
            }
        });
    }, { threshold: 0.5 });
    
    $statNumbers.each((index, element) => statsObserver.observe(element));
    
    // Smooth Scrolling
    $('a[href^="#"]').on('click', function(e) {
        if ($(this).attr('href') !== '#') {
            e.preventDefault();
            const target = $(this).attr('href');
            
            if ($(target).length) {
                $('html, body').animate({
                    scrollTop: $(target).offset().top - 80
                }, 800);
            }
        }
    });
    
    // Helper Functions
    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function animateCounter($element, targetNumber) {
        let current = 0;
        const increment = targetNumber / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= targetNumber) {
                current = targetNumber;
                clearInterval(timer);
            }
            $element.text(Math.floor(current));
        }, 30);
    }

     // Enhanced Scroll to Top with Progress Indicator
    const $scrollTopBtn = $('.scroll-to-top');
    const $scrollBtn = $('.scroll-btn');
    const $progressCircle = $('.progress-ring__circle');
    const totalHeight = $(document).height() - $(window).height();
    
    // Calculate progress
    function updateScrollProgress() {
        const scrollTop = $(window).scrollTop();
        const scrollPercent = (scrollTop / totalHeight) * 100;
        const offset = 175.929 - (175.929 * scrollPercent) / 100;
        
        $progressCircle.css('stroke-dashoffset', offset);
    }
    
    // Show/hide button with progress
    $(window).on('scroll', function() {
        const scrollTop = $(this).scrollTop();
        
        if (scrollTop > 300) {
            $scrollTopBtn.addClass('visible');
            updateScrollProgress();
            
            if (scrollTop > 500) {
                $scrollBtn.addClass('pulse');
            } else {
                $scrollBtn.removeClass('pulse');
            }
        } else {
            $scrollTopBtn.removeClass('visible');
            $scrollBtn.removeClass('pulse');
        }
    });
    
    // Smooth scroll with easing
    $scrollBtn.on('click', function(e) {
        e.preventDefault();
        
        // Ripple effect
        createRipple(e);
        
        // Smooth scroll with different easing options
        $('html, body').stop().animate({
            scrollTop: 0
        }, 1000, 'easeInOutExpo', function() {
            $scrollBtn.removeClass('pulse');
        });
        
        return false;
    });
    
    // Ripple effect function
    function createRipple(event) {
        const $btn = $(event.currentTarget);
        const btnPos = $btn.offset();
        const x = event.pageX - btnPos.left;
        const y = event.pageY - btnPos.top;
        
        const $ripple = $('<span class="ripple"></span>');
        $ripple.css({
            left: x + 'px',
            top: y + 'px',
            position: 'absolute',
            borderRadius: '50%',
            backgroundColor: 'rgba(255, 255, 255, 0.7)',
            transform: 'scale(0)',
            animation: 'ripple-animation 0.6s linear',
            pointerEvents: 'none'
        });
        
        $btn.append($ripple);
        
        setTimeout(() => {
            $ripple.remove();
        }, 600);
    }
    
    // Add CSS for ripple animation
    $('<style>')
        .text(`
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `)
        .appendTo('head');
    
    // Keyboard navigation
    $(document).on('keydown', function(e) {
        // Home key scrolls to top
        if (e.key === 'Home') {
            e.preventDefault();
            $('html, body').animate({ scrollTop: 0 }, 800);
        }
    });
    
    // Initialize
    updateScrollProgress();


    // Animate stats counter
    function animateStats() {
        $('.stat-number').each(function() {
            const $this = $(this);
            const target = $this.text();
            
            if (target.includes('%') || target.includes('K') || target.includes('M')) {
                return;
            }
            
            const num = parseInt(target);
            if (!isNaN(num) && num > 0) {
                let count = 0;
                const timer = setInterval(() => {
                    count++;
                    $this.text(count);
                    if (count >= num) {
                        clearInterval(timer);
                    }
                }, 30);
            }
        });
    }
      // Animate problem cards
    const problemObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    $(entry.target).addClass('animate__animated animate__fadeInUp');
                    if (index === 0) {
                        animateStats();
                    }
                }, index * 200);
            }
        });
    }, observerOptions);
    
    $('.problem-card').each((i, el) => {
        $(el).addClass('animate__animated');
        problemObserver.observe(el);
    });
    
    // Animate feature cards
    const featureObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    $(entry.target).addClass('animate__animated animate__zoomIn');
                }, index * 100);
            }
        });
    }, observerOptions);
    
    $('.feature-card').each((i, el) => {
        $(el).addClass('animate__animated');
        featureObserver.observe(el);
    });
    
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        if ($(this).attr('href') !== '#') {
            e.preventDefault();
            const target = $(this).attr('href');
            
            if ($(target).length) {
                $('html, body').animate({
                    scrollTop: $(target).offset().top - 80
                }, 800);
            }
        }
    });
    
    // Video demo modal
    $('#watchDemoBtn').on('click', function(e) {
        e.preventDefault();
        $('#demoModal').modal('show');
    });
    
    // Tooltip initialization
    $('[data-bs-toggle="tooltip"]').tooltip();



    // TEAM PAGES
    // Animate team cards on scroll
        const teamObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        $(entry.target).addClass('animate__animated animate__fadeInUp');
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        // Observe team cards
        $('.team-card, .leader-card').each((i, el) => {
            $(el).addClass('animate__animated');
            teamObserver.observe(el);
        });

        // Animate value items
        const valueObserver2 = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        $(entry.target).addClass('animate__animated animate__zoomIn');
                    }, index * 200);
                }
            });
        }, {
            threshold: 0.2
        });

        $('.value-item').each((i, el) => {
            $(el).addClass('animate__animated');
            valueObserver2.observe(el);
        });

        // Animate story icons
        const storyObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        $(entry.target).addClass('animate__animated animate__bounceIn');
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1
        });

        $('.story-icon').each((i, el) => {
            $(el).addClass('animate__animated');
            storyObserver.observe(el);
        });

        // Smooth scrolling
        $('a[href^="#"]').on('click', function(e) {
            if ($(this).attr('href') !== '#') {
                e.preventDefault();
                const target = $(this).attr('href');

                if ($(target).length) {
                    $('html, body').animate({
                        scrollTop: $(target).offset().top - 80
                    }, 800);
                }
            }
        });
});