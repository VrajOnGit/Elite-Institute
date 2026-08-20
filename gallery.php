<?php
/**
 * Public Gallery Page - ELITE INSTITUTE
 */
$page_title = "Campus Gallery & Hosted Events";
require_once 'includes/header.php';
require_once 'includes/db.php';

try {
    $gallery_stmt = $conn->query("SELECT * FROM gallery ORDER BY id DESC");
    $gallery_items = $gallery_stmt->fetchAll();
} catch (PDOException $e) {
    $gallery_items = [];
}
?>

<!-- Banner Section -->
<section class="section-padding bg-danger text-white text-center" style="background: var(--primary-gradient); padding: 120px 0 60px 0;">
    <div class="container">
        <h1 class="fw-bold">Campus Events & Gallery</h1>
        <p class="lead mb-0">Step inside our vibrant campus and relive the milestones of technical events and celebrations.</p>
    </div>
</section>

<!-- Gallery Grid Section -->
<section class="section-padding bg-white">
    <div class="container">
        <div class="section-title-container">
            <span class="section-subtitle">Life at Elite</span>
            <h2 class="section-title text-dark">Hosted Events & Campus Moments</h2>
            <p class="text-muted">We combine theoretical foundations with rich campus events, workshops, technical code sprints, and cultural festivals. Click any photo to expand it.</p>
        </div>

        <?php if (empty($gallery_items)): ?>
            <div class="text-center py-5 text-muted">
                <div class="mb-3">
                    <i class="fas fa-images fa-4x text-secondary" style="opacity: 0.2;"></i>
                </div>
                <h4 class="fw-bold">No Photos Uploaded</h4>
                <p>Check back later to see photos of our latest college events!</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($gallery_items as $item): 
                    // Handle relative paths vs external URLs
                    $img_src = (strpos($item['image_path'], 'http') === 0) ? $item['image_path'] : $item['image_path'];
                ?>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="gallery-card" 
                             data-bs-toggle="modal" 
                             data-bs-target="#lightboxModal" 
                             data-title="<?php echo htmlspecialchars($item['title']); ?>"
                             data-desc="<?php echo htmlspecialchars($item['description'] ?? ''); ?>"
                             data-image="<?php echo htmlspecialchars($img_src); ?>"
                             data-date="<?php echo date('F d, Y', strtotime($item['created_at'])); ?>">
                            
                            <div class="gallery-img-wrapper">
                                <img src="<?php echo htmlspecialchars($img_src); ?>" 
                                     alt="<?php echo htmlspecialchars($item['title']); ?>" 
                                     loading="lazy">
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
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal Popup -->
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
            // Card that triggered the modal
            const card = event.relatedTarget;
            
            // Extract info from data-* attributes
            const title = card.getAttribute('data-title');
            const desc = card.getAttribute('data-desc');
            const img = card.getAttribute('data-image');
            const date = card.getAttribute('data-date');
            
            // Select elements in the modal
            const modalImg = lightboxModal.querySelector('#lightboxImage');
            const modalTitle = lightboxModal.querySelector('#lightboxTitle');
            const modalDesc = lightboxModal.querySelector('#lightboxDesc');
            const modalDate = lightboxModal.querySelector('#lightboxDate');
            
            // Load content dynamically
            modalImg.src = img;
            modalImg.alt = title;
            modalTitle.textContent = title;
            modalDesc.textContent = desc || "Reliving the milestones and highlights of ELITE Institute's events.";
            modalDate.textContent = date;
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
