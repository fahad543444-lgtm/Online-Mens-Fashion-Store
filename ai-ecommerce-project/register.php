<?php
/**
 * Registration Page
 */
require_once __DIR__ . '/includes/header.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('/');
}

// Handle registration
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/auth.php';
    
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Validation
    if (empty($name)) $error = 'Name is required';
    elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Valid email is required';
    elseif (empty($password)) $error = 'Password is required';
    elseif (strlen($password) < 6) $error = 'Password must be at least 6 characters';
    elseif ($password !== $confirmPassword) $error = 'Passwords do not match';
    else {
        $result = registerUser($name, $email, $password, $phone);
        
        if ($result['success']) {
            redirect('/');
        } else {
            $error = $result['message'];
        }
    }
}

$pageTitle = 'Register';
?>

<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?php echo SITE_URL; ?>/" class="logo">
                    <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
                </a>
                <h1>Create Account</h1>
                <p>Join us for exclusive offers and updates</p>
            </div>
            
            <?php if ($error): ?>
                <div class="auth-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="register.php" id="registerForm">
                <div class="form-group">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" required 
                           placeholder="John Doe"
                           value="<?php echo $_POST['name'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required 
                           placeholder="your@email.com"
                           value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Phone Number (Optional)</label>
                    <input type="tel" name="phone" class="form-control" 
                           placeholder="+1 (555) 123-4567"
                           value="<?php echo $_POST['phone'] ?? ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required 
                           placeholder="Minimum 6 characters"
                           minlength="6">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required 
                           placeholder="Confirm your password">
                </div>
                
                <div class="form-group">
                    <div class="form-checkbox">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">I agree to the <a href="#" style="color: var(--accent-color);">Terms of Service</a> and <a href="#" style="color: var(--accent-color);">Privacy Policy</a></label>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-user-plus"></i> Create Account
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
                Already have an account? <a href="<?php echo SITE_URL; ?>/login.php">Sign in</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
