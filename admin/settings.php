<?php
/**
 * Manage Site Settings
 */
$admin_title = "Manage Site Settings";
require_once '../includes/db.php';
require_once 'includes/header.php';

$success_msg = "";
$error_msg = "";

// Handle Settings Update
if (isset($_POST['save_settings'])) {
    try {
        $conn->beginTransaction();
        
        $stmt = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
        
        // Loop through all post variables that start with setting_
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $setting_key = substr($key, 8); // remove 'setting_' prefix
                $stmt->execute([trim($value), $setting_key]);
            }
        }
        
        $conn->commit();
        $success_msg = "Site settings updated successfully.";
        
        // Reload settings array
        $site_settings = [];
        $settings_stmt = $conn->query("SELECT setting_key, setting_value FROM site_settings");
        while ($row = $settings_stmt->fetch()) {
            $site_settings[$row['setting_key']] = $row['setting_value'];
        }
    } catch (PDOException $e) {
        $conn->rollBack();
        $error_msg = "Error updating settings: " . $e->getMessage();
    }
}

// Fetch all settings organized by category
try {
    $settings_stmt = $conn->query("SELECT * FROM site_settings ORDER BY category, setting_label");
    $all_settings = $settings_stmt->fetchAll();
    
    // Group by category
    $categorized_settings = [];
    foreach ($all_settings as $s) {
        $categorized_settings[$s['category']][] = $s;
    }
} catch (PDOException $e) {
    $error_msg = "Error fetching settings: " . $e->getMessage();
    $categorized_settings = [];
}

$category_titles = [
    'contact' => 'Contact Details',
    'social' => 'Social Media Links',
    'stats' => 'Homepage Stats Counters',
    'general' => 'General Settings & Embeds'
];
?>

<div class="row g-4">
    <div class="col-12">
        <div class="admin-card card">
            <div class="card-header">
                <span class="fw-bold"><i class="fas fa-sliders-h me-2 text-danger"></i>Update Website Settings</span>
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

                <form action="settings.php" method="POST" class="needs-validation" novalidate>
                    <!-- Nav Tabs for Categories -->
                    <ul class="nav nav-pills mb-4" id="settingsTabs" role="tablist">
                        <?php 
                        $is_first = true;
                        foreach ($categorized_settings as $cat => $settings): 
                            $tab_id = $cat . "-tab";
                            $pane_id = $cat . "-pane";
                        ?>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link <?php echo $is_first ? 'active' : ''; ?> me-2" 
                                        id="<?php echo $tab_id; ?>" 
                                        data-bs-toggle="tab" 
                                        data-bs-target="#<?php echo $pane_id; ?>" 
                                        type="button" 
                                        role="tab" 
                                        aria-controls="<?php echo $pane_id; ?>" 
                                        aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>">
                                    <?php echo $category_titles[$cat] ?? ucfirst($cat); ?>
                                </button>
                            </li>
                        <?php 
                            $is_first = false;
                        endforeach; 
                        ?>
                    </ul>

                    <!-- Tab Contents -->
                    <div class="tab-content border p-4 rounded bg-light" id="settingsTabsContent">
                        <?php 
                        $is_first = true;
                        foreach ($categorized_settings as $cat => $settings): 
                            $pane_id = $cat . "-pane";
                        ?>
                            <div class="tab-pane fade <?php echo $is_first ? 'show active' : ''; ?>" 
                                 id="<?php echo $pane_id; ?>" 
                                 role="tabpanel" 
                                 aria-labelledby="<?php echo $cat; ?>-tab" 
                                 tabindex="0">
                                
                                <div class="row g-3">
                                    <?php foreach ($settings as $setting): ?>
                                        <div class="col-12 <?php echo $setting['setting_key'] == 'site_address' || $setting['setting_key'] == 'map_embed_url' ? '' : 'col-md-6'; ?>">
                                            <label class="form-label small fw-bold text-dark"><?php echo htmlspecialchars($setting['setting_label']); ?></label>
                                            
                                            <?php if ($setting['setting_key'] == 'site_address'): ?>
                                                <textarea class="form-control" name="setting_<?php echo $setting['setting_key']; ?>" rows="3" required><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                            <?php elseif ($setting['setting_key'] == 'map_embed_url'): ?>
                                                <textarea class="form-control" name="setting_<?php echo $setting['setting_key']; ?>" rows="3" required><?php echo htmlspecialchars($setting['setting_value']); ?></textarea>
                                                <div class="form-text small">Ensure this is a valid direct URL or direct iframe src URL.</div>
                                            <?php else: ?>
                                                <input type="text" class="form-control" 
                                                       name="setting_<?php echo $setting['setting_key']; ?>" 
                                                       value="<?php echo htmlspecialchars($setting['setting_value']); ?>" required>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php 
                            $is_first = false;
                        endforeach; 
                        ?>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" name="save_settings" class="btn btn-elite px-4 py-2">
                            <i class="fas fa-save me-2"></i>Save All Settings
                        </button>
                    </div>
                </form>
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
