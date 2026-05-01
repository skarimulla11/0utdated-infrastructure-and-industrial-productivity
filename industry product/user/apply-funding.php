<?php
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
</html>