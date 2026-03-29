<?php
/**
 * KasKu - Authentication Helper
 * Session management & auth checks
 */
session_start();

require_once __DIR__ . '/database.php';

/**
 * Check if user is logged in, redirect to login if not
 */
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit;
    }
}

/**
 * Check if user is already logged in, redirect to dashboard
 */
function redirectIfLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

/**
 * Get current logged-in user data
 */
function getCurrentUser() {
    global $pdo;
    if (!isset($_SESSION['user_id'])) return null;
    
    $stmt = $pdo->prepare("SELECT id, nama, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
