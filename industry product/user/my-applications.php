<?php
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
</html>