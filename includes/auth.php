<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/includes/db.php';

// ── SESSION STRATEGY ───────────────────────────────────────
// Admin and client use COMPLETELY SEPARATE sessions.
// Even in the same browser, admin login never affects client pages.
// Admin session name: spfmc_admin
// Client session name: spfmc_client

function startClientSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('spfmc_client');
        session_start();
    }
}

function startAdminSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_name('spfmc_admin');
        session_start();
    }
}

// ── CLIENT GUARDS ───────────────────────────────────────────
function requireClient() {
    startClientSession();
    if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . '/public/client/login.php?msg=login_required');
        exit;
    }
}

function isClientLoggedIn(): bool {
    startClientSession();
    return !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'client';
}

function clientUser(): array|null {
    startClientSession();
    if (empty($_SESSION['user_id'])) return null;
    return [
        'id'         => $_SESSION['user_id'],
        'name'       => $_SESSION['user_name']   ?? '',
        'email'      => $_SESSION['user_email']  ?? '',
        'mobile'     => $_SESSION['user_mobile'] ?? '',
        'role'       => $_SESSION['role']        ?? 'client',
        'client_id'  => $_SESSION['client_id']   ?? '',
        'kyc_status' => $_SESSION['kyc_status']  ?? 'pending',
    ];
}

// ── ADMIN GUARDS ────────────────────────────────────────────
function requireAdmin() {
    startAdminSession();
    if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: ' . SITE_URL . '/public/admin/login.php?msg=login_required');
        exit;
    }
}

function isAdminLoggedIn(): bool {
    startAdminSession();
    return !empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin';
}

function currentUser(): array|null {
    // Works for both — checks whichever session is active
    if (session_status() !== PHP_SESSION_NONE && !empty($_SESSION['user_id'])) {
        return [
            'id'         => $_SESSION['user_id'],
            'name'       => $_SESSION['user_name']   ?? '',
            'email'      => $_SESSION['user_email']  ?? '',
            'mobile'     => $_SESSION['user_mobile'] ?? '',
            'role'       => $_SESSION['role']        ?? '',
            'client_id'  => $_SESSION['client_id']   ?? '',
            'kyc_status' => $_SESSION['kyc_status']  ?? 'pending',
        ];
    }
    return null;
}

function logAction(string $action, string $description = '') {
    if (empty($_SESSION['user_id'])) return;
    try {
        $db   = getDB();
        $stmt = $db->prepare("INSERT INTO audit_log (user_id, action, description, ip_address) VALUES (?,?,?,?)");
        $stmt->execute([$_SESSION['user_id'], $action, $description, $_SERVER['REMOTE_ADDR'] ?? '']);
    } catch (Exception $e) { /* silent */ }
}
