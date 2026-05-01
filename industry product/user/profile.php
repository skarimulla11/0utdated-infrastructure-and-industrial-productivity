<?php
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
</html>