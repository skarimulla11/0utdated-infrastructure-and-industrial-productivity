<?php
// Authentication check for protected pages
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Not logged in, redirect to login page
    header("Location: ../login.php");
    exit();
}

// Function to check if user has required role
function requireRole($required_role) {
    if ($_SESSION['user_type'] != $required_role) {
        header("Location: ../unauthorized.php");
        exit();
    }
    return true;
}

// Function to check if user has allowed types (multiple)
function require_user_type($allowed_types = []) {
    if (empty($allowed_types)) {
        return true;
    }
    
    if (!in_array($_SESSION['user_type'], $allowed_types)) {
        // User doesn't have permission
        header("Location: ../unauthorized.php");
        exit();
    }
    return true;
}

// Alias for requireRole (backward compatibility)
function requireUserRole($role) {
    return requireRole($role);
}

// Get current user info
function getCurrentUser() {
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'user_type' => $_SESSION['user_type'],
            'full_name' => $_SESSION['full_name']
        ];
    }
    return null;
}

// Check if user is logged in (returns boolean)
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get user role
function getUserRole() {
    return $_SESSION['user_type'] ?? null;
}
?>