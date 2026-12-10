<?php
// auth_check.php - Include this at the top of ALL protected pages
session_start();

// Function to redirect with error and log the attempt
function blockAccess($message) {
    $_SESSION['error'] = $message;
    
    // Log unauthorized access attempts
    $ip = $_SERVER['REMOTE_ADDR'];
    $request_uri = $_SERVER['REQUEST_URI'];
    error_log("Unauthorized access attempt: IP $ip tried to access $request_uri - $message");
    
    header("Location: billing.php");
    exit(); // IMPORTANT: Stop execution completely
}

// Check 1: User must be logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    blockAccess("Please login first to access this page.");
}

// Check 2: Account type must be set and allowed
$allowed_roles = ['admin', 'staff', 'subagent'];
if (!isset($_SESSION['account_type']) || !in_array($_SESSION['account_type'], $allowed_roles)) {
    blockAccess("Access denied. You do not have permission to view this page.");
}

// Check 3: Session timeout (30 mins)
$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    blockAccess("Your session has expired due to inactivity. Please login again.");
}

// Check 4: Verify with database that user still exists and is active
require_once 'config.php';
$user_id = $_SESSION['user_id'];
$query = "SELECT id, status, account_type FROM ecoblue_users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    
    if (!$user) {
        session_unset();
        session_destroy();
        mysqli_close($conn);
        blockAccess("User account not found. Please login again.");
    }
    
    if ($user['status'] !== 'active') {
        session_unset();
        session_destroy();
        mysqli_close($conn);
        blockAccess("Your account is no longer active. Please contact support.");
    }
    
    // Verify account type hasn't been changed in database
    if ($user['account_type'] !== $_SESSION['account_type']) {
        session_unset();
        session_destroy();
        mysqli_close($conn);
        blockAccess("Account permissions changed. Please login again.");
    }
    
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);

// Update last activity time
$_SESSION['last_activity'] = time();

// All checks passed - continue to dashboard
?>