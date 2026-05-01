<?php
// Run this file once to create the database and tables
// Access it via: http://localhost/industry%20product/setup_database.php

$host = 'localhost';
$user = 'root';
$pass = '';

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Create connection without database
    $conn = new mysqli($host, $user, $pass);
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS funding_platform";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Database created successfully<br>";
    } else {
        echo "❌ Error creating database: " . $conn->error . "<br>";
    }
    
    // Select the database
    $conn->select_db("funding_platform");
    
    // Drop tables in correct order (child first, then parent)
    echo "🔄 Clearing existing tables...<br>";
    $conn->query("SET FOREIGN_KEY_CHECKS = 0"); // Disable foreign key checks temporarily
    
    $conn->query("DROP TABLE IF EXISTS funding_requests");
    echo "  - Dropped funding_requests table<br>";
    
    $conn->query("DROP TABLE IF EXISTS users");
    echo "  - Dropped users table<br>";
    
    $conn->query("SET FOREIGN_KEY_CHECKS = 1"); // Re-enable foreign key checks
    echo "✅ Tables cleared successfully<br><br>";
    
    // Create users table
    $users_table = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        user_type ENUM('user', 'government', 'admin') DEFAULT 'user',
        status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($users_table) === TRUE) {
        echo "✅ Users table created successfully<br>";
    } else {
        echo "❌ Error creating users table: " . $conn->error . "<br>";
    }
    
    // Create funding_requests table with foreign key
    $requests_table = "CREATE TABLE funding_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        title VARCHAR(200) NOT NULL,
        description TEXT NOT NULL,
        amount_requested DECIMAL(10,2) NOT NULL,
        amount_approved DECIMAL(10,2) DEFAULT NULL,
        category VARCHAR(100),
        status ENUM('pending', 'approved', 'rejected', 'disbursed') DEFAULT 'pending',
        submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        review_date TIMESTAMP NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    if ($conn->query($requests_table) === TRUE) {
        echo "✅ Funding requests table created successfully<br><br>";
    } else {
        echo "❌ Error creating funding requests table: " . $conn->error . "<br>";
    }
    
    // Insert test users
    echo "<strong>📝 Inserting test users...</strong><br>";
    
    // Test User 1 - Regular User
    $hashed_password1 = password_hash('password123', PASSWORD_DEFAULT);
    $test_user1 = "INSERT INTO users (username, email, password, full_name, user_type, status) 
                  VALUES ('testuser', 'test@example.com', '$hashed_password1', 'Test User', 'user', 'active')";
    
    if ($conn->query($test_user1) === TRUE) {
        echo "✅ Regular User created:<br>";
        echo "   Username: <strong>testuser</strong><br>";
        echo "   Password: <strong>password123</strong><br>";
        echo "   Type: Regular User<br><br>";
    } else {
        echo "❌ Error creating test user: " . $conn->error . "<br>";
    }
    
    // Test User 2 - Government User
    $hashed_password2 = password_hash('gov123', PASSWORD_DEFAULT);
    $gov_user = "INSERT INTO users (username, email, password, full_name, user_type, status) 
                VALUES ('govuser', 'gov@example.com', '$hashed_password2', 'Government Officer', 'government', 'active')";
    
    if ($conn->query($gov_user) === TRUE) {
        echo "✅ Government User created:<br>";
        echo "   Username: <strong>govuser</strong><br>";
        echo "   Password: <strong>gov123</strong><br>";
        echo "   Type: Government Officer<br><br>";
    } else {
        echo "❌ Error creating government user: " . $conn->error . "<br>";
    }
    
    // Test User 3 - Admin User
    $hashed_password3 = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_user = "INSERT INTO users (username, email, password, full_name, user_type, status) 
                  VALUES ('admin', 'admin@example.com', '$hashed_password3', 'System Administrator', 'admin', 'active')";
    
    if ($conn->query($admin_user) === TRUE) {
        echo "✅ Admin User created:<br>";
        echo "   Username: <strong>admin</strong><br>";
        echo "   Password: <strong>admin123</strong><br>";
        echo "   Type: Administrator<br><br>";
    } else {
        echo "❌ Error creating admin user: " . $conn->error . "<br>";
    }
    
    // Insert sample funding requests
    echo "<strong>📝 Inserting sample funding requests...</strong><br>";
    
    // Get user IDs
    $user_result = $conn->query("SELECT id FROM users WHERE username = 'testuser'");
    if ($user_result && $user_result->num_rows > 0) {
        $user_id = $user_result->fetch_assoc()['id'];
        
        // Sample request 1
        $sample_request1 = "INSERT INTO funding_requests (user_id, title, description, amount_requested, category, status) 
                           VALUES ('$user_id', 'Small Business Grant', 'Need funding to start a small online business selling handmade products', 
                                   '5000.00', 'Business', 'pending')";
        
        if ($conn->query($sample_request1) === TRUE) {
            echo "✅ Sample funding request 1 created<br>";
        }
        
        // Sample request 2
        $sample_request2 = "INSERT INTO funding_requests (user_id, title, description, amount_requested, category, status) 
                           VALUES ('$user_id', 'Educational Scholarship', 'Funding for professional certification course in web development', 
                                   '2500.00', 'Education', 'approved')";
        
        if ($conn->query($sample_request2) === TRUE) {
            echo "✅ Sample funding request 2 created<br>";
        }
        
        // Sample request 3
        $sample_request3 = "INSERT INTO funding_requests (user_id, title, description, amount_requested, category, status) 
                           VALUES ('$user_id', 'Community Project', 'Funding for local community garden project', 
                                   '15000.00', 'Community', 'pending')";
        
        if ($conn->query($sample_request3) === TRUE) {
            echo "✅ Sample funding request 3 created<br><br>";
        }
    }
    
    // Get government user ID
    $gov_result = $conn->query("SELECT id FROM users WHERE username = 'govuser'");
    if ($gov_result && $gov_result->num_rows > 0) {
        $gov_id = $gov_result->fetch_assoc()['id'];
        
        // Sample request for government user (as an applicant)
        $sample_request4 = "INSERT INTO funding_requests (user_id, title, description, amount_requested, category, status) 
                           VALUES ('$gov_id', 'Infrastructure Development', 'Funding for road repair and maintenance in rural areas', 
                                   '50000.00', 'Infrastructure', 'approved')";
        
        if ($conn->query($sample_request4) === TRUE) {
            echo "✅ Sample funding request for government user created<br>";
        }
    }
    
    $conn->close();
    
    echo "<hr>";
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745;'>";
    echo "<h3 style='color: #155724; margin-top: 0;'>🎉 Setup Complete Successfully!</h3>";
    echo "<strong>📋 Login Credentials:</strong><br>";
    echo "• <strong>Regular User:</strong> username: <code>testuser</code> | password: <code>password123</code><br>";
    echo "• <strong>Government User:</strong> username: <code>govuser</code> | password: <code>gov123</code><br>";
    echo "• <strong>Admin User:</strong> username: <code>admin</code> | password: <code>admin123</code><br>";
    echo "</div>";
    
    echo "<div style='margin-top: 20px;'>";
    echo "<a href='login.php' style='display: inline-block; background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;'>🔐 Go to Login Page</a>";
    echo "<a href='user_dashboard.php' style='display: inline-block; background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>📊 Go to User Dashboard</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc3545;'>";
    echo "<strong>❌ Error:</strong> " . $e->getMessage() . "<br>";
    echo "Please check your MySQL connection and try again.";
    echo "</div>";
}
?>