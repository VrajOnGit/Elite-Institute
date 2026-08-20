<?php
/**
 * Home Page - ELITE INSTITUTE
 */
$page_title = "Home - Preparing Tech Leaders";
require_once 'includes/db.php';

// Fetch all rankers
try {
    $rankers_stmt = $conn->query("SELECT * FROM rankers ORDER BY rank_order ASC, id DESC");
    $rankers = $rankers_stmt->fetchAll();
} catch (PDOException $e) {
    $rankers = [];
}
$total_rankers = count($rankers);

// Get stats values from settings
$est_year = get_setting('stat_established', '2025');
$mentors_count = get_setting('stat_mentors', '3');
$passing_rate = get_setting('stat_passing_rate', '100%');

// Max SPI
$max_spi = '10/10';
if ($total_rankers > 0) {
    $max_spi = $rankers[0]['spi'];
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Left Content -->
            <div class="col-lg-7">
                <div class="hero-content">

                    <span class="hero-sub">
                        <i class="fas fa-award me-2"></i>
                        Approved by AICTE & Affiliated to GTU
                    </span>

                    <h1 class="hero-title">
                        Build Your Future With
                        <span>Industry-Ready Education</span>
                    </h1>

                    <p class="hero-desc">
                        Join ELITE Institute and gain the skills, mentorship,
                        and practical experience needed to excel in today's
                        competitive technology landscape.
                    </p>

                    <div class="hero-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-check-circle"></i>
                            Industry-Oriented Curriculum
                        </div>

                        <div class="highlight-item">
                            <i class="fas fa-check-circle"></i>
                            Experienced Faculty
                        </div>

                        <div class="highlight-item">
                            <i class="fas fa-check-circle"></i>
                            Modern Learning Infrastructure
                        </div>
                    </div>

                    <div class="hero-buttons">
                        <a href="admission.php" class="btn btn-elite">
                            Apply Now
                        </a>

                        <a href="#" class="btn btn-elite-outline">
                            Download Brochure
                        </a>
                    </div>

                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-5">
                <div class="hero-card">

                    <div class="stat-grid">
 
                        <div class="stat-box">
                            <h3><?php echo $total_rankers; ?></h3>
                            <p>GTU Top Rankers</p>
                        </div>
 
                        <div class="stat-box">
                            <h3><?php echo htmlspecialchars($max_spi); ?></h3>
                            <p>Topper's SPI Score</p>
                        </div>
 
                        <div class="stat-box">
                            <h3>Est. <?php echo htmlspecialchars($est_year); ?></h3>
                            <p>Year Established</p>
                        </div>
 
                        <div class="stat-box">
                            <h3><?php echo htmlspecialchars($mentors_count); ?></h3>
                            <p>Expert Mentors</p>
                        </div>
 
                    </div>

                    <div class="recruiters">
                        <span>Trusted By Recruiters</span>

                        <div class="recruiter-list">
                            TCS • Infosys • Wipro • Accenture • Cognizant
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Why Choose Us</span>
            <h2 class="section-title text-dark">Why Choose ELITE INSTITUTE?</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Expert Faculties</h4>
                    <p class="text-muted mb-0">Experienced and highly qualified professors dedicated to student success
                        and academic mentorship.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Excellent Environment</h4>
                    <p class="text-muted mb-0">Modern air-conditioned classrooms with interactive smart learning boards
                        and advanced aids.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Industry Experience</h4>
                    <p class="text-muted mb-0">Practical, career-focused education designed specifically for high-growth
                        sectors in technology.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BCA Program Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="section-subtitle">Program Overview</span>
                <h2 class="fw-bold mb-3 text-dark">Bachelor of Computer Applications (BCA)</h2>
                <div class="badge bg-danger mb-3 px-3 py-2 fs-6"><i class="fas fa-snowflake me-2"></i>A.C. Class Rooms
                </div>
                <p class="text-muted mb-4">
                    The BCA program prepares students for high-demand careers in software development, web development,
                    cybersecurity, database management, cloud computing, and emerging tech. Our curriculum is tailored
                    to bridge the academic-industry gap.
                </p>
                <a href="courses.php" class="btn btn-elite mb-4">Learn More <i class="fas fa-info-circle ms-2"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <?php
                    $curriculum = [
                        ['icon' => 'fa-code', 'name' => 'Programming Languages', 'desc' => 'C, C++, Java, and Python core coding paradigms.'],
                        ['icon' => 'fa-globe', 'name' => 'Web Development', 'desc' => 'HTML5, CSS3, JavaScript, PHP, and modern frameworks.'],
                        ['icon' => 'fa-database', 'name' => 'Database Management', 'desc' => 'SQL, Relational DB structures, and Query Optimization.'],
                        ['icon' => 'fa-project-diagram', 'name' => 'Software Engineering', 'desc' => 'SDLC models, UML structures, and development methodologies.'],
                        ['icon' => 'fa-network-wired', 'name' => 'Networking', 'desc' => 'Network architecture, routing protocols, and topologies.'],
                        ['icon' => 'fa-shield-alt', 'name' => 'Cyber Security', 'desc' => 'Ethical hacking, threat mitigation, and system safety.'],
                        ['icon' => 'fa-cloud', 'name' => 'Cloud Computing', 'desc' => 'AWS, virtualization, cloud hosting, and storage.']
                    ];
                    foreach ($curriculum as $item):
                        ?>
                        <div class="col-md-6 col-lg-6">
                            <div class="p-4 border rounded h-100 bg-light transition-smooth"
                                style="border-left: 4px solid var(--primary-color) !important;">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas <?php echo $item['icon']; ?> text-danger fs-4 me-3"></i>
                                    <h5 class="fw-bold mb-0 text-dark"><?php echo $item['name']; ?></h5>
                                </div>
                                <p class="text-muted small mb-0"><?php echo $item['desc']; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-trophy stat-icon"></i>
                    <h3 class="counter" data-target="<?php echo $total_rankers; ?>" data-suffix="">0</h3>
                    <p>GTU Top Rankers</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-chalkboard-teacher stat-icon"></i>
                    <h3 class="counter" data-target="<?php echo intval($mentors_count); ?>" data-suffix="">0</h3>
                    <p>Expert Mentors</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-star stat-icon"></i>
                    <h3 class="counter" data-target="<?php echo floatval($max_spi); ?>" data-suffix="<?php 
                        $slash_pos = strpos($max_spi, '/');
                        echo ($slash_pos !== false) ? substr($max_spi, $slash_pos) : '';
                    ?>">0</h3>
                    <p>Topper's Perfect SPI</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <i class="fas fa-chart-line stat-icon"></i>
                    <h3 class="counter" data-target="<?php echo intval($passing_rate); ?>" data-suffix="%">0</h3>
                    <p>GTU Passing Rate</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Toppers Section -->
<section id="toppers" class="section-padding">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Academic Achievements</span>
            <h2 class="section-title text-dark">Our Academic Toppers</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <?php 
            $rank_index = 1;
            foreach ($rankers as $row): 
                $badge_icon = "fa-award";
                $badge_color = "text-light";
                $header_style = "";
                $avatar_style = "";
                
                if ($rank_index == 1) {
                    $badge_icon = "fa-trophy text-warning";
                    $badge_color = "";
                    $header_style = "";
                    $avatar_style = "";
                } elseif ($rank_index == 2) {
                    $badge_icon = "fa-award";
                    $header_style = "background: linear-gradient(135deg, #475569 0%, #1e293b 100%);";
                    $avatar_style = "color: #475569;";
                } elseif ($rank_index == 3) {
                    $badge_icon = "fa-award";
                    $header_style = "background: linear-gradient(135deg, #b45309 0%, #78350f 100%);";
                    $avatar_style = "color: #b45309;";
                } else {
                    $header_style = "background: linear-gradient(135deg, #0d9488 0%, #115e59 100%);";
                    $avatar_style = "color: #0d9488;";
                }
            ?>
                <!-- Topper <?php echo $rank_index; ?> -->
                <div class="col-md-4 col-sm-6">
                    <div class="topper-card">
                        <div class="topper-header" style="<?php echo $header_style; ?>">
                            <span class="topper-badge"><i class="fas <?php echo $badge_icon; ?> me-1 <?php echo $badge_color; ?>"></i><?php echo htmlspecialchars($row['rank_title']); ?></span>
                            <div class="topper-avatar" style="<?php echo $avatar_style; ?>">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                        </div>
                        <div class="topper-body">
                            <h4 class="topper-name text-dark"><?php echo htmlspecialchars($row['name']); ?></h4>
                            <p class="topper-program"><?php echo htmlspecialchars($row['department']); ?></p>
                            <div class="topper-spi">SPI: <?php echo htmlspecialchars($row['spi']); ?></div>
                        </div>
                    </div>
                </div>
            <?php 
                $rank_index++;
            endforeach; 
            ?>
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap gap-3">
            <div class="section-title-container mb-0">
                <span class="section-subtitle">Life at Elite</span>
                <h2 class="section-title text-dark">Events & Gallery</h2>
            </div>
            <a href="gallery.php" class="btn btn-elite">
                <i class="fas fa-images me-2"></i>View All Photos
            </a>
        </div>
        
        <div class="position-relative swiper-gallery-container px-md-4">
            <div class="swiper gallerySwiper pb-5">
                <div class="swiper-wrapper">
                    <?php
                    try {
                        // Fetch all gallery items to show in the carousel
                        $home_gallery_stmt = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
                        $home_gallery = $home_gallery_stmt->fetchAll();
                    } catch (PDOException $e) {
                        $home_gallery = [];
                    }
                    
                    if (empty($home_gallery)):
                    ?>
                        <div class="swiper-slide text-center py-5 text-muted">
                            <div class="mb-3">
                                <i class="fas fa-images fa-3x text-secondary" style="opacity: 0.2;"></i>
                            </div>
                            <p class="mb-0">No photos in the gallery yet.</p>
                        </div>
                    <?php else: 
                        foreach ($home_gallery as $item):
                            $img_src = (strpos($item['image_path'], 'http') === 0) ? $item['image_path'] : $item['image_path'];
                    ?>
                        <div class="swiper-slide">
                            <div class="gallery-card" 
                                 data-bs-toggle="modal" 
                                 data-bs-target="#lightboxModal" 
                                 data-title="<?php echo htmlspecialchars($item['title']); ?>"
                                 data-desc="<?php echo htmlspecialchars($item['description'] ?? ''); ?>"
                                 data-image="<?php echo htmlspecialchars($img_src); ?>"
                                 data-date="<?php echo date('F d, Y', strtotime($item['created_at'])); ?>">
                                <div class="gallery-img-wrapper">
                                    <img src="<?php echo htmlspecialchars($img_src); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" loading="lazy">
                                </div>
                                <div class="gallery-card-body">
                                    <div class="gallery-card-meta mb-2">
                                        <span class="gallery-card-date">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?php echo date('M d, Y', strtotime($item['created_at'])); ?>
                                        </span>
                                    </div>
                                    <h4 class="gallery-card-title"><?php echo htmlspecialchars($item['title']); ?></h4>
                                    <?php if (!empty($item['description'])): ?>
                                        <p class="gallery-card-desc"><?php echo htmlspecialchars($item['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php 
                        endforeach;
                    endif; 
                    ?>
                </div>
                <!-- Swiper Pagination -->
                <div class="swiper-pagination"></div>
            </div>
            <!-- Swiper Navigation Buttons -->
            <div class="swiper-button-prev gallery-swiper-prev"></div>
            <div class="swiper-button-next gallery-swiper-next"></div>
        </div>
    </div>
</section>

<!-- Lightbox Modal Popup for Home Page -->
<div class="modal fade" id="lightboxModal" tabindex="-1" aria-labelledby="lightboxModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <!-- Close Button Overlay -->
            <div class="modal-header border-0 p-0 position-absolute top-0 end-0" style="z-index: 10;">
                <button type="button" class="btn-close btn-close-white p-3 m-2 bg-dark rounded-circle border border-light" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.85;"></button>
            </div>
            
            <div class="modal-body p-0 shadow-lg">
                <div class="d-flex flex-column rounded overflow-hidden">
                    <img id="lightboxImage" src="" alt="" class="modal-gallery-img w-100 img-fluid">
                    <div class="modal-gallery-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 id="lightboxTitle" class="fw-bold mb-0" style="color: var(--primary-color);"></h4>
                            <span id="lightboxDate" class="badge rounded-pill bg-danger py-2 px-3" style="background: var(--primary-gradient) !important;"></span>
                        </div>
                        <p id="lightboxDesc" class="text-muted mb-0 lead fs-6"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lightboxModal = document.getElementById('lightboxModal');
    if (lightboxModal) {
        lightboxModal.addEventListener('show.bs.modal', function(event) {
            const card = event.relatedTarget;
            const title = card.getAttribute('data-title');
            const desc = card.getAttribute('data-desc');
            const img = card.getAttribute('data-image');
            const date = card.getAttribute('data-date');
            
            const modalImg = lightboxModal.querySelector('#lightboxImage');
            const modalTitle = lightboxModal.querySelector('#lightboxTitle');
            const modalDesc = lightboxModal.querySelector('#lightboxDesc');
            const modalDate = lightboxModal.querySelector('#lightboxDate');
            
            modalImg.src = img;
            modalImg.alt = title;
            modalTitle.textContent = title;
            modalDesc.textContent = desc || "Reliving the milestones and highlights of ELITE Institute's events.";
            modalDate.textContent = date;
        });
    }

    // Initialize Swiper for Gallery
    const swiper = new Swiper('.gallerySwiper', {
        slidesPerView: 1,
        spaceBetween: 24,
        grabCursor: true,
        loop: false,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            992: {
                slidesPerView: 3,
            }
        }
    });
});
</script>

