<?php
/**
 * Common Helper Functions
 * AURA Restaurant Management System
 */

// -----------------------------
// Sanitize Input
// -----------------------------
function sanitize(string $data): string
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// -----------------------------
// Redirect
// -----------------------------
function redirect(string $url): void
{
    header("Location: " . $url);
    exit;
}

// -----------------------------
// Flash Message
// -----------------------------
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    return null;
}

// -----------------------------
// Login Check
// -----------------------------
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// -----------------------------
// Admin Check
// -----------------------------
function isAdmin(): bool
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// -----------------------------
// Require Login
// -----------------------------
function requireLogin(): void
{
    if (!isLoggedIn()) {
        redirect(BASE_URL . "login.php");
    }
}

// -----------------------------
// Require Admin
// -----------------------------
function requireAdmin(): void
{
    if (!isAdmin()) {
        redirect(BASE_URL . "index.php");
    }
}

// -----------------------------
// Currency Format
// -----------------------------
function formatPrice(float $price): string
{
    return "₹" . number_format($price, 2);
}

// -----------------------------
// CSRF Token
// -----------------------------
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

// -----------------------------
// Verify CSRF
// -----------------------------
function verifyCsrf(string $token): bool
{
    return isset($_SESSION['csrf']) &&
           hash_equals($_SESSION['csrf'], $token);
}

// -----------------------------
// Image Upload
// -----------------------------
function uploadImage(array $file): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($extension, $allowed)) {
        return null;
    }

    $filename = uniqid('menu_', true) . "." . $extension;

    $destination = __DIR__ .
        "/../uploads/" . $filename;

    if (move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {
        return $filename;
    }

    return null;
}