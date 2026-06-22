<?php
/**
 * Login Page
 */
require_once __DIR__ . '/includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/');
}

// Handle login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/auth.php';
    
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $result = loginUser($email, $password);
        
        if ($result['success']) {
            // Redirect to previous page or home
            $redirect = $_SESSION['redirect_url'] ?? '/';
            unset($_SESSION['redirect_url']);
            
            // Clear POST to prevent resubmission
            $_POST = [];
            
            // Redirect with proper method
            header("Location: " . SITE_URL . $redirect);
            exit();
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Login';
?>

<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?php echo SITE_URL; ?>/" class="logo">
                    <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
                </a>
                <h1>Welcome Back</h1>
                <p>Sign in to your account</p>
            </div>
            
            <?php if ($error): ?>
                <div class="auth-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="login.php" id="loginForm">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required 
                           placeholder="your@email.com"
                           value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required 
                           placeholder="Enter your password">
                </div>
                
                <div class="auth-options">
                    <div class="form-checkbox">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="<?php echo SITE_URL; ?>/forgot-password.php">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <div class="auth-divider">or continue with</div>
            
            <div class="auth-social">
                <button class="auth-social-btn">
                    <i class="fab fa-google"></i> Google
                </button>
                <button class="auth-social-btn">
                    <i class="fab fa-facebook-f"></i> Facebook
                </button>
            </div>
            
            <div class="auth-footer">
                Don't have an account? <a href="<?php echo SITE_URL; ?>/register.php">Create one</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
