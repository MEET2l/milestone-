<?php
require '../config/db.php';

$login_id = $_POST['login_id'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email = ? OR mobile = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $login_id, $login_id);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {

    if (password_verify($password, $user['password'])) {

        // Store session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        // Save login log
        $ip = $_SERVER['REMOTE_ADDR'];
        $agent = $_SERVER['HTTP_USER_AGENT'];

        $log = $conn->prepare(
            "INSERT INTO login_logs (user_id, login_time, ip_address, user_agent)
             VALUES (?, NOW(), ?, ?)"
        );
        $log->bind_param("iss", $user['id'], $ip, $agent);
        $log->execute();

        header("Location: ../index.php"); /*it can be only for testing */
        exit;
    }
}

header("Location: ../login.php?error=invalid");
exit;
