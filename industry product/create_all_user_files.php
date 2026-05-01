<?php
// Run this file once to create all missing user files
// Access: http://localhost/industry%20product/create_all_user_files.php

$userPath = __DIR__ . '/user';

// Create user folder if not exists
if (!is_dir($userPath)) {
    mkdir($userPath, 0777, true);
    echo "✅ Created user folder<br>";
}

// Create profile.php
$profileContent = '<?php
require_once __DIR__ . "/../includes/auth-check.php";
require_user_type(["user"]);
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];
$success_message = "";
$error_message = "";

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    
    if (empty($full_name)) {
        $error_message = "Full name is required";
    } else {
        $update = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, address = ? WHERE id = ?");
        $update->bind_param("sssi", $full_name, $phone, $address, $user_id);
        
        if ($update->execute()) {
            $_SESSION["full_name"] = $full_name;
            $success_message = "Profile updated successfully!";
            $user["full_name"] = $full_name;
            $user["phone"] = $phone;
            $user["address"] = $address;
        } else {
            $error_message = "Failed to update profile";
        }
        $update->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<div class="container mt-5">
    <h1>My Profile</h1>
    <?php if($success_message) echo "<div class=\"alert alert-success\">$success_message</div>"; ?>
    <?php if($error_message) echo "<div class=\"alert alert-danger\">$error_message</div>"; ?>
    <form method="POST">
        <div class="mb-3"><label>Username</label><input type="text" class="form-control" value="<?php echo htmlspecialchars($user["username"]); ?>" disabled></div>
        <div class="mb-3"><label>Email</label><input type="email" class="form-control" value="<?php echo htmlspecialchars($user["email"]); ?>" disabled></div>
        <div class="mb-3"><label>Full Name</label><input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($user["full_name"]); ?>" required></div>
        <div class="mb-3"><label>Phone</label><input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"></div>
        <div class="mb-3"><label>Address</label><textarea class="form-control" name="address" rows="3"><?php echo htmlspecialchars($user["address"] ?? ""); ?></textarea></div>
        <button type="submit" class="btn btn-primary">Update Profile</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>';

file_put_contents($userPath . '/profile.php', $profileContent);
echo "✅ Created profile.php<br>";

// Create my-applications.php
$applicationsContent = '<?php
require_once __DIR__ . "/../includes/auth-check.php";
require_user_type(["user"]);
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];
$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM funding_requests WHERE user_id = ? ORDER BY submission_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$applications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>My Applications</h1>
    <a href="apply-funding.php" class="btn btn-primary mb-3">New Application</a>
    <?php if(count($applications) > 0): ?>
    <table class="table table-bordered">
        <thead>
            <tr><th>Title</th><th>Amount</th><th>Status</th><th>Date</th></tr>
        </thead>
        <tbody>
            <?php foreach($applications as $app): ?>
            <tr>
                <td><?php echo htmlspecialchars($app["title"]); ?></td>
                <td>$<?php echo number_format($app["amount_requested"],2); ?></td>
                <td><?php echo ucfirst($app["status"]); ?></td>
                <td><?php echo $app["submission_date"]; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No applications found.</p>
    <?php endif; ?>
    <a href="dashboard.php" class="btn btn-secondary">Back</a>
</div>
</body>
</html>';

file_put_contents($userPath . '/my-applications.php', $applicationsContent);
echo "✅ Created my-applications.php<br>";

// Create apply-funding.php
$applyFundingContent = '<?php
require_once __DIR__ . "/../includes/auth-check.php";
require_user_type(["user"]);
require_once __DIR__ . "/../config/database.php";

$user_id = $_SESSION["user_id"];
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $amount = floatval($_POST["amount"] ?? 0);
    $category = $_POST["category"] ?? "";
    
    if(empty($title)) $error = "Title is required";
    elseif(empty($description)) $error = "Description is required";
    elseif($amount <= 0) $error = "Valid amount is required";
    elseif(empty($category)) $error = "Category is required";
    else {
        $conn = getConnection();
        $stmt = $conn->prepare("INSERT INTO funding_requests (user_id,title,description,amount_requested,category,status,submission_date) VALUES (?,?,?,?,?,\"pending\",NOW())");
        $stmt->bind_param("issds", $user_id, $title, $description, $amount, $category);
        if($stmt->execute()) $success = "Application submitted successfully!";
        else $error = "Submission failed";
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Apply for Funding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1>Apply for Funding</h1>
    <?php if($success) echo "<div class=\"alert alert-success\">$success</div>"; ?>
    <?php if($error) echo "<div class=\"alert alert-danger\">$error</div>"; ?>
    <form method="POST">
        <div class="mb-3"><label>Title</label><input type="text" class="form-control" name="title" required></div>
        <div class="mb-3"><label>Description</label><textarea class="form-control" name="description" rows="5" required></textarea></div>
        <div class="mb-3"><label>Amount ($)</label><input type="number" class="form-control" name="amount" step="0.01" required></div>
        <div class="mb-3"><label>Category</label>
            <select class="form-select" name="category" required>
                <option value="">Select</option>
                <option value="Business">Business</option>
                <option value="Education">Education</option>
                <option value="Infrastructure">Infrastructure</option>
                <option value="Agriculture">Agriculture</option>
                <option value="Technology">Technology</option>
                <option value="Healthcare">Healthcare</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html>';

file_put_contents($userPath . '/apply-funding.php', $applyFundingContent);
echo "✅ Created apply-funding.php<br>";

// Create index.php in user folder
$indexContent = '<?php
header("Location: dashboard.php");
exit();
?>';

file_put_contents($userPath . '/index.php', $indexContent);
echo "✅ Created index.php<br>";

echo "<hr>";
echo "<h3>All files created successfully!</h3>";
echo "<ul>";
echo "<li><a href='user/profile.php'>My Profile</a></li>";
echo "<li><a href='user/my-applications.php'>My Applications</a></li>";
echo "<li><a href='user/apply-funding.php'>Apply for Funding</a></li>";
echo "<li><a href='user/dashboard.php'>Dashboard</a></li>";
echo "</ul>";
echo "<p>Make sure you are <a href='login.php'>logged in</a> first!</p>";
?>