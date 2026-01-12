<?php
require '../config/db.php';

$login_id = trim($_POST['login_id']);

$sql = "SELECT id FROM users WHERE email = ? OR mobile = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login_id, $login_id);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {

    // Store user ID for reset step
    $_SESSION['reset_user_id'] = $user['id'];

    // Redirect directly to reset password
    header("Location: ../reset-password.php");
    exit;
}

header("Location: ../forgot-password.php?error=notfound");
exit;
