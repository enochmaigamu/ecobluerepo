<?php
session_start();
require_once 'config.php';

// Create tables if they don't exist
function createTablesIfNotExist($pdo) {
    // SQL to create users table (with hashed password column)
    $users_sql = "CREATE TABLE IF NOT EXISTS ecoblue_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(100) NOT NULL,
        address TEXT NOT NULL,
        company_name VARCHAR(150) NOT NULL,
        position VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        phone VARCHAR(20) NOT NULL,
        account_type ENUM('staff', 'subagent', 'company') NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        csrf_token VARCHAR(64),
        reset_token VARCHAR(255) NULL,
        reset_expiry DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_account_type (account_type),
        INDEX idx_reset_token (reset_token)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // SQL to create audit log table
    $audit_sql = "CREATE TABLE IF NOT EXISTS login_audit (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_email VARCHAR(100),
        action VARCHAR(50),
        status VARCHAR(20),
        ip_address VARCHAR(45),
        user_agent TEXT,
        attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_email (user_email),
        INDEX idx_time (attempt_time)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    try {
        $pdo->exec($users_sql);
        $pdo->exec($audit_sql);
        return true;
    } catch(PDOException $e) {
        return false;
    }
}

// Check CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['signup_error'] = "Invalid security token. Please try again.";
    header("Location: billing.php");
    exit();
}

// Create tables if they don't exist
if (!createTablesIfNotExist($pdo)) {
    $_SESSION['signup_error'] = "Database setup failed. Please contact administrator.";
    header("Location: billing.php");
    exit();
}

// Get and sanitize inputs
$full_name = trim($_POST['full_name'] ?? '');
$address = trim($_POST['address'] ?? '');
$company = trim($_POST['company'] ?? '');
$position = trim($_POST['position'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$account_type = $_POST['account_type'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validation array
$errors = [];

// Validate full name
if (strlen($full_name) < 3 || strlen($full_name) > 80) {
    $errors[] = "Full name must be between 3 and 80 characters.";
}

// Validate address
if (empty($address)) {
    $errors[] = "Address is required.";
}

// Validate company
if (empty($company)) {
    $errors[] = "Company name is required.";
}

// Validate position
if (empty($position)) {
    $errors[] = "Position is required.";
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Validate phone (basic Nigerian format)
if (!preg_match('/^(\+234|0)[0-9]{10}$/', $phone)) {
    $errors[] = "Please enter a valid phone number (e.g., +234XXXXXXXXXX or 0XXXXXXXXXX).";
}

// Validate account type
$valid_types = ['staff', 'subagent', 'company'];
if (!in_array($account_type, $valid_types)) {
    $errors[] = "Please select a valid account type.";
}

// Validate password strength
$password_pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
if (!preg_match($password_pattern, $password)) {
    $errors[] = "Password must be at least 8 characters and contain uppercase, lowercase, number, and special character.";
}

// Check if passwords match
if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match.";
}

// If there are validation errors
if (!empty($errors)) {
    $_SESSION['signup_errors'] = $errors;
    $_SESSION['signup_data'] = $_POST; // Preserve form data
    header("Location: billing.php");
    exit();
}

try {
    // Check if email already exists
    $check_stmt = $pdo->prepare("SELECT id FROM ecoblue_users WHERE email = ?");
    $check_stmt->execute([$email]);
    
    if ($check_stmt->rowCount() > 0) {
        $_SESSION['signup_error'] = "Email address already registered. Please use a different email or login.";
        header("Location: billing.php");
        exit();
    }
    
    // HASH the password (secure - cannot be reversed)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user data into database with hashed password
    $insert_stmt = $pdo->prepare("INSERT INTO ecoblue_users (full_name, address, company_name, position, email, phone, account_type, password_hash, csrf_token) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $result = $insert_stmt->execute([
        $full_name,
        $address,
        $company,
        $position,
        $email,
        $phone,
        $account_type,
        $hashed_password,
        $_SESSION['csrf_token']
    ]);
    
    if ($result) {
        $_SESSION['signup_success'] = "Account created successfully! Please login with your credentials.";
        
        // Log the signup
        $user_id = $pdo->lastInsertId();
        $log_stmt = $pdo->prepare("INSERT INTO login_audit (user_email, action, status, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        $log_stmt->execute([$email, 'signup', 'success', $ip, $userAgent]);
        
        header("Location: billing.php");
        exit();
    } else {
        throw new Exception("Failed to create account.");
    }
    
} catch(PDOException $e) {
    if ($e->errorInfo[1] == 1062) { // Duplicate entry error
        $_SESSION['signup_error'] = "Email address already exists.";
    } else {
        $_SESSION['signup_error'] = "Database error: " . $e->getMessage();
    }
    header("Location: billing.php");
    exit();
}
?>