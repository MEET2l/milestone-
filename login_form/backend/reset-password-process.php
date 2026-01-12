<?php
require '../config/db.php';

if (!isset($_SESSION['reset_user_id'])) {
    header("Location: ../forgot-password.php");
    exit;
}

$user_id = $_SESSION['reset_user_id'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

if ($new_password !== $confirm_password) {
    header("Location: ../reset-password.php?error=nomatch");
    exit;
}

$hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

$update = $conn->prepare(
    "UPDATE users SET password = ? WHERE id = ?"
);
$update->bind_param("si", $hashedPassword, $user_id);
$update->execute();

// Clear session
unset($_SESSION['reset_user_id']);

header("Location: ../login.php?reset=success");
exit;
