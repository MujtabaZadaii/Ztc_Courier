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
        padding: 2rem 0;
    }
    
    .auth-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('./imges/van.webp') center center / cover no-repeat;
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
        background: var(--gradient-secondary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 2rem;
        box-shadow: 0 10px 30px rgba(236, 72, 153, 0.3);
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
        margin-bottom: 1.2rem;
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
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        background: white;
    }
    
    .form-control:disabled {
        background: rgba(248, 250, 252, 0.5);
        border-color: #e2e8f0;
        opacity: 0.6;
    }
    
    .form-floating label {
        color: #64748b;
        font-weight: 500;
    }
    
    .btn-register {
        background: var(--gradient-secondary);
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
    
    .btn-register:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(236, 72, 153, 0.4);
    }
    
    .btn-register:active {
        transform: translateY(0);
    }
    
    .btn-register:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    
    .auth-link {
        color: #ec4899;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }
    
    .auth-link:hover {
        color: #db2777;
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
    
    .password-rules {
        background: rgba(236, 72, 153, 0.05);
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
        border-left: 4px solid #ec4899;
    }
    
    .password-rules ul {
        margin: 0;
        padding-left: 1.2rem;
    }
    
    .password-rules li {
        margin-bottom: 0.3rem;
        transition: color 0.3s ease;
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
    
    .progress-bar {
        height: 4px;
        border-radius: 2px;
        background: #e2e8f0;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    
    .progress-fill {
        height: 100%;
        background: var(--gradient-secondary);
        width: 0%;
        transition: width 0.3s ease;
        border-radius: 2px;
    }
    
    @media (max-width: 768px) {
        .auth-card {
            margin: 1rem;
        }
        
        .auth-title {
            font-size: 1.5rem;
        }
        
        .form-floating {
            margin-bottom: 1rem;
        }
    }
</style>

<section class="auth-container">
    <div class="floating-shapes">
        <div class="shape">
            <i class="fas fa-user-plus" style="font-size: 3rem; color: #ec4899;"></i>
        </div>
        <div class="shape">
            <i class="fas fa-envelope" style="font-size: 2.5rem; color: #8b5cf6;"></i>
        </div>
        <div class="shape">
            <i class="fas fa-shield-alt" style="font-size: 3.5rem; color: #6366f1;"></i>
        </div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="auth-card" data-aos="fade-up" data-aos-duration="800">
                    <div class="p-4 p-lg-5">
                        <div class="auth-header">
                            <div class="auth-logo">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h2 class="auth-title">Join ZTC Today!</h2>
                            <p class="auth-subtitle">Create your account and start tracking packages</p>
                        </div>

                        <?php if (isset($_SESSION['registration_errors'])): ?>
                            <div class="alert alert-danger" data-aos="shake">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($_SESSION['registration_errors'] as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php unset($_SESSION['registration_errors']); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Progress Bar -->
                        <div class="progress-bar mb-3">
                            <div class="progress-fill" id="progressFill"></div>
                        </div>
                        <p class="text-center small text-muted mb-3">Complete all fields to create your account</p>

                        <form id="registrationForm" method="post" action="register_process.php" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="firstName" name="firstName" placeholder="First Name" required>
                                        <label for="firstName"><i class="fas fa-user me-2"></i>First Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Last Name" required>
                                        <label for="lastName"><i class="fas fa-user me-2"></i>Last Name</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                                <label for="email"><i class="fas fa-envelope me-2"></i>Email Address</label>
                            </div>

                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
                                <label for="phone"><i class="fas fa-phone me-2"></i>Phone Number</label>
                            </div>

                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                                <label for="password"><i class="fas fa-lock me-2"></i>Password</label>
                            </div>

                            <!-- Password Strength Rules -->
                            <div id="passwordRules" class="password-rules d-none">
                                <h6 class="mb-2"><i class="fas fa-shield-alt me-2"></i>Password Requirements:</h6>
                                <ul class="mb-0">
                                    <li id="length" style="color: #dc2626;">✗ At least 8 characters</li>
                                    <li id="uppercase" style="color: #dc2626;">✗ At least one uppercase letter (A-Z)</li>
                                    <li id="lowercase" style="color: #dc2626;">✗ At least one lowercase letter (a-z)</li>
                                    <li id="number" style="color: #dc2626;">✗ At least one number (0-9)</li>
                                    <li id="special" style="color: #dc2626;">✗ At least one special character (!@#$%^&*)</li>
                                </ul>
                            </div>

                            <div class="form-floating">
                                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm Password" required>
                                <label for="confirmPassword"><i class="fas fa-check-circle me-2"></i>Confirm Password</label>
                            </div>

                            <button type="submit" class="btn btn-register w-100 text-white mb-4" disabled id="submitBtn">
                                <i class="fas fa-user-plus me-2"></i>Create My Account
                            </button>

                            <div class="text-center">
                                <p class="mb-0">Already have an account? 
                                    <a href="login.php" class="auth-link">Sign In Here</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Form elements
    const firstName = document.getElementById('firstName');
    const lastName = document.getElementById('lastName');
    const email = document.getElementById('email');
    const phone = document.getElementById('phone');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const submitBtn = document.getElementById('submitBtn');
    const progressFill = document.getElementById('progressFill');

    // Validation functions
    function validateName(name) {
        return /^[A-Za-z]{3,25}$/.test(name);
    }

    function validateEmail(emailVal) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);
    }

    function validatePhone(phoneVal) {
        return /^[0-9]{11}$/.test(phoneVal);
    }

    function validatePassword(pw) {
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(pw);
    }

    // Progress tracking
    function updateProgress() {
        let progress = 0;
        const totalFields = 5;

        if (validateName(firstName.value)) progress++;
        if (validateName(lastName.value)) progress++;
        if (validateEmail(email.value)) progress++;
        if (validatePhone(phone.value)) progress++;
        if (validatePassword(password.value) && confirmPassword.value === password.value) progress++;

        const percentage = (progress / totalFields) * 100;
        progressFill.style.width = percentage + '%';
    }

    // Add success animation to inputs
    function addSuccessAnimation(element) {
        element.style.borderColor = '#10b981';
        element.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
    }

    function removeSuccessAnimation(element) {
        element.style.borderColor = '#e2e8f0';
        element.style.boxShadow = 'none';
    }

    // Check if all fields are valid
    function checkAllFieldsValid() {
        const firstNameValid = validateName(firstName.value);
        const lastNameValid = validateName(lastName.value);
        const emailValid = validateEmail(email.value);
        const phoneValid = validatePhone(phone.value);
        const passwordValid = validatePassword(password.value);
        const confirmPasswordValid = confirmPassword.value === password.value && passwordValid;

        // Enable submit button only if all fields are valid
        submitBtn.disabled = !(firstNameValid && lastNameValid && emailValid && phoneValid && passwordValid && confirmPasswordValid);
    }

    // First Name validation
    firstName.addEventListener('input', function() {
        updateProgress();
        if (validateName(this.value)) {
            addSuccessAnimation(this);
        } else {
            removeSuccessAnimation(this);
        }
        checkAllFieldsValid();
    });

    // Last Name validation
    lastName.addEventListener('input', function() {
        updateProgress();
        if (validateName(this.value)) {
            addSuccessAnimation(this);
        } else {
            removeSuccessAnimation(this);
        }
        checkAllFieldsValid();
    });

    // Email validation
    email.addEventListener('input', function() {
        updateProgress();
        if (validateEmail(this.value)) {
            addSuccessAnimation(this);
        } else {
            removeSuccessAnimation(this);
        }
        checkAllFieldsValid();
    });

    // Phone validation
    phone.addEventListener('input', function() {
        updateProgress();
        if (validatePhone(this.value)) {
            addSuccessAnimation(this);
        } else {
            removeSuccessAnimation(this);
        }
        checkAllFieldsValid();
    });

    // Password validation
    password.addEventListener('focus', function() {
        document.getElementById('passwordRules').classList.remove('d-none');
    });

    password.addEventListener('input', function() {
        const val = this.value;

        const hasLength = val.length >= 8;
        const hasUpper = /[A-Z]/.test(val);
        const hasLower = /[a-z]/.test(val);
        const hasNumber = /[0-9]/.test(val);
        const hasSpecial = /[\W_]/.test(val);

        // Update password rules display
        document.getElementById('length').innerHTML = hasLength ? '✓ At least 8 characters' : '✗ At least 8 characters';
        document.getElementById('length').style.color = hasLength ? '#10b981' : '#dc2626';
        
        document.getElementById('uppercase').innerHTML = hasUpper ? '✓ At least one uppercase letter (A-Z)' : '✗ At least one uppercase letter (A-Z)';
        document.getElementById('uppercase').style.color = hasUpper ? '#10b981' : '#dc2626';
        
        document.getElementById('lowercase').innerHTML = hasLower ? '✓ At least one lowercase letter (a-z)' : '✗ At least one lowercase letter (a-z)';
        document.getElementById('lowercase').style.color = hasLower ? '#10b981' : '#dc2626';
        
        document.getElementById('number').innerHTML = hasNumber ? '✓ At least one number (0-9)' : '✗ At least one number (0-9)';
        document.getElementById('number').style.color = hasNumber ? '#10b981' : '#dc2626';
        
        document.getElementById('special').innerHTML = hasSpecial ? '✓ At least one special character (!@#$%^&*)' : '✗ At least one special character (!@#$%^&*)';
        document.getElementById('special').style.color = hasSpecial ? '#10b981' : '#dc2626';

        updateProgress();

        if (hasLength && hasUpper && hasLower && hasNumber && hasSpecial) {
            addSuccessAnimation(this);
        } else {
            removeSuccessAnimation(this);
        }
        checkAllFieldsValid();
    });

    // Confirm Password validation
    confirmPassword.addEventListener('input', function() {
        updateProgress();
        if (this.value === password.value && validatePassword(password.value)) {
            addSuccessAnimation(this);
        } else {
            this.style.borderColor = '#dc2626';
            this.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.1)';
        }
        checkAllFieldsValid();
    });

    // Form submission with loading state
    document.getElementById('registrationForm').addEventListener('submit', function() {
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
        submitBtn.disabled = true;
    });

    // Remove auto-focus - let user manually focus on fields
</script>

<?php include_once 'footer.php'; ?>