<!-- Testimonials Section -->
<section class="section-padding testimonial-section">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Testimonials</span>
            <h2 class="section-title text-dark">What Our Students Say</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="testimonial-card">
                                <p class="testimonial-text">
                                    ELITE INSTITUTE helped me build a strong foundation in technology and achieve
                                    excellent academic performance. The professors are incredibly helpful and guided me
                                    at every step of my coding journey.
                                </p>
                                <div class="testimonial-user">
                                    <div class="user-avatar">PH</div>
                                    <div>
                                        <h5 class="user-name text-dark">Prajapati Henika</h5>
                                        <p class="user-role">BCA Gold Medalist (Class of 2024)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <div class="testimonial-card">
                                <p class="testimonial-text">
                                    The laboratory sessions and project-based learning model at Elite gave me practical
                                    software engineering exposure. The placement cells did a wonderful job preparing me
                                    for the job market.
                                </p>
                                <div class="testimonial-user">
                                    <div class="user-avatar">PD</div>
                                    <div>
                                        <h5 class="user-name text-dark">Panchal Disha</h5>
                                        <p class="user-role">Software Developer at TechCorp (Class of 2024)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button class="btn btn-outline-danger btn-sm rounded-circle" type="button"
                            data-bs-target="#testimonialCarousel" data-bs-slide="prev"
                            style="width: 40px; height: 40px;">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="btn btn-outline-danger btn-sm rounded-circle" type="button"
                            data-bs-target="#testimonialCarousel" data-bs-slide="next"
                            style="width: 40px; height: 40px;">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact-home" class="section-padding bg-white">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Reach Out</span>
            <h2 class="section-title text-dark">Contact Us</h2>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-info-card">
                    <h3 class="fw-bold mb-4 text-dark">ELITE INSTITUTE</h3>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-text">
                            <h5>Address</h5>
                            <p><?php echo htmlspecialchars(get_setting('site_address')); ?></p>
                        </div>
                    </div>
 
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-text">
                            <h5>Phone</h5>
                            <p><?php echo htmlspecialchars(get_setting('site_phone')); ?></p>
                        </div>
                    </div>
 
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-text">
                            <h5>Email</h5>
                            <p><?php echo htmlspecialchars(get_setting('site_email')); ?></p>
                        </div>
                    </div>
 
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h5>Office Hours</h5>
                            <p><?php echo htmlspecialchars(get_setting('site_hours')); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form-container">
                    <h3 class="fw-bold mb-4 text-dark">Send Message</h3>
                    <form action="contact.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_name" placeholder="John Doe"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="contact_email"
                                    placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="contact_phone" placeholder="7041662208"
                                    pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Enter a valid 10-digit number.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subject <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_subject"
                                    placeholder="Admission Query" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="contact_message" rows="4"
                                    placeholder="Your message here..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit_contact" class="btn btn-elite w-100">Send Enquiry
                                    Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Google Map Integration -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="map-container">
                    <iframe
                        src="<?php echo htmlspecialchars(get_setting('map_embed_url')); ?>"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>