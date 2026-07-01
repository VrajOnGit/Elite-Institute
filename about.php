<?php
/**
 * About Page - ELITE INSTITUTE
 */
$page_title = "About Us";
require_once 'includes/header.php';
?>

<!-- Banner Section -->
<section class="section-padding bg-danger text-white text-center" style="background: var(--primary-gradient); padding: 120px 0 60px 0;">
    <div class="container">
        <h1 class="fw-bold">About ELITE INSTITUTE</h1>
        <p class="lead mb-0">Discover our commitment to providing cutting-edge computer application education.</p>
    </div>
</section>

<!-- About Details -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-subtitle">Who We Are</span>
                <h2 class="fw-bold mb-3 text-dark">Preparing Tomorrow's IT Professionals Today</h2>
                <p class="text-muted">
                    Approved by the <strong>All India Council for Technical Education (AICTE)</strong> and affiliated with the prestigious <strong>Gujarat Technological University (GTU)</strong>, ELITE INSTITUTE is a premier center of learning located in Ghodasar, Ahmedabad.
                </p>
                <p class="text-muted">
                    We specialize in the Bachelor of Computer Applications (BCA) program, designed to equip graduates with comprehensive technical skills, a professional mindset, and the critical thinking abilities required in today’s highly-demanding digital job market.
                </p>
                
                <div class="row g-3 mt-2">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-danger me-2 fs-5"></i>
                            <span class="fw-bold">AICTE Approved</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-danger me-2 fs-5"></i>
                            <span class="fw-bold">GTU Affiliated</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-danger me-2 fs-5"></i>
                            <span class="fw-bold">100% Placement Help</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle text-danger me-2 fs-5"></i>
                            <span class="fw-bold">Air-Conditioned Classes</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="p-4 rounded border bg-light">
                    <h3 class="fw-bold text-dark mb-3">Our Core Values</h3>
                    <div class="mb-4">
                        <h5 class="fw-bold text-danger"><i class="fas fa-eye me-2"></i>Our Vision</h5>
                        <p class="text-muted mb-0">To be a leading technology institute that fosters academic excellence, innovation, and ethical leadership to serve the global computing industry.</p>
                    </div>
                    <div>
                        <h5 class="fw-bold text-danger"><i class="fas fa-bullseye me-2"></i>Our Mission</h5>
                        <p class="text-muted mb-0">To deliver top-tier, industry-integrated computer education, encourage students to solve real-world problems, and provide mentorship from experienced faculty members.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Faculty Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Our Mentors</span>
            <h2 class="section-title text-dark">Expert Faculty Members</h2>
            <p class="text-muted">Meet the experienced, highly-qualified educators driving academic success at ELITE INSTITUTE.</p>
        </div>
        
        <div class="row g-4">
            <!-- Faculty 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto bg-danger text-white rounded-circle" style="width: 80px; height: 80px; font-size: 2.2rem;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4 class="fw-bold mb-1 mt-3 text-dark">Dr. Rajesh Sharma</h4>
                    <p class="text-danger small fw-bold">Director & Head of Department</p>
                    <p class="text-muted small">Ph.D. in Computer Science with over 15 years of academic and administrative experience in database security systems.</p>
                </div>
            </div>
            
            <!-- Faculty 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto bg-danger text-white rounded-circle" style="width: 80px; height: 80px; font-size: 2.2rem;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4 class="fw-bold mb-1 mt-3 text-dark">Prof. Priya Patel</h4>
                    <p class="text-danger small fw-bold">Assistant Professor</p>
                    <p class="text-muted small">M.Tech in Information Technology. Core expert in Full Stack Web Technologies, PHP, Javascript, and responsive design systems.</p>
                </div>
            </div>
            
            <!-- Faculty 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="glass-card text-center h-100">
                    <div class="card-icon mx-auto bg-danger text-white rounded-circle" style="width: 80px; height: 80px; font-size: 2.2rem;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h4 class="fw-bold mb-1 mt-3 text-dark">Prof. Amit Shah</h4>
                    <p class="text-danger small fw-bold">Senior Lecturer</p>
                    <p class="text-muted small">MCA with 8+ years of industry training. Specializes in Networking, Linux Administration, and Cyber Security frameworks.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
