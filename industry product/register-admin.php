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

// Check if admin registration is allowed (you can set this in database config)
// For security, admin registration might be disabled or require a secret key
$admin_registration_key = 'ADMIN_SECRET_KEY_2024'; // Change this to a strong secret key

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate registration key
    $registration_key = $_POST['registration_key'] ?? '';
    
    if ($registration_key !== $admin_registration_key) {
        $error = 'Invalid admin registration key. Please contact system administrator.';
    } else {
        // Get form data
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $admin_level = $_POST['admin_level'] ?? 'moderator';
        
        // Validation
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            $error = 'Please fill in all required fields';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match';
        } else {
            try {
                // Check if username or email already exists
                $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $check_stmt->execute([$username, $email]);
                
                if ($check_stmt->rowCount() > 0) {
                    $error = 'Username or email already exists';
                } else {
                    // Hash password
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert admin user
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password_hash, full_name, phone, user_type, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, 'admin', 'active', NOW())
                    ");
                    
                    if ($stmt->execute([$username, $email, $password_hash, $full_name, $phone])) {
                        $user_id = $pdo->lastInsertId();
                        
                        // Add to admin specific table (if you have one)
                        $admin_stmt = $pdo->prepare("
                            INSERT INTO admin_details (user_id, admin_level, permissions) 
                            VALUES (?, ?, ?)
                        ");
                        $default_permissions = json_encode([
                            'manage_users' => true,
                            'manage_data' => true,
                            'view_reports' => true,
                            'manage_admins' => ($admin_level === 'super_admin')
                        ]);
                        $admin_stmt->execute([$user_id, $admin_level, $default_permissions]);
                        
                        // Log the registration
                        $log_stmt = $pdo->prepare("
                            INSERT INTO activity_logs (user_id, action, details, ip_address) 
                            VALUES (?, 'admin_registration', ?, ?)
                        ");
                        $log_details = "New admin registered: $username ($admin_level)";
                        $log_stmt->execute([$user_id, $log_details, $_SERVER['REMOTE_ADDR']]);
                        
                        $success = 'Admin account created successfully! You can now login.';
                        
                        // Clear form after 2 seconds redirect
                        echo "<script>
                            setTimeout(function() {
                                window.location.href = 'login.php';
                            }, 2000);
                        </script>";
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-container {
            max-width: 500px;
            margin: 50px auto;
            animation: fadeIn 0.5s ease-in;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .card-header h3 {
            margin: 0;
            font-weight: bold;
        }
        .card-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }
        .card-body {
            padding: 30px;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            transition: transform 0.2s;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .input-group-text {
            background: transparent;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .requirements {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
        }
        .requirement-item {
            margin: 3px 0;
        }
        .requirement-item.valid {
            color: #28a745;
        }
        .requirement-item.invalid {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user-shield fa-3x mb-3"></i>
                    <h3>Admin Registration</h3>
                    <p>Create administrator account for platform management</p>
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
                    
                    <form method="POST" id="adminRegisterForm">
                        <!-- Registration Key (Security Feature) -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-key"></i> Admin Registration Key <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input type="password" name="registration_key" class="form-control" 
                                       placeholder="Enter admin registration key" required>
                            </div>
                            <small class="text-muted">Contact system administrator to get the registration key</small>
                        </div>
                        
                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user-circle"></i>
                                </span>
                                <input type="text" name="full_name" class="form-control" 
                                       placeholder="Enter your full name" required
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <!-- Username -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user-tag"></i> Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-at"></i>
                                </span>
                                <input type="text" name="username" class="form-control" 
                                       placeholder="Choose a username" required
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                            </div>
                            <small class="text-muted">Username must be unique and can contain letters, numbers, and underscores</small>
                        </div>
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> Email Address <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" name="email" class="form-control" 
                                       placeholder="admin@example.com" required
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="mb-3">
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
                        
                        <!-- Admin Level -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-layer-group"></i> Admin Level
                            </label>
                            <select name="admin_level" class="form-control">
                                <option value="moderator">Moderator - Limited Access</option>
                                <option value="admin">Admin - Full Access (except admin management)</option>
                                <option value="super_admin">Super Admin - Complete Access</option>
                            </select>
                            <small class="text-muted">Select appropriate access level for this admin</small>
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-key"></i>
                                </span>
                                <input type="password" name="password" id="password" class="form-control" 
                                       placeholder="Create a strong password" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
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
                                <div class="requirement-item" id="numberReq">
                                    <i class="fas fa-circle"></i> At least one number
                                </div>
                            </div>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="mb-4">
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
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="termsCheckbox" required>
                            <label class="form-check-label" for="termsCheckbox">
                                I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a> for administrators
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-register w-100" id="registerBtn">
                            <i class="fas fa-user-shield"></i> Register as Administrator
                        </button>
                        
                        <div class="mt-3 text-center">
                            <a href="login.php" class="text-decoration-none">
                                <i class="fas fa-arrow-left"></i> Back to Login
                            </a>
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
                    <h5 class="modal-title">Administrator Terms and Conditions</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Access and Responsibilities</h6>
                    <p>As an administrator, you will have access to sensitive platform data. You are responsible for maintaining the security and integrity of the platform.</p>
                    
                    <h6>2. Confidentiality</h6>
                    <p>You must keep all user data confidential and use it only for platform administration purposes.</p>
                    
                    <h6>3. Compliance</h6>
                    <p>You must comply with all applicable laws and regulations regarding data protection and privacy.</p>
                    
                    <h6>4. Account Security</h6>
                    <p>You are responsible for maintaining the security of your admin account. Any activity under your account is your responsibility.</p>
                    
                    <h6>5. Termination</h6>
                    <p>The platform reserves the right to terminate admin accounts for violation of these terms or misuse of privileges.</p>
                    
                    <h6>6. Code of Conduct</h6>
                    <p>Admins must act professionally and ethically at all times when using the platform.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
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
        const numberReq = document.getElementById('numberReq');
        const passwordMatch = document.getElementById('passwordMatch');
        
        function updatePasswordStrength() {
            const val = password.value;
            
            // Check requirements
            const hasLength = val.length >= 6;
            const hasUpper = /[A-Z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            
            // Update requirement indicators
            updateRequirement(lengthReq, hasLength);
            updateRequirement(upperReq, hasUpper);
            updateRequirement(numberReq, hasNumber);
            
            // Calculate strength
            let strength = 0;
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasNumber) strength++;
            
            // Update strength bar
            if (val.length === 0) {
                passwordStrength.style.width = '0';
                passwordStrength.style.backgroundColor = '';
            } else if (strength <= 1) {
                passwordStrength.style.width = '33%';
                passwordStrength.style.backgroundColor = '#dc3545';
            } else if (strength === 2) {
                passwordStrength.style.width = '66%';
                passwordStrength.style.backgroundColor = '#ffc107';
            } else {
                passwordStrength.style.width = '100%';
                passwordStrength.style.backgroundColor = '#28a745';
            }
        }
        
        function updateRequirement(element, isValid) {
            if (isValid) {
                element.classList.add('valid');
                element.classList.remove('invalid');
                element.innerHTML = '<i class="fas fa-check-circle"></i> ' + element.textContent.trim();
            } else {
                element.classList.add('invalid');
                element.classList.remove('valid');
                element.innerHTML = '<i class="fas fa-circle"></i> ' + element.textContent.trim();
            }
        }
        
        function checkPasswordMatch() {
            if (confirmPassword.value.length > 0) {
                if (password.value === confirmPassword.value) {
                    passwordMatch.innerHTML = '<div class="text-success"><i class="fas fa-check-circle"></i> Passwords match!</div>';
                    return true;
                } else {
                    passwordMatch.innerHTML = '<div class="text-danger"><i class="fas fa-times-circle"></i> Passwords do not match!</div>';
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
        document.getElementById('adminRegisterForm').addEventListener('submit', function(e) {
            if (!checkPasswordMatch()) {
                e.preventDefault();
                alert('Please make sure passwords match!');
                return false;
            }
            
            if (!document.getElementById('termsCheckbox').checked) {
                e.preventDefault();
                alert('Please agree to the Terms and Conditions!');
                return false;
            }
        });
        
        // Initialize requirements text
        updateRequirement(lengthReq, false);
        updateRequirement(upperReq, false);
        updateRequirement(numberReq, false);
    </script>
</body>
</html>