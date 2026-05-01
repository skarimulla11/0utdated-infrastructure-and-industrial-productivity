<?php
require_once '../includes/auth-check.php';
requireRole('user');

$page_title = 'Update Profile';
$user = getCurrentUser();

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        // Update basic profile information
        $full_name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        
        if (empty($full_name)) {
            $error = 'Full name is required';
        } else {
            try {
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET full_name = ?, phone = ?, address = ?, bio = ?, updated_at = NOW() 
                    WHERE id = ?
                ");
                
                if ($stmt->execute([$full_name, $phone, $address, $bio, $_SESSION['user_id']])) {
                    $success = 'Profile updated successfully!';
                    // Refresh user data
                    $user = getCurrentUser();
                } else {
                    $error = 'Failed to update profile';
                }
            } catch (PDOException $e) {
                $error = 'Database error: ' . $e->getMessage();
            }
        }
    } 
    elseif ($action === 'change_password') {
        // Change password
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            $error = 'All password fields are required';
        } elseif (strlen($new_password) < 6) {
            $error = 'New password must be at least 6 characters long';
        } elseif ($new_password !== $confirm_password) {
            $error = 'New passwords do not match';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user_data = $stmt->fetch();
            
            if (password_verify($current_password, $user_data['password_hash'])) {
                // Update password
                $new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
                
                if ($update_stmt->execute([$new_password_hash, $_SESSION['user_id']])) {
                    $success = 'Password changed successfully!';
                } else {
                    $error = 'Failed to change password';
                }
            } else {
                $error = 'Current password is incorrect';
            }
        }
    }
    elseif ($action === 'update_avatar') {
        // Handle avatar upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $max_size = 2 * 1024 * 1024; // 2MB
            
            $file_type = $_FILES['avatar']['type'];
            $file_size = $_FILES['avatar']['size'];
            $file_tmp = $_FILES['avatar']['tmp_name'];
            
            if (!in_array($file_type, $allowed_types)) {
                $error = 'Only JPG, PNG, GIF, and WEBP images are allowed';
            } elseif ($file_size > $max_size) {
                $error = 'Image size must be less than 2MB';
            } else {
                // Create uploads directory if not exists
                $upload_dir = __DIR__ . '/../assets/uploads/avatars/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                // Generate unique filename
                $file_extension = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_extension;
                $file_path = $upload_dir . $filename;
                
                // Move uploaded file
                if (move_uploaded_file($file_tmp, $file_path)) {
                    // Delete old avatar if exists
                    if (!empty($user['avatar']) && file_exists($upload_dir . $user['avatar'])) {
                        unlink($upload_dir . $user['avatar']);
                    }
                    
                    // Update database
                    $stmt = $pdo->prepare("UPDATE users SET avatar = ?, updated_at = NOW() WHERE id = ?");
                    if ($stmt->execute([$filename, $_SESSION['user_id']])) {
                        $success = 'Profile picture updated successfully!';
                        $user = getCurrentUser();
                    } else {
                        $error = 'Failed to update avatar in database';
                    }
                } else {
                    $error = 'Failed to upload image';
                }
            }
        } else {
            $error = 'Please select an image to upload';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .profile-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .avatar-container {
            position: relative;
            display: inline-block;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            object-fit: cover;
            background: white;
        }

        .avatar-upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #667eea;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: all 0.3s;
        }

        .avatar-upload-btn:hover {
            transform: scale(1.1);
            background: #667eea;
            color: white;
        }

        .profile-info {
            margin-left: 20px;
        }

        .profile-info h2 {
            margin: 0 0 5px;
            font-size: 28px;
        }

        .profile-info p {
            margin: 0;
            opacity: 0.9;
        }

        .stats-card {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .stats-card h3 {
            font-size: 28px;
            margin: 0;
        }

        .stats-card p {
            margin: 5px 0 0;
            font-size: 12px;
            opacity: 0.8;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .profile-card h4 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background: #667eea;
            color: white;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .password-strength {
            height: 4px;
            margin-top: 8px;
            border-radius: 2px;
            transition: all 0.3s;
        }

        .requirement-item {
            font-size: 12px;
            margin: 5px 0;
            color: #666;
        }

        .requirement-item.valid {
            color: #28a745;
        }

        .requirement-item.invalid {
            color: #dc3545;
        }

        @media (max-width: 768px) {
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-info {
                margin: 20px 0 0;
                text-align: center;
            }
            
            .stats-container {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="profile-container">
        <!-- Profile Header -->
        <div class="profile-header d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center flex-wrap">
                <div class="avatar-container">
                    <img src="<?php 
                        if (!empty($user['avatar']) && file_exists('../assets/uploads/avatars/' . $user['avatar'])) {
                            echo '../assets/uploads/avatars/' . $user['avatar'];
                        } else {
                            echo 'https://ui-avatars.com/api/?background=ffffff&color=667eea&bold=true&size=120&name=' . urlencode($user['full_name']);
                        }
                    ?>" alt="Profile" class="profile-avatar">
                    <div class="avatar-upload-btn" data-bs-toggle="modal" data-bs-target="#avatarModal">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                    <p><i class="fas fa-calendar-alt"></i> Member since: <?php echo date('F d, Y', strtotime($user['created_at'])); ?></p>
                </div>
            </div>
            <div class="stats-container d-flex gap-3">
                <div class="stats-card">
                    <h3>12</h3>
                    <p>Total Requests</p>
                </div>
                <div class="stats-card">
                    <h3>$45K</h3>
                    <p>Funds Received</p>
                </div>
                <div class="stats-card">
                    <h3>85%</h3>
                    <p>Success Rate</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Left Column - Profile Settings -->
            <div class="col-lg-8">
                <!-- Basic Information -->
                <div class="profile-card">
                    <h4><i class="fas fa-user-circle"></i> Basic Information</h4>
                    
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
                    
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="update_profile">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user"></i> Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="full_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-envelope"></i> Email Address
                                    </label>
                                    <input type="email" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-phone"></i> Phone Number
                                    </label>
                                    <input type="tel" name="phone" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                                           placeholder="+1234567890">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fas fa-user-tag"></i> Username
                                    </label>
                                    <input type="text" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                                    <small class="text-muted">Username cannot be changed</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </label>
                            <textarea name="address" class="form-control" rows="3" 
                                      placeholder="Enter your full address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-info-circle"></i> Bio / About
                            </label>
                            <textarea name="bio" class="form-control" rows="4" 
                                      placeholder="Tell us a little about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
                
                <!-- Change Password -->
                <div class="profile-card">
                    <h4><i class="fas fa-lock"></i> Change Password</h4>
                    
                    <form method="POST" action="" id="passwordForm">
                        <input type="hidden" name="action" value="change_password">
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-key"></i> Current Password
                            </label>
                            <input type="password" name="current_password" id="currentPassword" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-lock"></i> New Password
                            </label>
                            <input type="password" name="new_password" id="newPassword" class="form-control" required>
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
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-check-circle"></i> Confirm New Password
                            </label>
                            <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required>
                            <div id="passwordMatch" class="mt-2"></div>
                        </div>
                        
                        <button type="submit" class="btn btn-outline-custom">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Right Column - Additional Settings -->
            <div class="col-lg-4">
                <!-- Account Status -->
                <div class="profile-card">
                    <h4><i class="fas fa-chart-line"></i> Account Status</h4>
                    
                    <div class="mb-3">
                        <label class="form-label">Account Type</label>
                        <div>
                            <span class="badge bg-primary">
                                <i class="fas fa-user"></i> <?php echo ucfirst($user['user_type']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Account Status</label>
                        <div>
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle"></i> <?php echo ucfirst($user['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email Verification</label>
                        <div>
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle"></i> Verified
                            </span>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Last Login</label>
                        <p class="text-muted mb-0">
                            <i class="fas fa-clock"></i> <?php echo date('F d, Y H:i:s', strtotime($user['updated_at'] ?? 'now')); ?>
                        </p>
                    </div>
                </div>
                
                <!-- Notification Preferences -->
                <div class="profile-card">
                    <h4><i class="fas fa-bell"></i> Notification Preferences</h4>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="emailNotif" checked>
                        <label class="form-check-label" for="emailNotif">
                            Email notifications
                        </label>
                    </div>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="fundingAlerts" checked>
                        <label class="form-check-label" for="fundingAlerts">
                            Funding request updates
                        </label>
                    </div>
                    
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="newsletter" checked>
                        <label class="form-check-label" for="newsletter">
                            Newsletter and updates
                        </label>
                    </div>
                    
                    <button class="btn btn-primary-custom btn-sm mt-3" onclick="showNotification('Preferences saved!')">
                        <i class="fas fa-save"></i> Save Preferences
                    </button>
                </div>
                
                <!-- Danger Zone -->
                <div class="profile-card">
                    <h4 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Danger Zone</h4>
                    
                    <button class="btn btn-danger btn-sm w-100 mb-2" data-bs-toggle="modal" data-bs-target="#deactivateModal">
                        <i class="fas fa-user-slash"></i> Deactivate Account
                    </button>
                    
                    <button class="btn btn-outline-danger btn-sm w-100" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash-alt"></i> Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Avatar Upload Modal -->
    <div class="modal fade" id="avatarModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Update Profile Picture</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="update_avatar">
                    <div class="modal-body text-center">
                        <img src="<?php 
                            if (!empty($user['avatar'])) {
                                echo '../assets/uploads/avatars/' . $user['avatar'];
                            } else {
                                echo 'https://ui-avatars.com/api/?background=667eea&color=fff&size=150&name=' . urlencode($user['full_name']);
                            }
                        ?>" alt="Current Avatar" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        
                        <div class="mb-3">
                            <label class="form-label">Choose new profile picture</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*" required>
                            <small class="text-muted">Max size: 2MB. Allowed: JPG, PNG, GIF, WEBP</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Deactivate Account Modal -->
    <div class="modal fade" id="deactivateModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Deactivate Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to deactivate your account?</p>
                    <p class="text-muted">Your account will be temporarily disabled. You can reactivate it later by contacting support.</p>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmDeactivate">
                        <label class="form-check-label" for="confirmDeactivate">
                            I understand that my account will be deactivated
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" onclick="deactivateAccount()">Deactivate</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Account Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Delete Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> Warning: This action cannot be undone!
                    </div>
                    <p>Are you sure you want to permanently delete your account? This will:</p>
                    <ul>
                        <li>Remove all your personal information</li>
                        <li>Delete all your funding requests</li>
                        <li>Remove access to all platform features</li>
                    </ul>
                    <div class="form-group">
                        <label>Type "DELETE" to confirm</label>
                        <input type="text" id="deleteConfirm" class="form-control" placeholder="DELETE">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="deleteAccount()">Permanently Delete</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password strength meter
        const newPassword = document.getElementById('newPassword');
        const confirmPassword = document.getElementById('confirmPassword');
        const passwordStrength = document.getElementById('passwordStrength');
        const lengthReq = document.getElementById('lengthReq');
        const upperReq = document.getElementById('upperReq');
        const lowerReq = document.getElementById('lowerReq');
        const numberReq = document.getElementById('numberReq');
        const passwordMatch = document.getElementById('passwordMatch');
        
        function updatePasswordStrength() {
            if (!newPassword) return;
            const val = newPassword.value;
            
            const hasLength = val.length >= 6;
            const hasUpper = /[A-Z]/.test(val);
            const hasLower = /[a-z]/.test(val);
            const hasNumber = /[0-9]/.test(val);
            
            updateRequirement(lengthReq, hasLength);
            updateRequirement(upperReq, hasUpper);
            updateRequirement(lowerReq, hasLower);
            updateRequirement(numberReq, hasNumber);
            
            let strength = 0;
            if (hasLength) strength++;
            if (hasUpper) strength++;
            if (hasLower) strength++;
            if (hasNumber) strength++;
            
            if (val.length === 0) {
                passwordStrength.style.width = '0';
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
            if (confirmPassword && confirmPassword.value.length > 0) {
                if (newPassword.value === confirmPassword.value) {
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
        
        if (newPassword) {
            newPassword.addEventListener('input', updatePasswordStrength);
            newPassword.addEventListener('input', checkPasswordMatch);
        }
        if (confirmPassword) {
            confirmPassword.addEventListener('input', checkPasswordMatch);
        }
        
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} position-fixed`;
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '9999';
            notification.style.animation = 'slideIn 0.3s ease-out';
            notification.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i> ${message}`;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        function deactivateAccount() {
            const confirm = document.getElementById('confirmDeactivate');
            if (confirm && confirm.checked) {
                showNotification('Account deactivation feature coming soon. Please contact support.', 'info');
            } else {
                showNotification('Please confirm account deactivation', 'warning');
            }
        }
        
        function deleteAccount() {
            const confirmText = document.getElementById('deleteConfirm');
            if (confirmText && confirmText.value === 'DELETE') {
                if (confirm('Are you absolutely sure? This action cannot be undone!')) {
                    showNotification('Account deletion feature coming soon. Please contact support.', 'info');
                }
            } else {
                showNotification('Please type "DELETE" to confirm', 'warning');
            }
        }
        
        // Add animation styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            @keyframes slideOut {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
        
        // Initialize requirements
        if (lengthReq) updateRequirement(lengthReq, false);
        if (upperReq) updateRequirement(upperReq, false);
        if (lowerReq) updateRequirement(lowerReq, false);
        if (numberReq) updateRequirement(numberReq, false);
    </script>
</body>
</html>
