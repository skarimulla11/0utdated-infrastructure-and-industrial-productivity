<?php
require_once '../includes/auth-check.php';
requireRole('admin');

$page_title = 'Manage Data';
$admin = getCurrentUser();

$action_msg = '';
$action_error = '';

// Handle data export
if (isset($_GET['export'])) {
    $export_type = $_GET['export'];
    $format = $_GET['format'] ?? 'csv';
    
    switch ($export_type) {
        case 'users':
            $stmt = $pdo->query("SELECT id, username, email, full_name, user_type, phone, address, status, created_at FROM users");
            $data = $stmt->fetchAll();
            $filename = "users_export_" . date('Y-m-d');
            break;
        case 'requests':
            $stmt = $pdo->query("
                SELECT fr.*, u.full_name as user_name, u.email 
                FROM funding_requests fr 
                JOIN users u ON fr.user_id = u.id
            ");
            $data = $stmt->fetchAll();
            $filename = "funding_requests_" . date('Y-m-d');
            break;
        case 'programs':
            $stmt = $pdo->query("
                SELECT fp.*, u.full_name as government_name 
                FROM funding_programs fp 
                JOIN users u ON fp.government_id = u.id
            ");
            $data = $stmt->fetchAll();
            $filename = "funding_programs_" . date('Y-m-d');
            break;
        case 'allocations':
            $stmt = $pdo->query("
                SELECT fa.*, fp.program_name, fr.title as request_title, u.full_name as user_name
                FROM funding_allocations fa
                JOIN funding_programs fp ON fa.program_id = fp.id
                JOIN funding_requests fr ON fa.request_id = fr.id
                JOIN users u ON fr.user_id = u.id
            ");
            $data = $stmt->fetchAll();
            $filename = "allocations_" . date('Y-m-d');
            break;
        default:
            $action_error = 'Invalid export type';
            $data = [];
    }
    
    if (!empty($data) && $format === 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');
        
        $output = fopen('php://output', 'w');
        if (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        fclose($output);
        exit();
    }
}

// Handle bulk delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_delete'])) {
    $table = $_POST['table'];
    $ids = $_POST['ids'] ?? [];
    
    if (!empty($ids)) {
        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            
            switch ($table) {
                case 'users':
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id IN ($placeholders) AND id != ?");
                    $ids[] = $_SESSION['user_id'];
                    break;
                case 'requests':
                    $stmt = $pdo->prepare("DELETE FROM funding_requests WHERE id IN ($placeholders)");
                    break;
                case 'programs':
                    $stmt = $pdo->prepare("DELETE FROM funding_programs WHERE id IN ($placeholders)");
                    break;
                case 'allocations':
                    $stmt = $pdo->prepare("DELETE FROM funding_allocations WHERE id IN ($placeholders)");
                    break;
                default:
                    throw new Exception('Invalid table');
            }
            
            if ($stmt->execute($ids)) {
                $action_msg = count($ids) . " records deleted successfully!";
                
                // Log activity
                $log_stmt = $pdo->prepare("
                    INSERT INTO activity_logs (user_id, action, details, ip_address) 
                    VALUES (?, 'bulk_delete', ?, ?)
                ");
                $log_stmt->execute([$_SESSION['user_id'], "Deleted " . count($ids) . " records from $table", $_SERVER['REMOTE_ADDR']]);
            } else {
                $action_error = 'Failed to delete records';
            }
        } catch (Exception $e) {
            $action_error = 'Error: ' . $e->getMessage();
        }
    }
}

// Handle database backup
if (isset($_GET['backup'])) {
    try {
        $backup_file = "../backups/backup_" . date('Y-m-d_H-i-s') . ".sql";
        
        if (!is_dir('../backups')) {
            mkdir('../backups', 0755, true);
        }
        
        $command = "mysqldump --user=" . DB_USER . " --password=" . DB_PASS . " --host=" . DB_HOST . " " . DB_NAME . " > " . $backup_file;
        
        // For Windows XAMPP
        $mysqldump_path = "C:\\xampp\\mysql\\bin\\mysqldump.exe";
        if (file_exists($mysqldump_path)) {
            $command = "\"$mysqldump_path\" --user=" . DB_USER . " --password=" . DB_PASS . " --host=" . DB_HOST . " " . DB_NAME . " > " . $backup_file;
        }
        
        exec($command, $output, $return_var);
        
        if ($return_var === 0 && file_exists($backup_file)) {
            $action_msg = "Database backup created successfully!";
            
            // Log activity
            $log_stmt = $pdo->prepare("
                INSERT INTO activity_logs (user_id, action, details, ip_address) 
                VALUES (?, 'database_backup', ?, ?)
            ");
            $log_stmt->execute([$_SESSION['user_id'], "Created database backup", $_SERVER['REMOTE_ADDR']]);
        } else {
            $action_error = "Failed to create backup. Please check MySQL permissions.";
        }
    } catch (Exception $e) {
        $action_error = "Backup error: " . $e->getMessage();
    }
}

// Handle cleanup old data
if (isset($_POST['cleanup'])) {
    $days = intval($_POST['days']);
    $table = $_POST['cleanup_table'];
    
    try {
        $date_threshold = date('Y-m-d H:i:s', strtotime("-$days days"));
        
        switch ($table) {
            case 'logs':
                $stmt = $pdo->prepare("DELETE FROM activity_logs WHERE created_at < ?");
                break;
            case 'notifications':
                $stmt = $pdo->prepare("DELETE FROM notifications WHERE created_at < ? AND is_read = 1");
                break;
            default:
                throw new Exception('Invalid table');
        }
        
        $stmt->execute([$date_threshold]);
        $deleted = $stmt->rowCount();
        
        $action_msg = "$deleted old records cleaned up from $table!";
        
        // Log activity
        $log_stmt = $pdo->prepare("
            INSERT INTO activity_logs (user_id, action, details, ip_address) 
            VALUES (?, 'cleanup_data', ?, ?)
        ");
        $log_stmt->execute([$_SESSION['user_id'], "Cleaned up $deleted records from $table older than $days days", $_SERVER['REMOTE_ADDR']]);
    } catch (Exception $e) {
        $action_error = 'Cleanup error: ' . $e->getMessage();
    }
}

// Get statistics
$stats_stmt = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM funding_requests) as total_requests,
        (SELECT COUNT(*) FROM funding_programs) as total_programs,
        (SELECT COUNT(*) FROM funding_allocations) as total_allocations,
        (SELECT COUNT(*) FROM activity_logs) as total_logs,
        (SELECT COUNT(*) FROM notifications) as total_notifications,
        (SELECT SUM(amount_needed) FROM funding_requests WHERE status = 'approved') as total_funding,
        (SELECT SUM(amount_allocated) FROM funding_allocations WHERE status = 'approved') as total_allocated
");
$stats = $stats_stmt->fetch();

// Get recent data
$recent_users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_requests = $pdo->query("SELECT * FROM funding_requests ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_programs = $pdo->query("SELECT * FROM funding_programs ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Get database size
$db_size_stmt = $pdo->query("
    SELECT 
        table_schema as 'database',
        SUM(data_length + index_length) / 1024 / 1024 as 'size_mb'
    FROM information_schema.tables 
    WHERE table_schema = DATABASE()
    GROUP BY table_schema
");
$db_size = $db_size_stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Data - Admin Dashboard</title>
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
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 10px;
            color: #667eea;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
        }

        .stat-label {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        /* Section Cards */
        .section-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-header h3 {
            margin: 0;
            font-size: 20px;
            color: #333;
        }

        .btn-export, .btn-backup, .btn-cleanup {
            margin-left: 10px;
        }

        /* Data Tables */
        .data-table-wrapper {
            overflow-x: auto;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
        }

        .checkbox-column {
            width: 40px;
        }

        /* Database Info */
        .db-info {
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
        }

        .backup-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .backup-item {
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .backup-item:hover {
            background: #f8f9fa;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .section-header .btn-group {
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="manage-container">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-database"></i> Manage Data</h1>
            <p>Export, backup, clean up, and manage all platform data</p>
        </div>
        
        <?php if ($action_msg): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?php echo $action_msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($action_error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> <?php echo $action_error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_users']); ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_requests']); ?></div>
                <div class="stat-label">Funding Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_programs']); ?></div>
                <div class="stat-label">Programs</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_allocations']); ?></div>
                <div class="stat-label">Allocations</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-history"></i></div>
                <div class="stat-value"><?php echo number_format($stats['total_logs']); ?></div>
                <div class="stat-label">Activity Logs</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-database"></i></div>
                <div class="stat-value"><?php echo round($db_size['size_mb'] ?? 0, 2); ?> MB</div>
                <div class="stat-label">Database Size</div>
            </div>
        </div>
        
        <!-- Export Data Section -->
        <div class="section-card">
            <div class="section-header">
                <h3><i class="fas fa-download"></i> Export Data</h3>
                <div class="btn-group">
                    <button class="btn btn-success btn-sm btn-export" onclick="exportData('users')">
                        <i class="fas fa-users"></i> Export Users
                    </button>
                    <button class="btn btn-info btn-sm btn-export" onclick="exportData('requests')">
                        <i class="fas fa-file-alt"></i> Export Requests
                    </button>
                    <button class="btn btn-primary btn-sm btn-export" onclick="exportData('programs')">
                        <i class="fas fa-chart-line"></i> Export Programs
                    </button>
                    <button class="btn btn-warning btn-sm btn-export" onclick="exportData('allocations')">
                        <i class="fas fa-hand-holding-usd"></i> Export Allocations
                    </button>
                </div>
            </div>
            <p class="text-muted">Export platform data to CSV format for analysis or reporting.</p>
        </div>
        
        <!-- Users Data Table -->
        <div class="section-card">
            <div class="section-header">
                <h3><i class="fas fa-users"></i> Users Management</h3>
                <button class="btn btn-danger btn-sm" onclick="bulkDelete('users')">
                    <i class="fas fa-trash"></i> Delete Selected
                </button>
            </div>
            <div class="data-table-wrapper">
                <form id="bulkDeleteForm" method="POST">
                    <input type="hidden" name="bulk_delete" value="1">
                    <input type="hidden" name="table" id="deleteTable" value="users">
                    <input type="hidden" name="ids" id="deleteIds" value="">
                    
                    <table class="table table-hover" id="usersTable">
                        <thead>
                            <tr>
                                <th class="checkbox-column"><input type="checkbox" id="selectAllUsers"></th>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 20")->fetchAll();
                            foreach($users as $user): 
                            ?>
                            <tr>
                                <td><input type="checkbox" class="user-checkbox" value="<?php echo $user['id']; ?>"></td>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="badge bg-<?php echo $user['user_type'] == 'user' ? 'info' : ($user['user_type'] == 'government' ? 'success' : 'danger'); ?>"><?php echo ucfirst($user['user_type']); ?></span></td>
                                <td><span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'warning'; ?>"><?php echo ucfirst($user['status']); ?></span></td>
                                <td><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
        
        <!-- Funding Requests Data Table -->
        <div class="section-card">
            <div class="section-header">
                <h3><i class="fas fa-file-alt"></i> Funding Requests</h3>
                <button class="btn btn-danger btn-sm" onclick="bulkDelete('requests')">
                    <i class="fas fa-trash"></i> Delete Selected
                </button>
            </div>
            <div class="data-table-wrapper">
                <table class="table table-hover" id="requestsTable">
                    <thead>
                        <tr>
                            <th class="checkbox-column"><input type="checkbox" id="selectAllRequests"></th>
                            <th>ID</th>
                            <th>Title</th>
                            <th>User</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $requests = $pdo->query("
                            SELECT fr.*, u.full_name as user_name 
                            FROM funding_requests fr 
                            JOIN users u ON fr.user_id = u.id 
                            ORDER BY fr.created_at DESC LIMIT 20
                        ")->fetchAll();
                        foreach($requests as $request): 
                        ?>
                        <tr>
                            <td><input type="checkbox" class="request-checkbox" value="<?php echo $request['id']; ?>"></td>
                            <td><?php echo $request['id']; ?></td>
                            <td><?php echo htmlspecialchars($request['title']); ?></td>
                            <td><?php echo htmlspecialchars($request['user_name']); ?></td>
                            <td>$<?php echo number_format($request['amount_needed'], 2); ?></td>
                            <td><span class="badge bg-<?php echo $request['status'] == 'pending' ? 'warning' : ($request['status'] == 'approved' ? 'success' : 'danger'); ?>"><?php echo ucfirst($request['status']); ?></span></td>
                            <td><?php echo date('Y-m-d', strtotime($request['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Backup & Maintenance Section -->
        <div class="row">
            <div class="col-md-6">
                <div class="section-card">
                    <div class="section-header">
                        <h3><i class="fas fa-hdd"></i> Database Backup</h3>
                        <a href="?backup=1" class="btn btn-primary btn-sm btn-backup">
                            <i class="fas fa-database"></i> Create Backup
                        </a>
                    </div>
                    
                    <div class="db-info">
                        <p><strong>Database Name:</strong> <?php echo DB_NAME; ?></p>
                        <p><strong>Last Backup:</strong> 
                            <?php 
                            $backup_files = glob('../backups/*.sql');
                            if (!empty($backup_files)) {
                                $latest_backup = max($backup_files);
                                echo date('Y-m-d H:i:s', filemtime($latest_backup));
                            } else {
                                echo 'No backups found';
                            }
                            ?>
                        </p>
                        <p><strong>Total Backups:</strong> <?php echo count($backup_files ?? []); ?></p>
                    </div>
                    
                    <?php if (!empty($backup_files)): ?>
                    <div class="backup-list mt-3">
                        <h6>Recent Backups:</h6>
                        <?php 
                        $recent_backups = array_slice($backup_files, -5);
                        foreach(array_reverse($recent_backups) as $backup): 
                            $filename = basename($backup);
                            $size = round(filesize($backup) / 1024 / 1024, 2);
                        ?>
                        <div class="backup-item">
                            <span><i class="fas fa-file-archive"></i> <?php echo $filename; ?></span>
                            <span>
                                <small><?php echo $size; ?> MB</small>
                                <a href="../backups/<?php echo $filename; ?>" download class="btn btn-sm btn-success ms-2">
                                    <i class="fas fa-download"></i>
                                </a>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="section-card">
                    <div class="section-header">
                        <h3><i class="fas fa-broom"></i> Data Cleanup</h3>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Clean up old activity logs</label>
                            <div class="input-group">
                                <input type="number" name="days" class="form-control" value="30" min="1" required>
                                <span class="input-group-text">days old</span>
                                <input type="hidden" name="cleanup_table" value="logs">
                                <button type="submit" name="cleanup" class="btn btn-warning">
                                    <i class="fas fa-trash-alt"></i> Clean Logs
                                </button>
                            </div>
                            <small class="text-muted">Remove activity logs older than specified days</small>
                        </div>
                    </form>
                    
                    <form method="POST" action="" class="mt-3">
                        <div class="mb-3">
                            <label class="form-label">Clean up old notifications</label>
                            <div class="input-group">
                                <input type="number" name="days" class="form-control" value="90" min="1" required>
                                <span class="input-group-text">days old (read only)</span>
                                <input type="hidden" name="cleanup_table" value="notifications">
                                <button type="submit" name="cleanup" class="btn btn-warning">
                                    <i class="fas fa-trash-alt"></i> Clean Notifications
                                </button>
                            </div>
                            <small class="text-muted">Remove read notifications older than specified days</small>
                        </div>
                    </form>
                    
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> 
                        <strong>System Health:</strong> Database is <?php echo (($db_size['size_mb'] ?? 0) < 100) ? 'healthy' : 'large'; ?> 
                        (<?php echo round($db_size['size_mb'] ?? 0, 2); ?> MB). Regular backups recommended.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        // Initialize DataTables
        $(document).ready(function() {
            $('#usersTable, #requestsTable').DataTable({
                pageLength: 10,
                order: [[1, 'desc']],
                responsive: true,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries"
                }
            });
        });
        
        // Select all checkboxes
        $('#selectAllUsers').change(function() {
            $('.user-checkbox').prop('checked', $(this).prop('checked'));
        });
        
        $('#selectAllRequests').change(function() {
            $('.request-checkbox').prop('checked', $(this).prop('checked'));
        });
        
        // Export data function
        function exportData(type) {
            const format = 'csv';
            window.location.href = `?export=${type}&format=${format}`;
        }
        
        // Bulk delete function
        function bulkDelete(table) {
            let selectedIds = [];
            
            if (table === 'users') {
                $('.user-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });
            } else if (table === 'requests') {
                $('.request-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });
            }
            
            if (selectedIds.length === 0) {
                alert('Please select at least one record to delete');
                return;
            }
            
            if (confirm(`Are you sure you want to delete ${selectedIds.length} record(s)? This action cannot be undone!`)) {
                $('#deleteTable').val(table);
                $('#deleteIds').val(JSON.stringify(selectedIds));
                $('#bulkDeleteForm').submit();
            }
        }
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>
</body>
</html>