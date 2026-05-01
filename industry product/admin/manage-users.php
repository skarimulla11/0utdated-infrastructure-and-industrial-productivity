<?php
require_once '../includes/auth-check.php';
requireRole('admin');

$page_title = 'Manage Users';
$admin = getCurrentUser();

// Handle user actions
$action_msg = '';
$action_error = '';

// Add/Edit User
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_user'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $full_name = trim($_POST['full_name']);
        $user_type = $_POST['user_type'];
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        
        if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
            $action_error = 'Please fill in all required fields';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $action_error = 'Please enter a valid email address';
        } elseif (strlen($password) < 6) {
            $action_error = 'Password must be at least 6 characters';
        } else {
            try {
                $check_stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $check_stmt->execute([$username, $email]);
                
                if ($check_stmt->rowCount() > 0) {
                    $action_error = 'Username or email already exists';
                } else {
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password_hash, full_name, user_type, phone, address, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, 'active', NOW())
                    ");
                    
                    if ($stmt->execute([$username, $email, $password_hash, $full_name, $user_type, $phone, $address])) {
                        $action_msg = "User '$username' added successfully!";
                        
                        // Log activity
                        $log_stmt = $pdo->prepare("
                            INSERT INTO activity_logs (user_id, action, details, ip_address) 
                            VALUES (?, 'create_user', ?, ?)
                        ");
                        $log_stmt->execute([$_SESSION['user_id'], "Added new user: $username ($user_type)", $_SERVER['REMOTE_ADDR']]);
                    } else {
                        $action_error = 'Failed to add user';
                    }
                }
            } catch (PDOException $e) {
                $action_error = 'Database error: ' . $e->getMessage();
            }
        }
    }
    
    elseif (isset($_POST['edit_user'])) {
        $user_id = intval($_POST['user_id']);
        $full_name = trim($_POST['full_name']);
        $phone = trim($_POST['phone']);
        $address = trim($_POST['address']);
        $user_type = $_POST['user_type'];
        $status = $_POST['status'];
        
        try {
            $stmt = $pdo->prepare("
                UPDATE users 
                SET full_name = ?, phone = ?, address = ?, user_type = ?, status = ?, updated_at = NOW()
                WHERE id = ? AND id != ? 
            ");
            
            if ($stmt->execute([$full_name, $phone, $address, $user_type, $status, $user_id, $_SESSION['user_id']])) {
                $action_msg = "User updated successfully!";
                
                $log_stmt = $pdo->prepare("
                    INSERT INTO activity_logs (user_id, action, details, ip_address) 
                    VALUES (?, 'update_user', ?, ?)
                ");
                $log_stmt->execute([$_SESSION['user_id'], "Updated user ID: $user_id", $_SERVER['REMOTE_ADDR']]);
            } else {
                $action_error = 'Failed to update user';
            }
        } catch (PDOException $e) {
            $action_error = 'Database error: ' . $e->getMessage();
        }
    }
    
    elseif (isset($_POST['reset_password'])) {
        $user_id = intval($_POST['user_id']);
        $new_password = $_POST['new_password'];
        
        if (strlen($new_password) < 6) {
            $action_error = 'Password must be at least 6 characters';
        } else {
            try {
                $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
                
                if ($stmt->execute([$password_hash, $user_id])) {
                    $action_msg = "Password reset successfully!";
                    
                    $log_stmt = $pdo->prepare("
                        INSERT INTO activity_logs (user_id, action, details, ip_address) 
                        VALUES (?, 'reset_password', ?, ?)
                    ");
                    $log_stmt->execute([$_SESSION['user_id'], "Reset password for user ID: $user_id", $_SERVER['REMOTE_ADDR']]);
                } else {
                    $action_error = 'Failed to reset password';
                }
            } catch (PDOException $e) {
                $action_error = 'Database error: ' . $e->getMessage();
            }
        }
    }
}

// Handle Delete User
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $user_id = intval($_GET['delete']);
    
    if ($user_id == $_SESSION['user_id']) {
        $action_error = "You cannot delete your own account!";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            if ($stmt->execute([$user_id])) {
                $action_msg = "User deleted successfully!";
                
                $log_stmt = $pdo->prepare("
                    INSERT INTO activity_logs (user_id, action, details, ip_address) 
                    VALUES (?, 'delete_user', ?, ?)
                ");
                $log_stmt->execute([$_SESSION['user_id'], "Deleted user ID: $user_id", $_SERVER['REMOTE_ADDR']]);
            } else {
                $action_error = 'Failed to delete user';
            }
        } catch (PDOException $e) {
            $action_error = 'Cannot delete user with existing records';
        }
    }
}

// Get filter parameters
$search = $_GET['search'] ?? '';
$user_type = $_GET['user_type'] ?? '';
$status_filter = $_GET['status'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'created_at';
$sort_order = $_GET['sort_order'] ?? 'DESC';

// Build query
$query = "SELECT * FROM users WHERE id != ?";
$params = [$_SESSION['user_id']];

if (!empty($search)) {
    $query .= " AND (username LIKE ? OR full_name LIKE ? OR email LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
}

if (!empty($user_type)) {
    $query .= " AND user_type = ?";
    $params[] = $user_type;
}

if (!empty($status_filter)) {
    $query .= " AND status = ?";
    $params[] = $status_filter;
}

$allowed_sort = ['username', 'full_name', 'email', 'user_type', 'status', 'created_at'];
$sort_by = in_array($sort_by, $allowed_sort) ? $sort_by : 'created_at';
$sort_order = $sort_order === 'ASC' ? 'ASC' : 'DESC';
$query .= " ORDER BY $sort_by $sort_order";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Get statistics
$stats_stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_users,
        COUNT(CASE WHEN user_type = 'user' THEN 1 END) as individual_users,
        COUNT(CASE WHEN user_type = 'government' THEN 1 END) as gov_users,
        COUNT(CASE WHEN user_type = 'admin' THEN 1 END) as admins,
        COUNT(CASE WHEN status = 'active' THEN 1 END) as active_users,
        COUNT(CASE WHEN status = 'inactive' THEN 1 END) as inactive_users,
        COUNT(CASE WHEN status = 'suspended' THEN 1 END) as suspended_users
    FROM users
    WHERE id != {$_SESSION['user_id']}
");
$stats = $stats_stmt->fetch();

// Get user for editing
$edit_user = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_user = $stmt->fetch();
}

// Get user for password reset
$reset_user = null;
if (isset($_GET['reset']) && is_numeric($_GET['reset'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['reset']]);
    $reset_user = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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

        .manage-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Header */
        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            margin: 0;
            font-size: 32px;
        }

        .page-header p {
            margin: 10px 0 0;
            opacity: 0.9;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
        }

        .stat-label {
            font-size: 13px;
            opacity: 0.8;
            margin-top: 5px;
        }

        /* Action Buttons */
        .action-buttons {
            margin-bottom: 20px;
        }

        .btn-add-user {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-add-user:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Users Table */
        .users-table {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            cursor: pointer;
        }

        .table thead th:hover {
            background: #e9ecef;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background: #fff3cd;
            color: #856404;
        }

        .status-suspended {
            background: #f8d7da;
            color: #721c24;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 15px;
        }

        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .btn-close-white {
            filter: brightness(0) invert(1);
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .filter-section .row > div {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="manage-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-users-cog"></i> Manage Users</h1>
            <p>View, add, edit, and manage all user accounts on the platform</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card" onclick="filterByStatus('all')">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card" onclick="filterByStatus('active')">
                <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                <div class="stat-value"><?php echo $stats['active_users']; ?></div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card" onclick="filterByType('user')">
                <div class="stat-icon"><i class="fas fa-user"></i></div>
                <div class="stat-value"><?php echo $stats['individual_users']; ?></div>
                <div class="stat-label">Individual Users</div>
            </div>
            <div class="stat-card" onclick="filterByType('government')">
                <div class="stat-icon"><i class="fas fa-building"></i></div>
                <div class="stat-value"><?php echo $stats['gov_users']; ?></div>
                <div class="stat-label">Government Orgs</div>
            </div>
            <div class="stat-card" onclick="filterByType('admin')">
                <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
                <div class="stat-value"><?php echo $stats['admins']; ?></div>
                <div class="stat-label">Administrators</div>
            </div>
            <div class="stat-card" onclick="filterByStatus('suspended')">
                <div class="stat-icon"><i class="fas fa-user-slash"></i></div>
                <div class="stat-value"><?php echo $stats['suspended_users']; ?></div>
                <div class="stat-label">Suspended</div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <button class="btn btn-add-user" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-plus-circle"></i> Add New User
            </button>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by name, username, or email..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="user_type" class="form-select">
                            <option value="">All User Types</option>
                            <option value="user" <?php echo $user_type == 'user' ? 'selected' : ''; ?>>Individual User</option>
                            <option value="government" <?php echo $user_type == 'government' ? 'selected' : ''; ?>>Government</option>
                            <option value="admin" <?php echo $user_type == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $status_filter == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $status_filter == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo $status_filter == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Users Table -->
        <div class="users-table">
            <div class="table-responsive">
                <table class="table table-hover" id="usersTable">
                    <thead>
                        <tr>
                            <th><a href="?sort_by=full_name&sort_order=<?php echo $sort_by == 'full_name' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&search=<?php echo urlencode($search); ?>&user_type=<?php echo $user_type; ?>&status=<?php echo $status_filter; ?>">Name <i class="fas fa-sort"></i></a></th>
                            <th>Email</th>
                            <th><a href="?sort_by=user_type&sort_order=<?php echo $sort_by == 'user_type' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&search=<?php echo urlencode($search); ?>&user_type=<?php echo $user_type; ?>&status=<?php echo $status_filter; ?>">Type <i class="fas fa-sort"></i></a></th>
                            <th>Phone</th>
                            <th><a href="?sort_by=status&sort_order=<?php echo $sort_by == 'status' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&search=<?php echo urlencode($search); ?>&user_type=<?php echo $user_type; ?>&status=<?php echo $status_filter; ?>">Status <i class="fas fa-sort"></i></a></th>
                            <th><a href="?sort_by=created_at&sort_order=<?php echo $sort_by == 'created_at' && $sort_order == 'ASC' ? 'DESC' : 'ASC'; ?>&search=<?php echo urlencode($search); ?>&user_type=<?php echo $user_type; ?>&status=<?php echo $status_filter; ?>">Joined <i class="fas fa-sort"></i></a></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($users) > 0): ?>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar me-2">
                                            <?php echo strtoupper(substr($user['full_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($user['full_name']); ?></strong>
                                            <br>
                                            <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($user['email']); ?>
                                    <br>
                                    <small class="text-muted"><?php echo htmlspecialchars($user['phone'] ?? 'No phone'); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $user['user_type'] == 'user' ? 'info' : 
                                            ($user['user_type'] == 'government' ? 'success' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($user['user_type']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($user['phone'] ?: '-'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $user['status']; ?>">
                                        <?php echo ucfirst($user['status']); ?>
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-primary" onclick="viewUser(<?php echo $user['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?reset=<?php echo $user['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-key"></i>
                                    </a>
                                    <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone!')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>
                                    <p>No users found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus"></i> Add New User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Minimum 6 characters</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>User Type <span class="text-danger">*</span></label>
                                <select name="user_type" class="form-select" required>
                                    <option value="user">Individual User</option>
                                    <option value="government">Government Organization</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" class="form-control">
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Edit User Modal -->
    <?php if ($edit_user): ?>
    <div class="modal fade" id="editUserModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-edit"></i> Edit User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($edit_user['full_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($edit_user['phone']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>User Type <span class="text-danger">*</span></label>
                                <select name="user_type" class="form-select" required>
                                    <option value="user" <?php echo $edit_user['user_type'] == 'user' ? 'selected' : ''; ?>>Individual User</option>
                                    <option value="government" <?php echo $edit_user['user_type'] == 'government' ? 'selected' : ''; ?>>Government Organization</option>
                                    <option value="admin" <?php echo $edit_user['user_type'] == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?php echo $edit_user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $edit_user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="suspended" <?php echo $edit_user['status'] == 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Address</label>
                                <textarea name="address" class="form-control" rows="2"><?php echo htmlspecialchars($edit_user['address']); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="manage-users.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="edit_user" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        var editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
        editModal.show();
    </script>
    <?php endif; ?>
    
    <!-- Reset Password Modal -->
    <?php if ($reset_user): ?>
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-key"></i> Reset Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" name="user_id" value="<?php echo $reset_user['id']; ?>">
                    <div class="modal-body">
                        <p>Reset password for: <strong><?php echo htmlspecialchars($reset_user['full_name']); ?></strong></p>
                        <div class="mb-3">
                            <label>New Password <span class="text-danger">*</span></label>
                            <input type="password" name="new_password" class="form-control" required>
                            <small class="text-muted">Minimum 6 characters</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="manage-users.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" name="reset_password" class="btn btn-warning">Reset Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        var resetModal = new bootstrap.Modal(document.getElementById('resetPasswordModal'));
        resetModal.show();
    </script>
    <?php endif; ?>
    
    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-circle"></i> User Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="userDetails">
                    <!-- Dynamic content -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTable
        $(document).ready(function() {
            $('#usersTable').DataTable({
                pageLength: 10,
                ordering: false,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ users",
                    emptyTable: "No users found"
                }
            });
        });
        
        // Filter functions
        function filterByStatus(status) {
            let url = new URL(window.location.href);
            if (status === 'all') {
                url.searchParams.delete('status');
            } else {
                url.searchParams.set('status', status);
            }
            url.searchParams.delete('user_type');
            window.location.href = url.toString();
        }
        
        function filterByType(type) {
            let url = new URL(window.location.href);
            if (type === 'all') {
                url.searchParams.delete('user_type');
            } else {
                url.searchParams.set('user_type', type);
            }
            url.searchParams.delete('status');
            window.location.href = url.toString();
        }
        
        // View user details
        function viewUser(userId) {
            $.ajax({
                url: 'get-user-details.php',
                method: 'POST',
                data: { user_id: userId },
                success: function(response) {
                    const data = JSON.parse(response);
                    if (data.success) {
                        displayUserDetails(data.user);
                        $('#viewUserModal').modal('show');
                    } else {
                        alert('Error loading user details');
                    }
                },
                error: function() {
                    alert('Error loading user details');
                }
            });
        }
        
        function displayUserDetails(user) {
            const html = `
                <div class="row">
                    <div class="col-md-12 text-center mb-4">
                        <div class="user-avatar" style="width: 80px; height: 80px; font-size: 32px; margin: 0 auto;">
                            ${user.full_name.charAt(0).toUpperCase()}
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="detail-section">
                            <h6>Basic Information</h6>
                            <p><strong>Full Name:</strong> ${escapeHtml(user.full_name)}</p>
                            <p><strong>Username:</strong> @${escapeHtml(user.username)}</p>
                            <p><strong>Email:</strong> ${escapeHtml(user.email)}</p>
                            <p><strong>Phone:</strong> ${escapeHtml(user.phone || 'Not provided')}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-section">
                            <h6>Account Information</h6>
                            <p><strong>User Type:</strong> <span class="badge bg-${user.user_type == 'user' ? 'info' : (user.user_type == 'government' ? 'success' : 'danger')}">${user.user_type.toUpperCase()}</span></p>
                            <p><strong>Status:</strong> <span class="status-badge status-${user.status}">${user.status.toUpperCase()}</span></p>
                            <p><strong>Joined:</strong> ${new Date(user.created_at).toLocaleDateString()}</p>
                            <p><strong>Last Updated:</strong> ${new Date(user.updated_at).toLocaleDateString()}</p>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="detail-section">
                            <h6>Address</h6>
                            <p>${escapeHtml(user.address || 'Not provided')}</p>
                        </div>
                    </div>
                </div>
            `;
            $('#userDetails').html(html);
        }
        
        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
</body>
</html>