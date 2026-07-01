<?php
/**
 * Admin Dashboard Overview
 */
$admin_title = "Dashboard Overview";
require_once '../includes/db.php';
require_once 'includes/header.php';

try {
    // 1. Total Admissions Count
    $total_stmt = $conn->query("SELECT COUNT(*) FROM admissions");
    $total_admissions = $total_stmt->fetchColumn();

    // 2. Dynamic Course Breakdown Split
    $course_stmt = $conn->query("SELECT course, COUNT(*) as count FROM admissions GROUP BY course");
    $courses_distribution = $course_stmt->fetchAll();

    // 3. Recent 5 admissions
    $recent_stmt = $conn->query("SELECT * FROM admissions ORDER BY id DESC LIMIT 5");
    $recent_admissions = $recent_stmt->fetchAll();

} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Dashboard Query Error: ' . $e->getMessage() . '</div>';
    $total_admissions = 0;
    $courses_distribution = [];
    $recent_admissions = [];
}
?>

<!-- Statistics Summary Cards -->
<div class="row g-4 mb-4">
    <!-- Card: Total Admissions -->
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-uppercase text-muted fw-bold mb-1 small">Total Enquiries</h6>
                <h2 class="fw-bold mb-0 text-dark"><?php echo $total_admissions; ?></h2>
            </div>
            <div class="bg-danger text-white rounded p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background: var(--primary-gradient) !important;">
                <i class="fas fa-user-graduate"></i>
            </div>
        </div>
    </div>
    
    <!-- Card: BCA General Specialization -->
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-uppercase text-muted fw-bold mb-1 small">Regular BCA</h6>
                <h2 class="fw-bold mb-0 text-dark">
                    <?php
                    $reg_count = 0;
                    foreach ($courses_distribution as $c) {
                        if (stripos($c['course'], 'general') !== false || stripos($c['course'], 'regular') !== false) {
                            $reg_count += $c['count'];
                        }
                    }
                    echo $reg_count;
                    ?>
                </h2>
            </div>
            <div class="bg-primary text-white rounded p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <i class="fas fa-laptop-code"></i>
            </div>
        </div>
    </div>

    <!-- Card: BCA Cybersecurity & Cloud -->
    <div class="col-md-4">
        <div class="stat-card d-flex align-items-center justify-content-between">
            <div>
                <h6 class="text-uppercase text-muted fw-bold mb-1 small">Tech Specializations</h6>
                <h2 class="fw-bold mb-0 text-dark">
                    <?php
                    $spec_count = 0;
                    foreach ($courses_distribution as $c) {
                        if (stripos($c['course'], 'cyber') !== false || stripos($c['course'], 'cloud') !== false || stripos($c['course'], 'devops') !== false) {
                            $spec_count += $c['count'];
                        }
                    }
                    echo $spec_count;
                    ?>
                </h2>
            </div>
            <div class="bg-success text-white rounded p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <i class="fas fa-shield-alt"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Course Distribution Chart/Table -->
    <div class="col-lg-5">
        <div class="admin-card card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-chart-pie me-2 text-danger"></i>Course Splits</span>
            </div>
            <div class="card-body">
                <?php if (empty($courses_distribution)): ?>
                    <p class="text-muted text-center py-4">No data records submitted yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Course Option</th>
                                    <th class="text-center">Submissions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses_distribution as $row): ?>
                                    <tr>
                                        <td><span class="fw-semibold small text-dark"><?php echo htmlspecialchars($row['course']); ?></span></td>
                                        <td class="text-center"><span class="badge bg-danger rounded-pill px-2.5 py-1.5"><?php echo $row['count']; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Admissions List -->
    <div class="col-lg-7">
        <div class="admin-card card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-history me-2 text-danger"></i>Recent Admissions</span>
                <a href="admissions.php" class="btn btn-outline-danger btn-sm">View All</a>
            </div>
            <div class="card-body">
                <?php if (empty($recent_admissions)): ?>
                    <p class="text-muted text-center py-4">No admissions logged yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Course</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_admissions as $row): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark small"><?php echo htmlspecialchars($row['name']); ?></div>
                                            <div class="text-muted small"><?php echo htmlspecialchars($row['email']); ?></div>
                                        </td>
                                        <td><small class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['course']); ?></small></td>
                                        <td><small class="text-muted"><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Extra Wrapper Footer -->
</main>
</div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
