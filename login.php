<?php 
session_start();
include_once 'header.php';
?>

<style>
    .auth-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .auth-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('./imges/img4.png') center center / cover no-repeat;
        opacity: 0.1;
        z-index: 1;
    }
    
    .auth-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 2;
        overflow: hidden;
    }
    
    .auth-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-primary);
        z-index: 3;
    }
    
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-logo {
        width: 80px;
        height: 80px;
        background: var(--gradient-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 2rem;
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
    }
    
    .auth-title {
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
    }
    
    .auth-subtitle {
        color: #64748b;
        font-size: 1rem;
        margin-bottom: 0;
    }
    
    .form-floating {
        margin-bottom: 1.5rem;
    }
    
    .form-control {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        height: 60px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
    }
    
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        background: white;
    }
    
    .form-floating label {
        color: #64748b;
        font-weight: 500;
    }
    
    .btn-login {
        background: var(--gradient-primary);
        border: none;
        border-radius: 12px;
        padding: 1rem 2rem;
        font-weight: 600;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .form-check-input:checked {
        background-color: #6366f1;
        border-color: #6366f1;
    }
    
    .auth-link {
        color: #6366f1;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    
    .auth-link:hover {
        color: #4f46e5;
        text-decoration: underline;
    }
    
    .alert {
        border-radius: 12px;
        border: none;
        margin-bottom: 1.5rem;
    }
    
    .alert-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-left: 4px solid #dc2626;
    }
    
    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        color: #059669;
        border-left: 4px solid #059669;
    }
    
    .floating-shapes {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
    }
    
    .shape {
        position: absolute;
        opacity: 0.1;
        animation: float 6s ease-in-out infinite;
    }
    
    .shape:nth-child(1) {
        top: 10%;
        left: 10%;
        animation-delay: 0s;
    }
    
    .shape:nth-child(2) {
        top: 70%;
        right: 10%;
        animation-delay: 2s;
    }
    
    .shape:nth-child(3) {
        bottom: 10%;
        left: 50%;
        animation-delay: 4s;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(10deg); }
    }
    
    @media (max-width: 768px) {
        .auth-card {
            margin: 1rem;
        }
        
        .auth-title {
            font-size: 1.5rem;
        }
    }
</style>

<!-- Login Section -->
<section class="auth-container">
    <div class="floating-shapes">
        <div class="shape">
            <i class="fas fa-shipping-fast" style="font-size: 3rem; color: #6366f1;"></i>
        </div>
        <div class="shape">
            <i class="fas fa-box" style="font-size: 2.5rem; color: #8b5cf6;"></i>
        </div>
        <div class="shape">
            <i class="fas fa-truck" style="font-size: 3.5rem; color: #ec4899;"></i>
        </div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="auth-card" data-aos="fade-up" data-aos-duration="800">
                    <div class="p-4 p-lg-5">
                        <div class="auth-header">
                            <div class="auth-logo">
                                <i class="fas fa-user-lock"></i>
                            </div>
                            <h2 class="auth-title">Welcome Back!</h2>
                            <p class="auth-subtitle">Sign in to your account to continue</p>
                        </div>
                        
                        <!-- Login Success/Error Messages -->
                        <?php if(isset($_SESSION['login_error'])): ?>
                            <div class="alert alert-danger" data-aos="shake">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['registered']) && $_GET['registered'] == 'success'): ?>
                            <div class="alert alert-success" data-aos="bounce">
                                <i class="fas fa-check-circle me-2"></i>
                                Registration successful! Please login with your credentials.
                            </div>
                        <?php endif; ?>
                        
                        <?php if(isset($_GET['verified']) && $_GET['verified'] == 'success'): ?>
                            <div class="alert alert-success" data-aos="bounce">
                                <i class="fas fa-check-circle me-2"></i>
                                Email verification successful! You can now login to your account.
                            </div>
                        <?php endif; ?>
                        
                        <form id="loginForm" method="post" action="login_process.php">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="loginEmail" name="email" placeholder="Email Address" required>
                                <label for="loginEmail"><i class="fas fa-envelope me-2"></i>Email Address</label>
                            </div>
                            
                            <div class="form-floating">
                                <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Password" required>
                                <label for="loginPassword"><i class="fas fa-lock me-2"></i>Password</label>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                                    <label class="form-check-label" for="rememberMe">
                                        Remember me
                                    </label>
                                </div>
                                <a href="#" class="auth-link">Forgot Password?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-login w-100 text-white mb-4">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                            </button>
                            
                            <div class="text-center">
                                <p class="mb-0">Don't have an account? 
                                    <a href="register.php" class="auth-link">Create Account</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>