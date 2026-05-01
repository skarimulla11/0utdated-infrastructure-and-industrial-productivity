<?php
// Run this file once to add missing columns to the database
// Access: http://localhost/industry%20product/update_database.php

$host = 'localhost';
$user = 'root';
$pass = '';
$database = 'funding_platform';

// Create connection
$conn = new mysqli($host, $user, $pass, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Update Database - Funding Platform</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<style>";
echo "body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 50px 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }";
echo ".container { max-width: 800px; margin: 0 auto; }";
echo ".card { border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); overflow: hidden; border: none; }";
echo ".card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }";
echo ".card-header h3 { margin: 0; font-weight: bold; }";
echo ".card-body { padding: 35px; background: white; }";
echo ".success { color: #28a745; }";
echo ".error { color: #dc3545; }";
echo ".info { color: #17a2b8; }";
echo "table { width: 100%; border-collapse: collapse; margin-top: 20px; }";
echo "th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }";
echo "th { background: #f8f9fa; }";
echo "</style>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";
echo "<div class='card'>";
echo "<div class='card-header'>";
echo "<h3>🔧 Database Update Tool</h3>";
echo "<p>Adding missing columns to users table</p>";
echo "</div>";
echo "<div class='card-body'>";

echo "<h4>Checking Database Structure...</h4>";

// Check which columns are missing
$columns_to_add = [
    'phone' => "VARCHAR(20) NULL AFTER full_name",
    'address' => "TEXT NULL AFTER phone",
    'created_at' => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER status",
    'updated_at' => "TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER created_at"
];

$added_columns = [];
$existing_columns = [];

// Get existing columns
$result = $conn->query("SHOW COLUMNS FROM users");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $existing_columns[] = $row['Field'];
    }
}

echo "<div class='alert alert-info'>";
echo "<strong>Existing columns:</strong> " . implode(', ', $existing_columns);
echo "</div>";

// Add missing columns
foreach ($columns_to_add as $column_name => $column_definition) {
    if (!in_array($column_name, $existing_columns)) {
        $sql = "ALTER TABLE users ADD COLUMN $column_name $column_definition";
        if ($conn->query($sql) === TRUE) {
            $added_columns[] = $column_name;
            echo "<div class='alert alert-success'>✅ Added column: <strong>$column_name</strong></div>";
        } else {
            echo "<div class='alert alert-danger'>❌ Error adding column $column_name: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='alert alert-info'>ℹ️ Column <strong>$column_name</strong> already exists</div>";
    }
}

// Also check and modify existing columns to ensure they have correct structure
echo "<h4 class='mt-4'>Verifying Column Structures...</h4>";

// Verify username column
$sql = "ALTER TABLE users MODIFY COLUMN username VARCHAR(50) UNIQUE NOT NULL";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>✅ Verified username column structure</div>";
} else {
    echo "<div class='alert alert-warning'>⚠️ Note: " . $conn->error . "</div>";
}

// Verify email column
$sql = "ALTER TABLE users MODIFY COLUMN email VARCHAR(100) UNIQUE NOT NULL";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>✅ Verified email column structure</div>";
} else {
    echo "<div class='alert alert-warning'>⚠️ Note: " . $conn->error . "</div>";
}

// Verify password column
$sql = "ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>✅ Verified password column structure</div>";
} else {
    echo "<div class='alert alert-warning'>⚠️ Note: " . $conn->error . "</div>";
}

// Verify full_name column
$sql = "ALTER TABLE users MODIFY COLUMN full_name VARCHAR(100) NOT NULL";
if ($conn->query($sql) === TRUE) {
    echo "<div class='alert alert-success'>✅ Verified full_name column structure</div>";
} else {
    echo "<div class='alert alert-warning'>⚠️ Note: " . $conn->error . "</div>";
}

// Display current table structure
echo "<h4 class='mt-4'>Current Users Table Structure:</h4>";
$result = $conn->query("DESCRIBE users");
if ($result && $result->num_rows > 0) {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-bordered'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>Field</th>";
    echo "<th>Type</th>";
    echo "<th>Null</th>";
    echo "<th>Key</th>";
    echo "<th>Default</th>";
    echo "<th>Extra</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
        echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
}

// Display current users
echo "<h4 class='mt-4'>Current Users in Database:</h4>";
$result = $conn->query("SELECT id, username, email, full_name, phone, address, user_type, status, created_at FROM users");
if ($result && $result->num_rows > 0) {
    echo "<div class='table-responsive'>";
    echo "<table class='table table-bordered'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>ID</th>";
    echo "<th>Username</th>";
    echo "<th>Email</th>";
    echo "<th>Full Name</th>";
    echo "<th>Phone</th>";
    echo "<th>User Type</th>";
    echo "<th>Status</th>";
    echo "<th>Created At</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['phone'] ?? 'N/A') . "</td>";
        echo "<td>" . htmlspecialchars($row['user_type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
} else {
    echo "<div class='alert alert-warning'>No users found in database.</div>";
}

// Summary
echo "<div class='alert alert-success mt-4'>";
echo "<strong>✅ Database update complete!</strong><br>";
if (count($added_columns) > 0) {
    echo "Added columns: " . implode(', ', $added_columns);
} else {
    echo "All columns already exist. No changes were needed.";
}
echo "</div>";

// Action buttons
echo "<div style='margin-top: 30px; text-align: center;'>";
echo "<a href='register-user.php' class='btn btn-success' style='margin: 5px; padding: 10px 20px; text-decoration: none; display: inline-block; border-radius: 5px;'>📝 Go to Registration Page</a>";
echo "<a href='login.php' class='btn btn-primary' style='margin: 5px; padding: 10px 20px; text-decoration: none; display: inline-block; border-radius: 5px;'>🔐 Go to Login Page</a>";
echo "<a href='index.php' class='btn btn-info' style='margin: 5px; padding: 10px 20px; text-decoration: none; display: inline-block; border-radius: 5px;'>🏠 Go to Homepage</a>";
echo "</div>";

echo "</div>";
echo "</div>";
echo "</div>";
echo "</body>";
echo "</html>";

$conn->close();
?>