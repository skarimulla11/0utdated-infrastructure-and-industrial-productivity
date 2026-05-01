<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ' . $_SESSION['user_type'] . '/dashboard.php');
    exit();
}

require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $user_type = $_POST['user_type'] ?? 'user';
    $agree_terms = isset($_POST['agree_terms']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!$agree_terms) {
        $error = 'You must agree to the Terms and Conditions';
    } else {
        try {
            // Get MySQLi connection
            $conn = getConnection();
            
            // Check if username or email already exists
            $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $check_stmt->bind_param("ss", $username, $email);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            
            if ($check_result->num_rows > 0) {
                $error = 'Username or email already exists. Please try another one.';
            } else {
                // Hash password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user - note: column name is 'password' not 'password_hash'
                $stmt = $conn->prepare("
                    INSERT INTO users (username, email, password, full_name, phone, address, user_type, status, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())
                ");
                
                $stmt->bind_param("sssssss", $username, $email, $password_hash, $full_name, $phone, $address, $user_type);
                
                if ($stmt->execute()) {
                    $user_id = $conn->insert_id;
                    
                    $success = 'Account created successfully! Redirecting to login...';
                    
                    // Auto redirect after 2 seconds
                    echo "<script>
                        setTimeout(function() {
                            window.location.href = 'login.php';
                        }, 2000);
                    </script>";
                } else {
                    $error = 'Registration failed. Please try again.';
                }
                $stmt->close();
            }
            $check_stmt->close();
            $conn->close();
            
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 50px 0;
        }

        .register-container {
            max-width: 550px;
            margin: 0 auto;
            animation: fadeIn 0.6s ease-in;
        }

        .card {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            border: none;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 35px 30px;
            text-align: center;
        }

        .card-header h3 {
            margin: 0;
            font-weight: bold;
            font-size: 28px;
        }

        .card-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }

        .card-body {
            padding: 35px;
            background: white;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        .form-label i {
            margin-right: 8px;
            color: #667eea;
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #e0e0e0;
            border-right: none;
            padding: 10px 15px;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
            width: 100%;
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 12px 20px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .password-strength {
            height: 4px;
            margin-top: 8px;
            border-radius: 2px;
            transition: all 0.3s;
        }

        .requirements {
            font-size: 12px;
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
        }

        .requirement-item {
            margin: 5px 0;
            font-size: 11px;
            color: #666;
        }

        .requirement-item.valid {
            color: #28a745;
        }

        .requirement-item.invalid {
            color: #dc3545;
        }

        .requirement-item i {
            margin-right: 5px;
            font-size: 10px;
        }

        .btn-toggle-password {
            cursor: pointer;
        }

        .social-register {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            color: #667eea;
            transition: all 0.3s;
            text-decoration: none;
        }

        .social-icon:hover {
            background: #667eea;
            color: white;
            transform: translateY(-3px);
        }

        .checkbox-label {
            margin-left: 8px;
            font-size: 13px;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .register-container {
                margin: 20px;
            }
            
            .card-body {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-plus fa-3x mb-3"></i>
                    <h3>Create Your Account</h3>
                    <p>Join our funding community today</p>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" id="registerForm">
                        <!-- Full Name -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user-circle"></i>
                                </span>
                                <input type="text" name="full_name" class="form-control" 
                                       placeholder="Enter your full name" 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                                       required>
                            </div>
                        </div>
                        
                        <!-- Username -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-tag"></i> Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="text" name="username" class="form-control" 
                                       placeholder="Choose a unique username"
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                                       required>
                            </div>
                            <small class="text-muted">Username can contain letters, numbers, and underscores</small>
                        </div>
                        
                        <!-- Email -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="you@example.com"
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                       required>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-phone"></i> Phone Number
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-phone-alt"></i>
                                </span>
                                <input type="tel" name="phone" class="form-control" 
                                       placeholder="+1234567890"
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <!-- Address -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-location-dot"></i>
                                </span>
                                <textarea name="address" class="form-control" rows="2" 
                                          placeholder="Enter your address"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        
                        <!-- User Type -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user-tag"></i> Account Type <span class="text-danger">*</span>
                            </label>
                            <select name="user_type" class="form-control" required>
                                <option value="user" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'user') ? 'selected' : ''; ?>>
                                    Individual User - Apply for funding
                                </option>
                                <option value="government" <?php echo (isset($_POST['user_type']) && $_POST['user_type'] == 'government') ? 'selected' : ''; ?>>
                                    Government Organization - Provide funding
                                </option>
                            </select>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Individuals can request funding, Government organizations can provide funding
                            </small>
                        </div>
                        
                        <!-- Password -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" name="password" id="password" class="form-control" 
                                       placeholder="Create a strong password" required>
                                <button class="btn btn-outline-secondary btn-toggle-password" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                            <div class="requirements" id="passwordRequirements">
                                <div class="requirement-item" id="lengthReq">
                                    <i class="fas fa-circle"></i> At least 6 characters
                                </div>
                                <div class="requirement-item" id="upperReq">
                                    <i class="fas fa-circle"></i> At least one uppercase letter
                                </div>
                                <div class="requirement-item" id="lowerReq">
                                    <i class="fas fa-circle"></i> At least one lowercase letter
                                </div>
                                <div class="requirement-item" id="numberReq">
                                    <i class="fas fa-circle"></i> At least one number
                                </div>
                            </div>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Confirm Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                                <input type="password" name="confirm_password" id="confirmPassword" class="form-control" 
                                       placeholder="Confirm your password" required>
                            </div>
                            <div id="passwordMatch" class="mt-2"></div>
                        </div>
                        
                        <!-- Terms and Conditions -->
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms" required>
                                <label class="form-check-label checkbox-label" for="agreeTerms">
                                    I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> 
                                    and <a href="#" data-bs-toggle="modal" data-bs-target="#privacyModal">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-register" id="registerBtn">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                        
                        <div class="login-link">
                            Already have an account? <a href="login.php">Login here</a>
                        </div>
                        
                        <div class="social-register">
                            <p>Or register with</p>
                            <div class="social-icons">
                                <a href="#" class="social-icon" onclick="alert('Google registration coming soon!')">
                                    <i class="fab fa-google"></i>
                                </a>
                                <a href="#" class="social-icon" onclick="alert('Facebook registration coming soon!')">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-icon" onclick="alert('Twitter registration coming soon!')">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="social-icon" onclick="alert('GitHub registration coming soon!')">
                                    <i class="fab fa-github"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms and Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Terms and Conditions</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Account Registration</h6>
                    <p>You must provide accurate and complete information when creating your account. You are responsible for maintaining the confidentiality of your account credentials.</p>
                    
                    <h6>2. Use of Platform</h6>
                    <p>Our platform connects individuals seeking funding with government organizations. You agree to use the platform only for legitimate funding purposes.</p>
                    
                    <h6>3. Funding Requests</h6>
                    <p>All funding requests must be genuine and accurate. False or misleading requests may result in account termination.</p>
                    
                    <h6>4. Privacy</h6>
                    <p>Your personal information will be handled according to our Privacy Policy. We protect your data and do not share it without consent.</p>
                    
                    <h6>5. Prohibited Activities</h6>
                    <p>You may not use the platform for illegal activities, fraud, money laundering, or any malicious purposes.</p>
                    
                    <h6>6. Termination</h6>
                    <p>We reserve the right to suspend or terminate accounts that violate these terms or engage in suspicious activities.</p>
                    
                    <h6>7. Changes to Terms</h6>
                    <p>We may update these terms from time to time. Continued use of the platform constitutes acceptance of updated terms.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Accept</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Privacy Policy Modal -->
    <div class="modal fade" id="privacyModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Privacy Policy</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>Information We Collect</h6>
                    <p>We collect personal information including name, email, phone number, address, and account credentials.</p>
                    
                    <h6>How We Use Your Information</h6>
                    <p>Your information is used to verify identity, process funding requests, communicate with you, and improve our services.</p>
                    
                    <h6>Data Protection</h6>
                    <p>We implement security measures including encryption, secure servers, and regular security audits to protect your data.</p>
                    
                    <h6>Data Sharing</h6>
                    <p>We do not sell your personal information. We may share necessary information with government organizations for funding purposes only.</p>
                    
                    <h6>Your Rights</h6>
                    <p>You have the right to access, correct, or delete your personal information. Contact us for such requests.</p>
                    
                    <h6>Cookies</h6>
                    <p>We use cookies to enhance your experience and analyze platform usage.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info text-white" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength meter
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordStrength = document.getElementById('passwordStrength');
        const lengthReq = document.getElementById('lengthReq');
        const upperReq = document.getElementById('upperReq');
        const lowerReq = document.getElementById('lowerReq');
        const numberReq = document.getElementById('numberReq');
        const passwordMatch = document.getElementById('passwordMatch');
        
        function updatePasswordStrength() {
            const val = password.value;
            
            // Check requirements
            const hasLength = val.length >= 6;
            const hasUpper = /[A-Z]/.test(val);
            const hasLower = /[a-z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            
            // Update requirement indicators
            updateRequirement(lengthReq, hasLength);
            updateRequirement(upperReq, hasUpper);
            updateRequirement(lowerReq, hasLower);
            updateRequirement(numberReq, hasNumber);
            
            // Calculate strength (0-4)
            let strength = 0;
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasLower) strength++;
            if (hasNumber) strength++;
            
            // Update strength bar
            if (val.length === 0) {
                passwordStrength.style.width = '0';
                passwordStrength.style.backgroundColor = '';
            } else if (strength <= 1) {
                passwordStrength.style.width = '25%';
                passwordStrength.style.backgroundColor = '#dc3545';
            } else if (strength === 2) {
                passwordStrength.style.width = '50%';
                passwordStrength.style.backgroundColor = '#ffc107';
            } else if (strength === 3) {
                passwordStrength.style.width = '75%';
                passwordStrength.style.backgroundColor = '#17a2b8';
            } else {
                passwordStrength.style.width = '100%';
                passwordStrength.style.backgroundColor = '#28a745';
            }
        }
        
        function updateRequirement(element, isValid) {
            // Get the original text without the icon
            let text = element.textContent.trim();
            text = text.replace(/[✓✗]/g, '').trim();
            
            if (isValid) {
                element.classList.add('valid');
                element.classList.remove('invalid');
                element.innerHTML = '<i class="fas fa-check-circle"></i> ' + text;
            } else {
                element.classList.add('invalid');
                element.classList.remove('valid');
                element.innerHTML = '<i class="fas fa-circle"></i> ' + text;
            }
        }
        
        function checkPasswordMatch() {
            if (confirmPassword.value.length > 0) {
                if (password.value === confirmPassword.value) {
                    passwordMatch.innerHTML = '<div class="text-success" style="font-size: 12px;"><i class="fas fa-check-circle"></i> Passwords match!</div>';
                    return true;
                } else {
                    passwordMatch.innerHTML = '<div class="text-danger" style="font-size: 12px;"><i class="fas fa-times-circle"></i> Passwords do not match!</div>';
                    return false;
                }
            } else {
                passwordMatch.innerHTML = '';
                return false;
            }
        }
        
        password.addEventListener('input', updatePasswordStrength);
        password.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
        
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
        
        // Form validation before submit
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!checkPasswordMatch()) {
                e.preventDefault();
                alert('Please make sure passwords match!');
                return false;
            }
            
            if (!document.getElementById('agreeTerms').checked) {
                e.preventDefault();
                alert('Please agree to the Terms and Conditions and Privacy Policy!');
                return false;
            }
            
            // Check password strength
            const hasLength = password.value.length >= 6;
            const hasUpper = /[A-Z]/.test(password.value);
            const hasLower = /[a-z]/.test(password.value);
            const hasNumber = /[0-9]/.test(password.value);
            
            if (!hasLength || !hasUpper || !hasLower || !hasNumber) {
                e.preventDefault();
                alert('Please create a stronger password that meets all requirements!');
                return false;
            }
        });
        
        // Initialize requirements text
        updateRequirement(lengthReq, false);
        updateRequirement(upperReq, false);
        updateRequirement(lowerReq, false);
        updateRequirement(numberReq, false);
        
        // Username validation (no spaces)
        const usernameInput = document.querySelector('input[name="username"]');
        usernameInput.addEventListener('input', function() {
            this.value = this.value.replace(/\s/g, '');
        });
    </script>
</body>
</html>