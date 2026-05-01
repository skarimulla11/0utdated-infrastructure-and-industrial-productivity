<?php
require_once '../includes/auth-check.php';
requireRole('government');

$page_title = 'Government Dashboard';
$government = getCurrentUser();

// Get statistics
$stmt = $pdo->prepare("
    SELECT 
        COUNT(*) as total_programs,
        SUM(total_budget) as total_budget,
        SUM(allocated_budget) as allocated_budget,
        COUNT(CASE WHEN status = 'active' THEN 1 END) as active_programs,
        COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_programs
    FROM funding_programs 
    WHERE government_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$stats = $stmt->fetch();

// Get recent funding requests
$stmt = $pdo->prepare("
    SELECT fr.*, u.full_name, u.email, u.phone 
    FROM funding_requests fr
    JOIN users u ON fr.user_id = u.id
    WHERE fr.status = 'pending'
    ORDER BY fr.created_at DESC
    LIMIT 5
");
$stmt->execute();
$pending_requests = $stmt->fetchAll();

// Get active programs
$stmt = $pdo->prepare("
    SELECT * FROM funding_programs 
    WHERE government_id = ? AND status = 'active'
    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$active_programs = $stmt->fetchAll();

// Get recent allocations
$stmt = $pdo->prepare("
    SELECT fa.*, fp.program_name, fr.title as request_title, u.full_name as user_name
    FROM funding_allocations fa
    JOIN funding_programs fp ON fa.program_id = fp.id
    JOIN funding_requests fr ON fa.request_id = fr.id
    JOIN users u ON fr.user_id = u.id
    WHERE fp.government_id = ?
    ORDER BY fa.created_at DESC
    LIMIT 5
");
$stmt->execute([$_SESSION['user_id']]);
$recent_allocations = $stmt->fetchAll();

// Get monthly funding data for chart
$stmt = $pdo->prepare("
    SELECT 
        DATE_FORMAT(fa.created_at, '%Y-%m') as month,
        SUM(fa.amount_allocated) as total_allocated
    FROM funding_allocations fa
    JOIN funding_programs fp ON fa.program_id = fp.id
    WHERE fp.government_id = ? 
        AND fa.created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(fa.created_at, '%Y-%m')
    ORDER BY month DESC
");
$stmt->execute([$_SESSION['user_id']]);
$monthly_data = $stmt->fetchAll();

// Get category distribution
$stmt = $pdo->prepare("
    SELECT 
        category,
        COUNT(*) as count,
        SUM(total_budget) as total_budget
    FROM funding_programs
    WHERE government_id = ?
    GROUP BY category
");
$stmt->execute([$_SESSION['user_id']]);
$category_stats = $stmt->fetchAll();

// Get total applications received
$stmt = $pdo->prepare("
    SELECT COUNT(*) as total_applications
    FROM funding_allocations fa
    JOIN funding_programs fp ON fa.program_id = fp.id
    WHERE fp.government_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$total_applications = $stmt->fetch()['total_applications'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Dashboard - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .dashboard-container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Welcome Banner */
        .welcome-banner {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(45deg);
        }

        .welcome-text h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-text p {
            font-size: 16px;
            opacity: 0.9;
        }

        .quick-action-btn {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 12px 25px;
            border-radius: 50px;
            color: white;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .quick-action-btn:hover {
            background: white;
            color: #28a745;
            transform: translateY(-2px);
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
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-icon {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 40px;
            opacity: 0.1;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .stat-change {
            font-size: 12px;
            color: #28a745;
        }

        /* Charts Section */
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .chart-card h4 {
            margin-bottom: 20px;
            color: #333;
            font-size: 18px;
        }

        canvas {
            max-height: 300px;
        }

        /* Recent Activity Sections */
        .recent-section {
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

        .section-header h4 {
            margin: 0;
            color: #333;
        }

        .btn-view-all {
            color: #28a745;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-view-all:hover {
            text-decoration: underline;
        }

        /* Request Items */
        .request-item, .program-item, .allocation-item {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.3s;
        }

        .request-item:hover, .program-item:hover, .allocation-item:hover {
            background: #f8f9fa;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-approved {
            background: #d4edda;
            color: #155724;
        }

        .status-funded {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        /* Progress Bar */
        .progress {
            height: 8px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
            border-radius: 10px;
        }

        /* Quick Links */
        .quick-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .quick-link-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
            text-decoration: none;
            color: #333;
        }

        .quick-link-card:hover {
            transform: translateY(-5px);
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .quick-link-card i {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .quick-link-card h6 {
            margin: 0;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-container {
                grid-template-columns: 1fr;
            }
            
            .welcome-banner {
                text-align: center;
            }
            
            .quick-action-btn {
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>
    <?php require_once '../includes/navbar.php'; ?>
    
    <div class="dashboard-container">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="welcome-text">
                        <h2>Welcome back, <?php echo htmlspecialchars($government['full_name']); ?>! 🏛️</h2>
                        <p>Manage your funding programs, review applications, and track budget allocations.</p>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <a href="provide-fund.php" class="quick-action-btn">
                        <i class="fas fa-plus-circle"></i> Create New Program
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-label">Total Programs</div>
                <div class="stat-value"><?php echo number_format($stats['total_programs'] ?? 0); ?></div>
                <div class="stat-change">
                    <i class="fas fa-check-circle"></i> <?php echo $stats['active_programs'] ?? 0; ?> Active
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stat-label">Total Budget</div>
                <div class="stat-value">$<?php echo number_format($stats['total_budget'] ?? 0, 0); ?></div>
                <div class="stat-change">
                    <i class="fas fa-chart-line"></i> Total funding available
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div class="stat-label">Allocated Budget</div>
                <div class="stat-value">$<?php echo number_format($stats['allocated_budget'] ?? 0, 0); ?></div>
                <div class="stat-change">
                    <?php 
                    $percentage = ($stats['total_budget'] > 0) ? 
                        (($stats['allocated_budget'] ?? 0) / ($stats['total_budget'] ?? 1)) * 100 : 0;
                    ?>
                    <i class="fas fa-percentage"></i> <?php echo round($percentage, 1); ?>% utilized
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-label">Total Applications</div>
                <div class="stat-value"><?php echo number_format($total_applications); ?></div>
                <div class="stat-change">
                    <i class="fas fa-clock"></i> <?php echo count($pending_requests); ?> pending review
                </div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="charts-container">
            <div class="chart-card">
                <h4><i class="fas fa-chart-line"></i> Monthly Allocations (Last 6 Months)</h4>
                <canvas id="monthlyChart"></canvas>
            </div>
            <div class="chart-card">
                <h4><i class="fas fa-chart-pie"></i> Programs by Category</h4>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
        
        <div class="row">
            <!-- Pending Requests -->
            <div class="col-lg-6">
                <div class="recent-section">
                    <div class="section-header">
                        <h4><i class="fas fa-clock"></i> Pending Funding Requests</h4>
                        <a href="funding-requests.php" class="btn-view-all">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    
                    <?php if(count($pending_requests) > 0): ?>
                        <?php foreach($pending_requests as $request): ?>
                        <div class="request-item">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <strong><?php echo htmlspecialchars($request['title']); ?></strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($request['full_name']); ?>
                                        <br>
                                        <i class="fas fa-tag"></i> <?php echo ucfirst($request['category']); ?>
                                    </small>
                                </div>
                                <div class="col-md-3">
                                    <span class="status-badge status-pending">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                    <br>
                                    <strong class="text-success">$<?php echo number_format($request['amount_needed'], 2); ?></strong>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="funding-requests.php?id=<?php echo $request['id']; ?>" class="btn btn-sm btn-success">
                                        Review <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <p>No pending requests! All caught up.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Active Programs -->
            <div class="col-lg-6">
                <div class="recent-section">
                    <div class="section-header">
                        <h4><i class="fas fa-chart-line"></i> Active Programs</h4>
                        <a href="provide-fund.php" class="btn-view-all">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    
                    <?php if(count($active_programs) > 0): ?>
                        <?php foreach($active_programs as $program): 
                            $allocated_percentage = ($program['total_budget'] > 0) ? 
                                ($program['allocated_budget'] / $program['total_budget']) * 100 : 0;
                        ?>
                        <div class="program-item">
                            <div class="row">
                                <div class="col-md-12">
                                    <strong><?php echo htmlspecialchars($program['program_name']); ?></strong>
                                    <span class="status-badge status-active float-end">Active</span>
                                    <br>
                                    <small class="text-muted"><?php echo ucfirst($program['category']); ?></small>
                                </div>
                                <div class="col-md-12 mt-2">
                                    <div class="d-flex justify-content-between">
                                        <span>Budget: $<?php echo number_format($program['total_budget'], 0); ?></span>
                                        <span>Allocated: $<?php echo number_format($program['allocated_budget'], 0); ?></span>
                                        <span>Remaining: $<?php echo number_format($program['total_budget'] - $program['allocated_budget'], 0); ?></span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?php echo $allocated_percentage; ?>%">
                                            <?php echo round($allocated_percentage, 1); ?>%
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                            <p>No active programs. Create your first program!</p>
                            <a href="provide-fund.php" class="btn btn-success btn-sm mt-2">
                                <i class="fas fa-plus"></i> Create Program
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Recent Allocations -->
        <div class="recent-section">
            <div class="section-header">
                <h4><i class="fas fa-history"></i> Recent Funding Allocations</h4>
                <a href="budget-allocation.php" class="btn-view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            
            <?php if(count($recent_allocations) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Program</th>
                                <th>Request Title</th>
                                <th>Applicant</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_allocations as $allocation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($allocation['program_name']); ?></td>
                                <td><?php echo htmlspecialchars($allocation['request_title']); ?></td>
                                <td><?php echo htmlspecialchars($allocation['user_name']); ?></td>
                                <td class="text-success fw-bold">$<?php echo number_format($allocation['amount_allocated'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $allocation['status']; ?>">
                                        <?php echo ucfirst($allocation['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($allocation['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-hand-holding-usd fa-3x text-muted mb-3"></i>
                    <p>No allocations yet. Start reviewing pending requests!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Links -->
        <div class="quick-links">
            <a href="provide-fund.php" class="quick-link-card">
                <i class="fas fa-plus-circle"></i>
                <h6>Create Program</h6>
            </a>
            <a href="funding-requests.php" class="quick-link-card">
                <i class="fas fa-clipboard-list"></i>
                <h6>Review Requests</h6>
            </a>
            <a href="budget-allocation.php" class="quick-link-card">
                <i class="fas fa-chart-pie"></i>
                <h6>Budget Allocation</h6>
            </a>
            <a href="../logout.php" class="quick-link-card">
                <i class="fas fa-sign-out-alt"></i>
                <h6>Logout</h6>
            </a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Monthly Allocations Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyLabels = <?php 
            $labels = array_reverse(array_column($monthly_data, 'month'));
            echo json_encode($labels);
        ?>;
        const monthlyValues = <?php 
            $values = array_reverse(array_column($monthly_data, 'total_allocated'));
            echo json_encode($values);
        ?>;
        
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Allocated Amount ($)',
                    data: monthlyValues,
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    borderColor: '#28a745',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#20c997',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += '$' + context.parsed.y.toLocaleString();
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
        
        // Category Distribution Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryLabels = <?php 
            $cats = array_column($category_stats, 'category');
            echo json_encode(array_map(function($c) { return ucfirst($c); }, $cats));
        ?>;
        const categoryData = <?php 
            echo json_encode(array_column($category_stats, 'count'));
        ?>;
        
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryData,
                    backgroundColor: [
                        '#28a745',
                        '#20c997',
                        '#34ce57',
                        '#40e0d0',
                        '#2ecc71',
                        '#27ae60'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} programs (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
        
        // Auto-refresh data every 60 seconds
        let refreshInterval = setInterval(function() {
            location.reload();
        }, 60000);
        
        // Stop auto-refresh when page is hidden to save resources
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                clearInterval(refreshInterval);
            } else {
                refreshInterval = setInterval(function() {
                    location.reload();
                }, 60000);
            }
        });
    </script>
</body>
</html>