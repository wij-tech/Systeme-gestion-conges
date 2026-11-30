
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check authentication
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

// Check account status
if (!isset($_SESSION['statut']) || $_SESSION['statut'] !== 'actif') {
    session_unset();
    session_destroy();

    header("Location: ../login.php");
    exit();
}

// Escape dynamic values before HTML output
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Return CSRF token
function csrf_token(): string
{
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function csrf_is_valid($token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

?>
