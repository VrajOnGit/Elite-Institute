<?php
/**
 * Manage Rankers / Toppers
 */
$admin_title = "Manage Academic Toppers";
require_once '../includes/db.php';
require_once 'includes/header.php';

$success_msg = "";
$error_msg = "";

// Handle Delete Request
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        $stmt = $conn->prepare("DELETE FROM rankers WHERE id = ?");
        $stmt->execute([$id]);
        $success_msg = "Ranker deleted successfully.";
    } catch (PDOException $e) {
        $error_msg = "Error deleting ranker: " . $e->getMessage();
    }
}

// Handle Add/Edit Form submission
if (isset($_POST['save_ranker'])) {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $spi = trim($_POST['spi'] ?? '');
    $rank_title = trim($_POST['rank_title'] ?? '');
    $rank_order = isset($_POST['rank_order']) ? intval($_POST['rank_order']) : 1;

    if (empty($name) || empty($department) || empty($spi) || empty($rank_title)) {
        $error_msg = "All fields are required.";
    } else {
        try {
            if ($id > 0) {
                // Update
                $stmt = $conn->prepare("UPDATE rankers SET name = ?, department = ?, spi = ?, rank_title = ?, rank_order = ? WHERE id = ?");
                $stmt->execute([$name, $department, $spi, $rank_title, $rank_order, $id]);
                $success_msg = "Ranker details updated successfully.";
            } else {
                // Insert
                $stmt = $conn->prepare("INSERT INTO rankers (name, department, spi, rank_title, rank_order) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $department, $spi, $rank_title, $rank_order]);
                $success_msg = "New ranker added successfully.";
            }
        } catch (PDOException $e) {
            $error_msg = "Database Error: " . $e->getMessage();
        }
    }
}

// Get editing ranker detail if applicable
$edit_ranker = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $edit_id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM rankers WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_ranker = $stmt->fetch();
}

// Fetch all rankers for listing
try {
    $rankers_stmt = $conn->query("SELECT * FROM rankers ORDER BY rank_order ASC, id DESC");
    $rankers = $rankers_stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Error loading rankers: " . $e->getMessage();
    $rankers = [];
}
?>

<div class="row g-4">
    <!-- Form Block (Add / Edit) -->
    <div class="col-lg-4">
        <div class="admin-card card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">
                    <i class="fas <?php echo $edit_ranker ? 'fa-edit' : 'fa-plus-circle'; ?> me-2 text-danger"></i>
                    <?php echo $edit_ranker ? 'Edit Topper Details' : 'Add New Topper'; ?>
                </span>
                <?php if ($edit_ranker): ?>
                    <a href="rankers.php" class="btn btn-outline-secondary btn-sm">Cancel</a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!empty($success_msg)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-1"></i> <?php echo $success_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error_msg)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-1"></i> <?php echo $error_msg; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="rankers.php" method="POST" class="needs-validation" novalidate>
                    <?php if ($edit_ranker): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_ranker['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" class="form-control" name="name" 
                               placeholder="e.g. Prajapati Henika" 
                               value="<?php echo htmlspecialchars($edit_ranker['name'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Department / Course</label>
                        <input type="text" class="form-control" name="department" 
                               placeholder="e.g. BCA Department" 
                               value="<?php echo htmlspecialchars($edit_ranker['department'] ?? 'BCA Department'); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">SPI Score</label>
                        <input type="text" class="form-control" name="spi" 
                               placeholder="e.g. 10 / 10 or 9.73 / 10" 
                               value="<?php echo htmlspecialchars($edit_ranker['spi'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Rank Title</label>
                        <input type="text" class="form-control" name="rank_title" 
                               placeholder="e.g. GTU Rank 1" 
                               value="<?php echo htmlspecialchars($edit_ranker['rank_title'] ?? ''); ?>" required>
                        <div class="form-text small">Use "GTU Rank 1", "GTU Rank 2", or custom description.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Display Order (Sorting)</label>
                        <input type="number" class="form-control" name="rank_order" min="1" max="100"
                               value="<?php echo intval($edit_ranker['rank_order'] ?? 1); ?>" required>
                        <div class="form-text small">Lower numbers will be displayed first. (e.g. Rank 1 gets Order 1).</div>
                    </div>

                    <button type="submit" name="save_ranker" class="btn btn-elite w-100 mt-2">
                        <i class="fas fa-save me-2"></i><?php echo $edit_ranker ? 'Update Topper' : 'Save Topper'; ?>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- List Block -->
    <div class="col-lg-8">
        <div class="admin-card card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="fas fa-list me-2 text-danger"></i>Academic Toppers List</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($rankers)): ?>
                    <p class="text-muted text-center py-5 mb-0">No topper records found. Create one using the form.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;" class="text-center">Order</th>
                                    <th>Rank / Topper</th>
                                    <th>Program / SPI</th>
                                    <th style="width: 150px;" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rankers as $row): ?>
                                    <tr>
                                        <td class="text-center fw-bold text-danger"><?php echo $row['rank_order']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-danger text-white rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                                    <i class="fas fa-user-graduate"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                                    <span class="badge bg-light text-dark border small mt-0.5"><?php echo htmlspecialchars($row['rank_title']); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold small text-dark"><?php echo htmlspecialchars($row['department']); ?></div>
                                            <div class="text-danger small fw-bold">SPI: <?php echo htmlspecialchars($row['spi']); ?></div>
                                        </td>
                                        <td class="text-center">
                                            <a href="rankers.php?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <a href="rankers.php?action=delete&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" 
                                               onclick="return confirm('Are you sure you want to delete this ranker record?');" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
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
