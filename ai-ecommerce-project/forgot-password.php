<?php
/**
 * Forgot Password Page
 */
require_once __DIR__ . '/includes/header.php';

$pageTitle = 'Forgot Password';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Please enter your email address';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } else {
        $user = fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
        if ($user) {
            $success = 'If an account exists with this email, you will receive password reset instructions.';
        } else {
            $success = 'If an account exists with this email, you will receive password reset instructions.';
        }
    }
}
?>

<section class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="<?php echo SITE_URL; ?>/" class="logo">
                    <span class="logo-text">MF<span class="logo-accent">STORE</span></span>
                </a>
                <h1>Reset Password</h1>
                <p>Enter your email to receive reset instructions</p>
            </div>
            
            <?php if ($error): ?>
                <div class="auth-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="auth-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" required 
                           placeholder="your@email.com"
                           value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    <i class="fas fa-paper-plane"></i> Send Reset Link
                </button>
            </form>
            
            <div class="auth-footer">
                Remember your password? <a href="<?php echo SITE_URL; ?>/login.php">Sign in</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
