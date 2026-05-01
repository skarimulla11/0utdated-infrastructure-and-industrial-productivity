<?php
require_once __DIR__ . '/../includes/auth-check.php';

// Use the correct function name from auth-check.php
require_user_type(['user']);

// Include database connection
require_once __DIR__ . '/../config/database.php';

// Get user information
$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$username = $_SESSION['username'];

// Fetch user's funding requests
$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM funding_requests WHERE user_id = ? ORDER BY submission_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$funding_requests = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Funding Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.3);
        }
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }
        .main-content {
            padding: 30px;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .stats-card i {
            font-size: 40px;
            color: #667eea;
        }
        .stats-card h3 {
            font-size: 28px;
            font-weight: bold;
            margin: 10px 0;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .badge-pending {
            background: #ffc107;
            color: #000;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .badge-approved {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .badge-rejected {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .badge-disbursed {
            background: #17a2b8;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
        }
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0">
                <div class="sidebar p-3">
                    <h4 class="text-center mb-4">
                        <i class="fas fa-hand-holding-usd"></i> Funding Platform
                    </h4>
                    <hr class="bg-light">
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a class="nav-link" href="apply-funding.php">
                            <i class="fas fa-plus-circle"></i> Apply for Funding
                        </a>
                        <a class="nav-link" href="my-applications.php">
                            <i class="fas fa-list"></i> My Applications
                        </a>
                        <a class="nav-link" href="profile.php">
                            <i class="fas fa-user"></i> My Profile
                        </a>
                        <hr class="bg-light">
                        <a class="nav-link" href="../logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Welcome Banner -->
                <div class="welcome-banner">
                    <h2><i class="fas fa-user-circle"></i> Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>
                    <p>Welcome to your dashboard. Here's an overview of your funding activities.</p>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <i class="fas fa-chart-line"></i>
                            <h3><?php echo count($funding_requests); ?></h3>
                            <p>Total Applications</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <i class="fas fa-clock"></i>
                            <h3>
                                <?php 
                                $pending = array_filter($funding_requests, function($req) {
                                    return $req['status'] == 'pending';
                                });
                                echo count($pending);
                                ?>
                            </h3>
                            <p>Pending Applications</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stats-card text-center">
                            <i class="fas fa-dollar-sign"></i>
                            <h3>
                                <?php 
                                $total = array_sum(array_column($funding_requests, 'amount_requested'));
                                echo '$' . number_format($total, 2);
                                ?>
                            </h3>
                            <p>Total Requested</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Applications -->
                <div class="table-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4><i class="fas fa-history"></i> Recent Applications</h4>
                    </div>
                    
                    <?php if (count($funding_requests) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Amount</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($funding_requests, 0, 5) as $request): ?>
                                        <tr>
                                            <td>#<?php echo $request['id']; ?></td>
                                            <td><?php echo htmlspecialchars($request['title']); ?></td>
                                            <td>$<?php echo number_format($request['amount_requested'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($request['category']); ?></td>
                                            <td>
                                                <span class="badge-<?php echo $request['status']; ?>">
                                                    <?php echo ucfirst($request['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($request['submission_date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                            <h5>No applications yet</h5>
                            <p>Submit your first funding request to get started.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- User Info Card -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="table-card">
                            <h5><i class="fas fa-user-info"></i> Your Information</h5>
                            <div class="row mt-3">
                                <div class="col-md-6">
                                    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
                                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>User Type:</strong> <?php echo ucfirst($_SESSION['user_type']); ?></p>
                                    <p><strong>Member Since:</strong> <?php echo date('F d, Y'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>