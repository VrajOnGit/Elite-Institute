<?php
/**
 * Contact Page - ELITE INSTITUTE
 */
$page_title = "Contact Us";
require_once 'includes/db.php';

$success_msg = "";
$error_msg = "";

// Simple POST handler for Contact Message
if (isset($_POST['submit_contact'])) {
    $name = trim($_POST['contact_name'] ?? '');
    $email = trim($_POST['contact_email'] ?? '');
    $phone = trim($_POST['contact_phone'] ?? '');
    $subject = trim($_POST['contact_subject'] ?? '');
    $message = trim($_POST['contact_message'] ?? '');

    if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
        $error_msg = "Please fill out all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error_msg = "Invalid phone format. Please enter a valid 10-digit mobile number.";
    } else {
        // Here we could store this in a separate contact table, but since the database specified 'admissions' 
        // as the only table for storing submissions, we can insert it into the admissions table under a "General Query" course
        // to make sure it doesn't get lost and shows in the admin panel! That is a very smart fallback!
        try {
            $stmt = $conn->prepare("INSERT INTO admissions (name, email, phone, course, message) VALUES (:name, :email, :phone, :course, :message)");
            $stmt->execute([
                ':name' => htmlspecialchars($name),
                ':email' => htmlspecialchars($email),
                ':phone' => htmlspecialchars($phone),
                ':course' => 'Contact Form Query: ' . htmlspecialchars($subject),
                ':message' => htmlspecialchars($message)
            ]);
            $success_msg = "Thank you for reaching out! Your enquiry message has been received successfully.";
        } catch (PDOException $e) {
            $error_msg = "Could not record message. Please try again later.";
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Banner Section -->
<section class="section-padding bg-danger text-white text-center"
    style="background: var(--primary-gradient); padding: 120px 0 60px 0;">
    <div class="container">
        <h1 class="fw-bold">Contact Our Campus</h1>
        <p class="lead mb-0">Get in touch with us for directions, hours, or any information.</p>
    </div>
</section>

<!-- Contact Info & Form -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Left Info Block -->
            <div class="col-lg-5">
                <div class="contact-info-card border-top border-danger border-4">
                    <h3 class="fw-bold mb-4 text-dark text-uppercase">Campus Details</h3>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-text">
                            <h5>Address</h5>
                            <p>B.V.D school campus, Ghanshyamnagar, Canal Road, Ghodasar, Ahmedabad, Gujarat -
                                380050</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-text">
                            <h5>Phone Number</h5>
                            <p>+91 7041662208</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-text">
                            <h5>Email Address</h5>
                            <p>eliteinstitutebca@gmail.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h5>Office Working Hours</h5>
                            <p>8:00 AM to 1:00 PM (Monday to Saturday)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Block -->
            <div class="col-lg-7">
                <div class="contact-form-container">
                    <h3 class="fw-bold mb-3 text-dark">Send Message Enquiry</h3>
                    <p class="text-muted mb-4 small">Our support and admissions desk will respond to your queries as
                        soon as possible.</p>

                    <!-- Feedback Alerts -->
                    <?php if (!empty($success_msg)): ?>
                        <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-check-circle fs-4 me-3"></i>
                            <div><?php echo $success_msg; ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_msg)): ?>
                        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                            <i class="fas fa-exclamation-triangle fs-4 me-3"></i>
                            <div><?php echo $error_msg; ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Your Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_name" placeholder="John Doe"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address <span
                                        class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="contact_email"
                                    placeholder="john@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Contact Number <span
                                        class="text-danger">*</span></label>
                                <input type="tel" class="form-control" name="contact_phone" placeholder="7041662208"
                                    pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Enter a valid 10-digit number.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Subject <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_subject"
                                    placeholder="General Enquiry / Syllabus Questions" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Enquiry Message <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" name="contact_message" rows="5"
                                    placeholder="Write detailed enquiry here..." required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" name="submit_contact" class="btn btn-elite py-3 w-100 fs-6">
                                    Send Message <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Google Maps -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d229.57045385942686!2d72.611605!3d22.9823473!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e85006022bccb%3A0x19bad0261245c599!2sELITE%20INSTITUTE!5e0!3m2!1sen!2sin!4v1781371962498!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>