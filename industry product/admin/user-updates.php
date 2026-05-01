<?php
require_once '../includes/auth-check.php';
requireRole('admin');

$page_title = 'User Updates & Activities';
$admin = getCurrentUser();

// Handle filter and search
$search = $_GET['search'] ?? '';
$user_type = $_GET['user_type'] ?? '';
$action_type = $_GET['action_type'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query for activity logs
$query = "
    SELECT al.*, u.username, u.full_name, u.email, u.user_type 
    FROM activity_logs al
    JOIN users u ON al.user_id = u.id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $query .= " AND (u.username LIKE ? OR u.full_name LIKE ? OR u.email LIKE ? OR al.action LIKE ? OR al.details LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param, $search_param]);
}

if (!empty($user_type)) {
    $query .= " AND u.user_type = ?";
    $params[] = $user_type;
}

if (!empty($action_type)) {
    $query .= " AND al.action = ?";
    $params[] = $action_type;
}

if (!empty($date_from)) {
    $query .= " AND DATE(al.created_at) >= ?";
    $params[] = $date_from;
}

if (!empty($date_to)) {
    $query .= " AND DATE(al.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY al.created_at DESC LIMIT 100";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$activities = $stmt->fetchAll();

// Get statistics for dashboard
$stats_stmt = $pdo->query("
    SELECT 
        COUNT(*) as total_activities,
        COUNT(DISTINCT user_id) as active_users,
        COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as today_activities
    FROM activity_logs
");
$stats = $stats_stmt->fetch();

// Get activity summary by type
$type_stmt = $pdo->query("
    SELECT 
        action,
        COUNT(*) as count,
        DATE_FORMAT(MAX(created_at), '%Y-%m-%d %H:%i') as last_occurrence
    FROM activity_logs
    GROUP BY action
    ORDER BY count DESC
    LIMIT 10
");
$activity_types = $type_stmt->fetchAll();

// Get recent user registrations
$users_stmt = $pdo->query("
    SELECT * FROM users 
    ORDER BY created_at DESC 
    LIMIT 10
");
$recent_users = $users_stmt->fetchAll();

// Get system notifications
$notif_stmt = $pdo->query("
    SELECT * FROM system_notifications 
    ORDER BY created_at DESC 
    LIMIT 5
");
$notifications = $notif_stmt->fetchAll();

// Handle sending broadcast message
$broadcast_msg = '';
$broadcast_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_broadcast'])) {
    $message = trim($_POST['broadcast_message'] ?? '');
    $user_filter = $_POST['user_filter'] ?? 'all';
    
    if (empty($message)) {
        $broadcast_error = 'Message cannot be empty';
    } else {
        try {
            if ($user_filter == 'all') {
                $user_stmt = $pdo->query("SELECT id FROM users WHERE status = 'active'");
            } else {
                $user_stmt = $pdo->prepare("SELECT id FROM users WHERE user_type = ? AND status = 'active'");
                $user_stmt->execute([$user_filter]);
            }
            
            $users = $user_stmt->fetchAll();
            $insert_stmt = $pdo->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
            
            foreach ($users as $user) {
                $insert_stmt->execute([$user['id'], $message]);
            }
            
            // Log the broadcast
            $log_stmt = $pdo->prepare("
                INSERT INTO activity_logs (user_id, action, details, ip_address) 
                VALUES (?, 'broadcast_message', ?, ?)
            ");
            $log_stmt->execute([$_SESSION['user_id'], "Sent broadcast to {$user_filter} users: " . substr($message, 0, 100), $_SERVER['REMOTE_ADDR']]);
            
            $broadcast_msg = "Broadcast message sent to " . count($users) . " users!";
        } catch (PDOException $e) {
            $broadcast_error = 'Failed to send broadcast: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Updates - Admin Dashboard</title>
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

        .updates-container {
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
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 40px;
            opacity: 0.1;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-section h4 {
            margin-bottom: 15px;
            color: #333;
        }

        /* Activities Table */
        .activities-table {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
        }

        .action-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .action-login { background: #d4edda; color: #155724; }
        .action-logout { background: #f8d7da; color: #721c24; }
        .action-register { background: #d1ecf1; color: #0c5460; }
        .action-create { background: #d4edda; color: #155724; }
        .action-update { background: #fff3cd; color: #856404; }
        .action-delete { background: #f8d7da; color: #721c24; }
        .action-broadcast { background: #e7d6f5; color: #6f42c1; }

        /* Broadcast Section */
        .broadcast-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            color: white;
            margin-bottom: 30px;
        }

        .broadcast-section h4 {
            margin-bottom: 15px;
        }

        .broadcast-section .form-control {
            background: rgba(255,255,255,0.9);
            border: none;
        }

        .btn-send {
            background: white;
            color: #667eea;
            border: none;
            font-weight: bold;
        }

        .btn-send:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
        }

        /* Activity Types Cards */
        .types-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .type-card {
            background: white;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .type-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .type-card.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .type-count {
            font-size: 24px;
            font-weight: bold;
        }

        .type-name {
            font-size: 12px;
            margin-top: 5px;
        }

        /* Responsive */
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
    
    <div class="updates-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-bell"></i> User Updates & Activities</h1>
            <p>Monitor user activities, send broadcast messages, and track system updates</p>
        </div>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_activities'] ?? 0); ?></div>
                <div class="stat-label">Total Activities</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo number_format($stats['active_users'] ?? 0); ?></div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                <div class="stat-value"><?php echo number_format($stats['today_activities'] ?? 0); ?></div>
                <div class="stat-label">Today's Activities</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-envelope"></i></div>
                <div class="stat-value"><?php echo count($recent_users); ?></div>
                <div class="stat-label">New Users (Recent)</div>
            </div>
        </div>
        
        <!-- Broadcast Message Section -->
        <div class="broadcast-section">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h4><i class="fas fa-bullhorn"></i> Send Broadcast Message</h4>
                    <p>Send announcements or important updates to all users or specific user groups</p>
                    
                    <?php if ($broadcast_msg): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle"></i> <?php echo $broadcast_msg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($broadcast_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $broadcast_error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <textarea name="broadcast_message" class="form-control" rows="2" 
                                          placeholder="Type your broadcast message here..."></textarea>
                            </div>
                            <div class="col-md-3">
                                <select name="user_filter" class="form-select">
                                    <option value="all">All Users</option>
                                    <option value="user">Individual Users</option>
                                    <option value="government">Government Organizations</option>
                                    <option value="admin">Administrators</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" name="send_broadcast" class="btn btn-send w-100">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Activity Types Quick Filter -->
        <div class="types-grid">
            <div class="type-card" onclick="filterByAction('all')">
                <div class="type-count">All</div>
                <div class="type-name">All Activities</div>
            </div>
            <?php foreach($activity_types as $type): ?>
            <div class="type-card" onclick="filterByAction('<?php echo $type['action']; ?>')">
                <div class="type-count"><?php echo $type['count']; ?></div>
                <div class="type-name">
                    <i class="fas <?php 
                        echo $type['action'] == 'login' ? 'fa-sign-in-alt' : 
                            ($type['action'] == 'logout' ? 'fa-sign-out-alt' :
                            ($type['action'] == 'create_program' ? 'fa-plus-circle' :
                            ($type['action'] == 'broadcast_message' ? 'fa-bullhorn' : 'fa-clock'))); 
                    ?>"></i>
                    <?php echo ucfirst(str_replace('_', ' ', $type['action'])); ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <h4><i class="fas fa-filter"></i> Filter Activities</h4>
            <form method="GET" action="">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by user or action..." 
                               value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="user_type" class="form-select">
                            <option value="">All User Types</option>
                            <option value="user" <?php echo $user_type == 'user' ? 'selected' : ''; ?>>Individual User</option>
                            <option value="government" <?php echo $user_type == 'government' ? 'selected' : ''; ?>>Government</option>
                            <option value="admin" <?php echo $user_type == 'admin' ? 'selected' : ''; ?>>Admin</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="action_type" class="form-select">
                            <option value="">All Actions</option>
                            <option value="login" <?php echo $action_type == 'login' ? 'selected' : ''; ?>>Login</option>
                            <option value="logout" <?php echo $action_type == 'logout' ? 'selected' : ''; ?>>Logout</option>
                            <option value="register" <?php echo $action_type == 'register' ? 'selected' : ''; ?>>Register</option>
                            <option value="create_program" <?php echo $action_type == 'create_program' ? 'selected' : ''; ?>>Create Program</option>
                            <option value="update_profile" <?php echo $action_type == 'update_profile' ? 'selected' : ''; ?>>Update Profile</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_from" class="form-control" 
                               value="<?php echo $date_from; ?>" placeholder="From Date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_to" class="form-control" 
                               value="<?php echo $date_to; ?>" placeholder="To Date">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Activities Table -->
        <div class="activities-table">
            <h4><i class="fas fa-history"></i> User Activity Log</h4>
            
            <div class="table-responsive">
                <table class="table table-hover" id="activitiesTable">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>User Type</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>IP Address</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($activities) > 0): ?>
                            <?php foreach($activities as $activity): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($activity['full_name']); ?></strong>
                                    <br>
                                    <small class="text-muted">@<?php echo htmlspecialchars($activity['username']); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?php 
                                        echo $activity['user_type'] == 'user' ? 'info' : 
                                            ($activity['user_type'] == 'government' ? 'success' : 'danger'); 
                                    ?>">
                                        <?php echo ucfirst($activity['user_type']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="action-badge action-<?php echo $activity['action']; ?>">
                                        <i class="fas <?php 
                                            echo $activity['action'] == 'login' ? 'fa-sign-in-alt' : 
                                                ($activity['action'] == 'logout' ? 'fa-sign-out-alt' :
                                                ($activity['action'] == 'create_program' ? 'fa-plus-circle' :
                                                ($activity['action'] == 'broadcast_message' ? 'fa-bullhorn' : 'fa-clock'))); 
                                        ?>"></i>
                                        <?php echo ucfirst(str_replace('_', ' ', $activity['action'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars(substr($activity['details'], 0, 100)); ?>
                                    <?php if(strlen($activity['details']) > 100): ?>...<?php endif; ?>
                                </td>
                                <td><code><?php echo $activity['ip_address']; ?></code></td>
                                <td class="text-nowrap">
                                    <?php echo date('M d, Y H:i', strtotime($activity['created_at'])); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p>No activities found</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Recent Users -->
        <div class="activities-table">
            <h4><i class="fas fa-user-plus"></i> Recent User Registrations</h4>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>User Type</th>
                            <th>Registered On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_users as $user): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($user['full_name']); ?></strong>
                                <br>
                                <small>@<?php echo htmlspecialchars($user['username']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $user['user_type'] == 'user' ? 'info' : 
                                        ($user['user_type'] == 'government' ? 'success' : 'danger'); 
                                ?>">
                                    <?php echo ucfirst($user['user_type']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y H:i', strtotime($user['created_at'])); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
            $('#activitiesTable').DataTable({
                pageLength: 25,
                order: [[5, 'desc']],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ activities",
                    emptyTable: "No activities found"
                },
                responsive: true
            });
        });
        
        // Filter by action type
        function filterByAction(action) {
            if (action === 'all') {
                window.location.href = window.location.pathname;
            } else {
                window.location.href = window.location.pathname + '?action_type=' + action;
            }
        }
        
        // Auto-refresh every 30 seconds (optional)
        let refreshInterval = setInterval(function() {
            // Only refresh if the page is visible and no filters are active
            const urlParams = new URLSearchParams(window.location.search);
            if (!urlParams.has('search') && !urlParams.has('user_type') && !document.hidden) {
                location.reload();
            }
        }, 30000);
        
        // Stop auto-refresh when page is hidden
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                clearInterval(refreshInterval);
            } else {
                refreshInterval = setInterval(function() {
                    const urlParams = new URLSearchParams(window.location.search);
                    if (!urlParams.has('search') && !urlParams.has('user_type')) {
                        location.reload();
                    }
                }, 30000);
            }
        });
        
        // Highlight active filter card
        const currentAction = new URLSearchParams(window.location.search).get('action_type');
        if (currentAction) {
            document.querySelectorAll('.type-card').forEach(card => {
                const countElem = card.querySelector('.type-name');
                if (countElem && countElem.innerText.toLowerCase().includes(currentAction)) {
                    card.classList.add('active');
                }
            });
        }
    </script>
</body>
</html>