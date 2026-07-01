/* Custom JavaScript for ELITE INSTITUTE Website */
document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        window.addEventListener('load', function() {
            preloader.style.opacity = '0';
            setTimeout(function() {
                preloader.style.display = 'none';
            }, 500);
        });
    }

    // 2. Sticky Header Navbar Background change on scroll
    const navbar = document.querySelector('.navbar-elite');
    if (navbar) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-sm');
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            } else {
                navbar.classList.remove('shadow-sm');
                navbar.style.background = 'rgba(255, 255, 255, 0.85)';
            }
        });
    }

    // 3. Animated Counter for Statistics
    const statsSection = document.querySelector('.stats-section');
    let animated = false;
    
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            let count = 0;
            const speed = 2000 / target; // adjust speed of animation
            
            const updateCount = setInterval(() => {
                count += Math.ceil(target / 100);
                if (count >= target) {
                    counter.innerText = target + (counter.getAttribute('data-suffix') || '');
                    clearInterval(updateCount);
                } else {
                    counter.innerText = count;
                }
            }, 15);
        });
    }

    if (statsSection) {
        window.addEventListener('scroll', function() {
            const pos = statsSection.getBoundingClientRect().top;
            const screenHeight = window.innerHeight;
            if (pos < screenHeight && !animated) {
                animateCounters();
                animated = true;
            }
        });
        
        // Trigger if already in view
        const pos = statsSection.getBoundingClientRect().top;
        if (pos < window.innerHeight && !animated) {
            animateCounters();
            animated = true;
        }
    }

    // 4. Floating Back-to-Top Button
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 400) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        });

        backToTop.addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // 5. Admission Enquiry Popup Modal (storing session state)
    const enquiryModalEl = document.getElementById('enquiryModal');
    if (enquiryModalEl) {
        const enquiryModal = new bootstrap.Modal(enquiryModalEl);
        
        // Show after 5 seconds if not shown in current session
        if (!sessionStorage.getItem('enquiryPopupShown')) {
            setTimeout(function() {
                enquiryModal.show();
                sessionStorage.setItem('enquiryPopupShown', 'true');
            }, 5000);
        }
    }

    // 6. Contact and Admission Form Validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // 7. Testimonials Slider (Bootstrap Carousel custom settings)
    const testimonialCarousel = document.querySelector('#testimonialCarousel');
    if (testimonialCarousel) {
        new bootstrap.Carousel(testimonialCarousel, {
            interval: 5000,
            ride: 'carousel',
            pause: 'hover'
        });
    }
});
