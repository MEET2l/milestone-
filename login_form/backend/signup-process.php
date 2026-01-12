<?php
// ===============================
// SpaceECE - Parent Signup Backend
// ===============================

session_start();

// -------------------------------
// 1. Database Configuration
// -------------------------------
require_once "../config/db.php"; 
// db.php should create $conn = new mysqli(...)

// Example db.php content:
// $conn = new mysqli("localhost", "root", "", "spaceece");
// if ($conn->connect_error) die("DB Error");

// -------------------------------
// 2. Check Request Method
// -------------------------------
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../signup.php");
    exit;
}

// -------------------------------
// 3. Collect & Sanitize Input
// -------------------------------
$role     = "parent";
$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$mobile   = trim($_POST['mobile']);
$password = $_POST['password'];
$confirm  = $_POST['confirm_password'];

// -------------------------------
// 4. Basic Validation
// -------------------------------
if (
    empty($name) ||
    empty($email) ||
    empty($mobile) ||
    empty($password) ||
    empty($confirm)
) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: ../signup.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email address.";
    header("Location: ../signup.php");
    exit;
}

if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $_SESSION['error'] = "Mobile number must be 10 digits.";
    header("Location: ../signup.php");
    exit;
}

if ($password !== $confirm) {
    $_SESSION['error'] = "Passwords do not match.";
    header("Location: ../signup.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = "Password must be at least 8 characters.";
    header("Location: ../signup.php");
    exit;
}

// -------------------------------
// 5. Check Email Already Exists
// -------------------------------
$checkSql = "SELECT id FROM users WHERE email = ?";
$checkStmt = $conn->prepare($checkSql);
$checkStmt->bind_param("s", $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $_SESSION['error'] = "Email already registered.";
    header("Location: ../signup.php");
    exit;
}
$checkStmt->close();

// -------------------------------
// 6. Hash Password
// -------------------------------
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

// -------------------------------
// 7. Insert User
// -------------------------------
$insertSql = "
    INSERT INTO users (role, name, email, mobile, password, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
";

$stmt = $conn->prepare($insertSql);
$stmt->bind_param(
    "sssss",
    $role,
    $name,
    $email,
    $mobile,
    $hashedPassword
);

if ($stmt->execute()) {

    // Optional auto-login
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['role']    = "parent";
    $_SESSION['name']    = $name;

    header("Location: ../login.php");
    exit;

} else {
    $_SESSION['error'] = "Something went wrong. Please try again.";
    header("Location: ../signup.php");
    exit;
}

$stmt->close();
$conn->close();
