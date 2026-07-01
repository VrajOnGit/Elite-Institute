<?php
/**
 * Admissions Manager Table
 */
require_once '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check session authorization before generating CSV or executing deletes
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// 1. Export CSV Handler
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    // Clear output buffer to ensure pure CSV stream
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=elite_admissions_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Name', 'Email', 'Phone', 'Course/Subject', 'Message', 'Created At']);
    
    try {
        $stmt_export = $conn->query("SELECT id, name, email, phone, course, message, created_at FROM admissions ORDER BY id DESC");
        while ($row = $stmt_export->fetch(PDO::FETCH_NUM)) {
            fputcsv($output, $row);
        }
    } catch (PDOException $e) {
        fputcsv($output, ['Error generating export: ' . $e->getMessage()]);
    }
    
    fclose($output);
    exit;
}

// 2. Delete Record Handler
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $delete_id = (int)$_GET['id'];
    try {
        $stmt_del = $conn->prepare("DELETE FROM admissions WHERE id = :id");
        $stmt_del->execute([':id' => $delete_id]);
        $_SESSION['msg'] = "Admission record ID #{$delete_id} deleted successfully.";
        $_SESSION['msg_type'] = "success";
    } catch (PDOException $e) {
        $_SESSION['msg'] = "Error deleting record: " . $e->getMessage();
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: admissions.php");
    exit;
}

// 3. Set page titles and load header
$admin_title = "BCA Admissions Manager";
require_once 'includes/header.php';

// Pagination and Filter Configuration
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = trim($_GET['search'] ?? '');
$params = [];

// Base queries
$count_query = "SELECT COUNT(*) FROM admissions";
$select_query = "SELECT * FROM admissions";

if (!empty($search)) {
    $where_clause = " WHERE name LIKE :search OR email LIKE :search OR course LIKE :search OR phone LIKE :search";
    $count_query .= $where_clause;
    $select_query .= $where_clause;
    $params[':search'] = "%{$search}%";
}

$select_query .= " ORDER BY id DESC LIMIT :limit OFFSET :offset";

try {
    // Total matching counts
    $count_stmt = $conn->prepare($count_query);
    $count_stmt->execute($params);
    $total_records = $count_stmt->fetchColumn();
    $total_pages = ceil($total_records / $limit);

    // Fetch matching rows
    $select_stmt = $conn->prepare($select_query);
    foreach ($params as $key => $val) {
        $select_stmt->bindValue($key, $val);
    }
    $select_stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $select_stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $select_stmt->execute();
    $admissions = $select_stmt->fetchAll();

} catch (PDOException $e) {
    echo '<div class="alert alert-danger">Database Query Error: ' . $e->getMessage() . '</div>';
    $admissions = [];
    $total_records = 0;
    $total_pages = 1;
}
?>

<!-- Message Notification -->
<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> alert-dismissible fade show" role="alert">
        <i class="fas <?php echo ($_SESSION['msg_type'] == 'success') ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?> me-2"></i>
        <?php 
        echo $_SESSION['msg']; 
        unset($_SESSION['msg']);
        unset($_SESSION['msg_type']);
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- Control Bar (Search & CSV Download) -->
<div class="admin-card card mb-4">
    <div class="card-body">
        <form action="admissions.php" method="GET" class="row g-3">
            <div class="col-md-6 col-lg-8">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Search by name, email, phone, or course..." value="<?php echo htmlspecialchars($search); ?>">
                    <?php if (!empty($search)): ?>
                        <a href="admissions.php" class="btn btn-outline-secondary">Clear</a>
                    <?php endif; ?>
                    <button class="btn btn-danger" type="submit" style="background: var(--primary-gradient);">Search</button>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 text-md-end">
                <a href="admissions.php?export=csv" class="btn btn-success w-100">
                    <i class="fas fa-file-csv me-2"></i>Export to CSV Spreadsheet
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Admissions Table -->
<div class="admin-card card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="fas fa-user-graduate me-2 text-danger"></i>Admissions Enquiries List (<?php echo $total_records; ?> Total)</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($admissions)): ?>
            <p class="text-muted text-center py-5 mb-0">No admissions logs matching your criteria were found.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="20%">Name Details</th>
                            <th width="15%">Contact Details</th>
                            <th width="20%">Selected Course</th>
                            <th width="20%">Enquiry Message</th>
                            <th width="10%">Submitted</th>
                            <th width="10%" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admissions as $row): ?>
                            <tr>
                                <td><span class="text-muted fw-bold">#<?php echo $row['id']; ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                </td>
                                <td>
                                    <div class="small"><i class="fas fa-envelope text-muted me-1"></i><?php echo htmlspecialchars($row['email']); ?></div>
                                    <div class="small mt-1"><i class="fas fa-phone-alt text-muted me-1"></i><?php echo htmlspecialchars($row['phone']); ?></div>
                                </td>
                                <td><span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-10"><?php echo htmlspecialchars($row['course']); ?></span></td>
                                <td>
                                    <div class="text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($row['message']); ?>">
                                        <?php echo !empty($row['message']) ? htmlspecialchars($row['message']) : '<em class="text-muted small">No message</em>'; ?>
                                    </div>
                                </td>
                                <td><small class="text-muted"><?php echo date('d M Y', strtotime($row['created_at'])); ?></small></td>
                                <td class="text-center">
                                    <!-- View/Delete Actions -->
                                    <button class="btn btn-outline-secondary btn-sm me-1" title="View details" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="admissions.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure you want to delete this enquiry? This action is permanent.');" title="Delete record">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- View Message Modal -->
                            <div class="modal fade" id="viewModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold text-dark">Admissions Enquiry Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <div class="mb-3">
                                                <label class="fw-bold small text-muted">ID</label>
                                                <div class="text-dark">#<?php echo $row['id']; ?></div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="fw-bold small text-muted">Full Name</label>
                                                <div class="text-dark fw-bold"><?php echo htmlspecialchars($row['name']); ?></div>
                                            </div>
                                            <div class="row g-2 mb-3">
                                                <div class="col-sm-6">
                                                    <label class="fw-bold small text-muted">Email</label>
                                                    <div class="text-dark"><?php echo htmlspecialchars($row['email']); ?></div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <label class="fw-bold small text-muted">Phone Number</label>
                                                    <div class="text-dark"><?php echo htmlspecialchars($row['phone']); ?></div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="fw-bold small text-muted">Course Selected</label>
                                                <div><span class="badge bg-danger"><?php echo htmlspecialchars($row['course']); ?></span></div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="fw-bold small text-muted">Message Details</label>
                                                <div class="p-3 bg-light rounded text-dark text-break" style="white-space: pre-wrap;"><?php echo !empty($row['message']) ? htmlspecialchars($row['message']) : '<em>No message supplied.</em>'; ?></div>
                                            </div>
                                            <div class="mb-0">
                                                <label class="fw-bold small text-muted">Date Submitted</label>
                                                <div class="text-dark small"><?php echo date('d F Y, h:i A', strtotime($row['created_at'])); ?></div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-modal="dismiss" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination Controls -->
            <?php if ($total_pages > 1): ?>
                <div class="card-footer bg-white py-3">
                    <nav aria-label="Admissions pagination">
                        <ul class="pagination pagination-sm justify-content-center mb-0">
                            <!-- Prev Link -->
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="admissions.php?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            <!-- Pages Numbers -->
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo ($page === $i) ? 'active' : ''; ?>">
                                    <a class="page-link" href="admissions.php?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            <!-- Next Link -->
                            <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="admissions.php?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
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
