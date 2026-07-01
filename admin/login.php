<?php
/**
 * Admin Login Interface
 */
require_once '../includes/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to dashboard if session exists
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Handle authentication request
if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "Please fill in all details.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM admin_users WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                // Set session variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password credentials.";
            }
        } catch (PDOException $e) {
            $error = "Database Error: Cannot log in. " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | ELITE INSTITUTE</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="min-height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <img src="../assets/images/logo.png" alt="Logo" width="70" height="70" class="mb-3 rounded-circle border border-danger p-1 shadow-sm">
                <h2 class="fw-bold text-dark">ELITE <span class="text-danger">ADMIN</span></h2>
                <p class="text-muted small">Access the Elite Institute administration console</p>
            </div>
            
            <div class="glass-card" style="box-shadow: 0 15px 35px rgba(0,0,0,0.1);">
                <h4 class="fw-bold mb-4 text-center text-dark">Sign In</h4>
                
                <!-- Feedback Error alert -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <small><i class="fas fa-exclamation-circle me-1"></i> <?php echo $error; ?></small>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Admin Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fas fa-user-shield"></i></span>
                            <input type="text" class="form-control" name="username" placeholder="Enter username" required autofocus>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                        </div>
                    </div>
                    
                    <button type="submit" name="login" class="btn btn-elite w-100 py-3">
                        Log In <i class="fas fa-sign-in-alt ms-2"></i>
                    </button>
                </form>
            </div>

            <div class="text-center mt-4">
                <a href="../index.php" class="text-muted text-decoration-none small"><i class="fas fa-arrow-left me-1"></i> Back to Public Website</a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
