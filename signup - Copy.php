<?php
session_start();
require_once "db.php";

/* ================= SECURITY CHECKS ================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Invalid request method");
}

/* ================= SANITIZE INPUT ================= */
$full_name = trim($_POST['full_name'] ?? '');
$address = trim($_POST['address'] ?? '');
$company = trim($_POST['company'] ?? '');
$position = trim($_POST['position'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$phone = preg_replace('/[^0-9+]/', '', $_POST['phone'] ?? '');
$account_type = $_POST['account_type'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$allowed_roles = ['staff','subagent','company'];

/* ================= VALIDATE INPUT ================= */
if (
    !$full_name ||
    !$address ||
    !$company ||
    !$position ||
    !$email ||
    strlen($password) < 8 ||
    $password !== $confirm ||
    !in_array($account_type, $allowed_roles)
) {
    exit("Invalid form data");
}

/* ================= CHECK EMAIL EXISTS ================= */
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    exit("Email already registered");
}
$stmt->close();

/* ================= HASH PASSWORD ================= */
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

/* ================= INSERT USER ================= */
$stmt = $conn->prepare(
    "INSERT INTO users (full_name, address, company, position, email, phone, account_type, password)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssssss",
    $full_name,
    $address,
    $company,
    $position,
    $email,
    $phone,
    $account_type,
    $hashed_password
);

if ($stmt->execute()) {
    $stmt->close();
    /* ================= REGENERATE CSRF ================= */
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    header("Location: success.php");
    exit;
} else {
    exit("Failed to create account. Please try again.");
}
