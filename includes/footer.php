<?php
/**
 * Global Footer Component for ELITE INSTITUTE Website
 */
?>
    <!-- Footer Section -->
    <footer class="footer-elite">
        <div class="container">
            <div class="row g-4">
                <!-- Branding and About -->
                <div class="col-lg-4 col-md-6">
                    <a class="footer-brand d-flex align-items-center mb-3 text-decoration-none" href="index.php">
                        <img src="assets/images/logo.png" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
                        <span>ELITE</span>&nbsp;<span class="text-white fw-light">INSTITUTE</span>
                    </a>
                    <p class="mb-4">Spread your wings in the field of technology and build a successful future with industry-oriented education, experienced faculties, and modern learning infrastructure.</p>
                    <div class="footer-socials">
                        <a href="<?php echo htmlspecialchars(get_setting('social_facebook', '#')); ?>" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="<?php echo htmlspecialchars(get_setting('social_twitter', '#')); ?>" class="social-icon" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="<?php echo htmlspecialchars(get_setting('social_instagram', '#')); ?>" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="<?php echo htmlspecialchars(get_setting('social_linkedin', '#')); ?>" class="social-icon" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="courses.php">Courses</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="admission.php">Admission</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <!-- Courses Offered -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="footer-title">BCA Programs</h5>
                    <ul class="footer-links">
                        <li><a href="courses.php">Programming</a></li>
                        <li><a href="courses.php">Web Development</a></li>
                        <li><a href="courses.php">Database Systems</a></li>
                        <li><a href="courses.php">Cyber Security</a></li>
                        <li><a href="courses.php">Cloud Computing</a></li>
                    </ul>
                </div>

                <!-- Newsletter Subscription -->
                <div class="col-lg-4 col-md-6">
                    <h5 class="footer-title">Newsletter</h5>
                    <p class="mb-3">Subscribe to our newsletter for the latest updates, event details, and announcements.</p>
                    <form class="mb-3" action="index.php" method="POST">
                        <div class="input-group">
                            <input type="email" class="form-control" name="newsletter_email" placeholder="Your Email Address" required>
                            <button class="btn btn-elite" type="submit" name="subscribe">Subscribe</button>
                        </div>
                    </form>
                    <?php
                    // Simple Mock Handling for Newsletter Subscription
                    if (isset($_POST['subscribe'])) {
                        echo '<div class="alert alert-success py-2 mt-2" role="alert"><small><i class="fas fa-check-circle"></i> Successfully subscribed to newsletter!</small></div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-12">
                        <p class="mb-0">&copy; 2025 ELITE INSTITUTE. All Rights Reserved. | Approved by AICTE & Affiliated to GTU.</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating Actions -->
    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/<?php echo htmlspecialchars(get_setting('site_whatsapp', '917041662208')); ?>?text=Hello%20Elite%20Institute,%20I'm%20interested%20in%20BCA%20admissions." 
       class="whatsapp-float" 
       target="_blank" 
       rel="noopener noreferrer" 
       title="Contact us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" title="Back to top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <!-- Admission Enquiry Modal Popup (only load on Home page `index.php` or as needed) -->
    <?php if (basename($_SERVER['PHP_SELF']) == 'index.php'): ?>
    <div class="modal fade modal-glass" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="enquiryModalLabel">
                        <i class="fas fa-graduation-cap text-danger me-2"></i>Admission Enquiry Open
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">Fill out the quick enquiry form below and our admissions counsellor will get back to you shortly.</p>
                    
                    <form action="admission.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="source" value="popup">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" class="form-control form-control-sm" name="name" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" class="form-control form-control-sm" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="tel" class="form-control form-control-sm" name="phone" placeholder="7041662208" pattern="[0-9]{10}" required>
                            <div class="invalid-feedback">Please enter a valid 10-digit phone number.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Course Choice</label>
                            <select class="form-select form-select-sm" name="course" required>
                                <option value="" disabled selected>Select Course</option>
                                <option value="BCA">Bachelor of Computer Applications (BCA)</option>
                                <option value="BCA-Cyber">BCA - Specialization in Cyber Security</option>
                                <option value="BCA-Cloud">BCA - Specialization in Cloud Computing</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Message</label>
                            <textarea class="form-control form-control-sm" name="message" rows="3" placeholder="Enter your query here..."></textarea>
                        </div>
                        <button type="submit" name="submit_admission" class="btn btn-elite w-100 mt-2">Submit Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Bootstrap 5 JS Bundle (Includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Swiper JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <!-- Custom Main JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>
