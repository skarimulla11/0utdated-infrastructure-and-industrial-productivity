<?php
require_once __DIR__ . '/../includes/auth-check.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Check if user type is 'user'
if ($_SESSION['user_type'] != 'user') {
    header("Location: ../unauthorized.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f0f2f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .stat-card h3 {
            font-size: 32px;
            margin: 10px 0;
            color: #667eea;
        }
        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        .logout-btn:hover {
            background: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h1>
            <p>User Dashboard - Funding Platform</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>0</h3>
                <p>Total Applications</p>
            </div>
            <div class="stat-card">
                <h3>0</h3>
                <p>Pending Applications</p>
            </div>
            <div class="stat-card">
                <h3>$0</h3>
                <p>Total Funded</p>
            </div>
        </div>
        
        <div class="card">
            <h2>Your Information</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email'] ?? 'Not provided'); ?></p>
            <p><strong>Account Type:</strong> <?php echo ucfirst($_SESSION['user_type']); ?></p>
            <p><strong>Member Since:</strong> <?php echo date('F j, Y'); ?></p>
        </div>
        
        <div class="card">
            <h2>Quick Actions</h2>
            <p>
                <a href="apply-funding.php" style="background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;">
                    Apply for Funding
                </a>
                <a href="../logout.php" class="logout-btn">
                    Logout
                </a>
            </p>
        </div>
    </div>
</body>
</html>