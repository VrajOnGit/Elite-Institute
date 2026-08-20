<?php
/**
 * Manage Gallery Section
 */
$admin_title = "Manage College Gallery";
require_once '../includes/db.php';
require_once 'includes/header.php';

$success_msg = "";
$error_msg = "";

// Handle Delete Request
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    try {
        // Fetch image path first to delete the file
        $stmt_select = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
        $stmt_select->execute([$id]);
        $item = $stmt_select->fetch();
        
        if ($item) {
            $image_path = $item['image_path'];
            
            // Delete DB record
            $stmt_delete = $conn->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt_delete->execute([$id]);
            
            // Delete local file if it exists and is not a remote URL
            if ($image_path && strpos($image_path, 'http') !== 0) {
                $file_to_delete = '../' . $image_path;
                if (file_exists($file_to_delete)) {
                    unlink($file_to_delete);
                }
            }
            
            $success_msg = "Gallery item deleted successfully.";
        } else {
            $error_msg = "Item not found.";
        }
    } catch (PDOException $e) {
        $error_msg = "Error deleting gallery item: " . $e->getMessage();
    }
}

// Handle Add Form submission
if (isset($_POST['save_gallery'])) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($title)) {
        $error_msg = "Event Title is required.";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
        $error_msg = "Please select an image file to upload.";
    } else {
        $file = $_FILES['image'];
        
        // Validation parameters
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $max_size = 5 * 1024 * 1024; // 5 MB
        
        $file_name = $file['name'];
        $file_size = $file['size'];
        $file_tmp = $file['tmp_name'];
        $file_error = $file['error'];
        
        // Extract extension
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        if ($file_error !== UPLOAD_ERR_OK) {
            $error_msg = "File upload failed with error code: " . $file_error;
        } elseif (!in_array($file_ext, $allowed_extensions)) {
            $error_msg = "Invalid file type. Allowed formats: " . implode(', ', $allowed_extensions);
        } elseif ($file_size > $max_size) {
            $error_msg = "File size exceeds the 5MB limit.";
        } else {
            // Upload directory setup
            $upload_dir = '../uploads/gallery/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Create a safe, unique filename
            $safe_name = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", $file_name);
            $target_file = $upload_dir . $safe_name;
            $db_image_path = 'uploads/gallery/' . $safe_name;
            
            if (move_uploaded_file($file_tmp, $target_file)) {
                try {
                    $stmt = $conn->prepare("INSERT INTO gallery (title, description, image_path) VALUES (?, ?, ?)");
                    $stmt->execute([$title, $description, $db_image_path]);
                    $success_msg = "New event photo added to gallery successfully.";
                } catch (PDOException $e) {
                    $error_msg = "Database Error: " . $e->getMessage();
                    // Clean up uploaded file since database insert failed
                    if (file_exists($target_file)) {
                        unlink($target_file);
                    }
                }
            } else {
                $error_msg = "Failed to move uploaded file. Check directory permissions.";
            }
        }
    }
}

// Fetch all gallery items
try {
    $gallery_stmt = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
    $gallery_items = $gallery_stmt->fetchAll();
} catch (PDOException $e) {
    $error_msg = "Error loading gallery: " . $e->getMessage();
    $gallery_items = [];
}
?>

<div class="row g-4">
    <!-- Form Block (Add New Event Photo) -->
    <div class="col-lg-4">
        <div class="admin-card card">
            <div class="card-header">
                <span class="fw-bold">
                    <i class="fas fa-plus-circle me-2 text-danger"></i>Add New Photo
                </span>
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

                <form action="gallery.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Event Title</label>
                        <input type="text" class="form-control" name="title" 
                               placeholder="e.g. Coding Hackathon 2026" required>
                        <div class="invalid-feedback">Event Title is required.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description (Optional)</label>
                        <textarea class="form-control" name="description" rows="3" 
                                  placeholder="Provide some details about the event..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*" required>
                        <div class="form-text small">Accepted formats: JPG, JPEG, PNG, WEBP, GIF. Max file size: 5MB.</div>
                        <div class="invalid-feedback">Please select a valid image file.</div>
                    </div>

                    <button type="submit" name="save_gallery" class="btn btn-elite w-100 mt-2">
                        <i class="fas fa-upload me-2"></i>Upload Photo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Gallery List Block -->
    <div class="col-lg-8">
        <div class="admin-card card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">
                    <i class="fas fa-images me-2 text-danger"></i>Current Gallery Items
                </span>
                <span class="badge bg-secondary"><?php echo count($gallery_items); ?> Items</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($gallery_items)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-image fa-3x mb-3 text-light"></i>
                        <p class="mb-0">No photos uploaded to the gallery yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="15%">Image</th>
                                    <th width="70%">Event Details</th>
                                    <th width="15%" class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($gallery_items as $item): ?>
                                    <tr>
                                        <td>
                                            <?php 
                                            // Handle relative paths vs external URLs
                                            $img_src = (strpos($item['image_path'], 'http') === 0) ? $item['image_path'] : '../' . $item['image_path'];
                                            ?>
                                            <img src="<?php echo htmlspecialchars($img_src); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                                 class="rounded border border-secondary-subtle" 
                                                 style="width: 70px; height: 50px; object-fit: cover;">
                                        </td>
                                        <td>
                                            <h6 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($item['title']); ?></h6>
                                            <?php if (!empty($item['description'])): ?>
                                                <p class="text-muted small mb-1"><?php echo htmlspecialchars(substr($item['description'], 0, 120)) . (strlen($item['description']) > 120 ? '...' : ''); ?></p>
                                            <?php endif; ?>
                                            <span class="text-muted" style="font-size: 0.75rem;">
                                                <i class="far fa-calendar-alt me-1"></i><?php echo date('M d, Y h:i A', strtotime($item['created_at'])); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <a href="gallery.php?action=delete&id=<?php echo $item['id']; ?>" 
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this photo from the gallery? This cannot be undone.');">
                                                <i class="fas fa-trash-alt"></i> Delete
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
