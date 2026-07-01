<?php
/**
 * Admission Page - ELITE INSTITUTE
 */
$page_title = "Admissions 2025-26";
require_once 'includes/db.php';

$success_msg = "";
$error_msg = "";

// Handle Admission Form Submission (both from page and popup modal)
if (isset($_POST['submit_admission'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Form Server Validation
    if (empty($name) || empty($email) || empty($phone) || empty($course)) {
        $error_msg = "All required fields (Name, Email, Phone, Course) must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format. Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error_msg = "Invalid phone format. Please enter a valid 10-digit mobile number.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO admissions (name, email, phone, course, message) VALUES (:name, :email, :phone, :course, :message)");
            $stmt->execute([
                ':name' => htmlspecialchars($name),
                ':email' => htmlspecialchars($email),
                ':phone' => htmlspecialchars($phone),
                ':course' => htmlspecialchars($course),
                ':message' => htmlspecialchars($message)
            ]);
            $success_msg = "Congratulations! Your admission enquiry has been submitted. Our counsellor will contact you within 24 hours.";
        } catch (PDOException $e) {
            $error_msg = "Database Error: We could not process your enquiry. " . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Banner Section -->
<section class="section-padding bg-danger text-white text-center" style="background: var(--primary-gradient); padding: 120px 0 60px 0;">
    <div class="container">
        <h1 class="fw-bold">BCA Admissions Open 2025</h1>
        <p class="lead mb-0">Enroll today and embark on your journey towards success.</p>
    </div>
</section>

<!-- Admission Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="row g-5">
            <!-- Eligibility details -->
            <div class="col-lg-5">
                <div class="glass-card mb-4" style="border-left: 5px solid var(--primary-color);">
                    <h3 class="fw-bold text-dark mb-3">Eligibility Criteria</h3>
                    <h5 class="fw-bold text-danger mb-2"><i class="fas fa-graduation-cap me-2"></i>BCA Program Entry</h5>
                    <p class="text-muted mb-0">
                        Candidates must have passed <strong>12th standard (HSC)</strong> in any stream (Science, Commerce, Arts, or equivalent) with English as one of the subjects from a recognized board.
                    </p>
                </div>

                <div class="p-4 rounded border bg-light">
                    <h4 class="fw-bold text-dark mb-3">Admission Process</h4>
                    <ol class="text-muted ps-3 mb-0">
                        <li class="mb-2">Submit the online inquiry form.</li>
                        <li class="mb-2">Our counselor calls you for verification.</li>
                        <li class="mb-2">Visit the Ghodasar campus with necessary documents.</li>
                        <li class="mb-2">Complete registration and start your tech career!</li>
                    </ol>
                </div>
            </div>

            <!-- Online Admission Form -->
            <div class="col-lg-7">
                <div class="contact-form-container">
                    <h3 class="fw-bold mb-3 text-dark">Online Admission Form</h3>
                    <p class="text-muted mb-4 small">Please fill out all details. Fields marked with <span class="text-danger">*</span> are mandatory.</p>

                    <!-- Alert messages -->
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

                    <form action="admission.php" method="POST" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control" name="name" placeholder="John Doe" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email Address <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" placeholder="john@example.com" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Phone Number <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-phone-alt"></i></span>
                                    <input type="tel" class="form-control" name="phone" placeholder="7041662208" pattern="[0-9]{10}" required>
                                    <div class="invalid-feedback">Enter a valid 10-digit number.</div>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Select Specialization Course <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i class="fas fa-book"></i></span>
                                    <select class="form-select" name="course" required>
                                        <option value="" disabled selected>Choose a specialization...</option>
                                        <option value="BCA-General">Bachelor of Computer Applications (BCA) - Regular</option>
                                        <option value="BCA-Cyber">BCA - Specialization in Cyber Security</option>
                                        <option value="BCA-Cloud">BCA - Specialization in Cloud Computing</option>
                                        <option value="BCA-DevOps">BCA - Specialization in Software & Web Development</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Additional Message / Question</label>
                                <textarea class="form-control" name="message" rows="4" placeholder="Enter details about your previous qualifications, marks, or any queries..."></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" name="submit_admission" class="btn btn-elite py-3 w-100 fs-6">
                                    Submit Application Form <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
