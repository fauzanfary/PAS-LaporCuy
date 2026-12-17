<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function require_login(): void
{
    if (!isset($_SESSION['user'])) {
        header('Location: /laporwarga-tarakan/index.php');
        exit;
    }
}

function require_role(string $role): void
{
    require_login();
    if (($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Anda tidak memiliki izin mengakses halaman ini.</p>';
        echo "<a href='/laporwarga-tarakan/index.php'>Kembali ke Beranda</a>";
        exit;
    }
}

function require_roles(array $roles): void
{
    require_login();
    if (!in_array($_SESSION['user']['role'] ?? '', $roles, true)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Anda tidak memiliki izin mengakses halaman ini.</p>';
        echo "<a href='/laporwarga-tarakan/index.php'>Kembali ke Beranda</a>";
        exit;
    }
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token(): string
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $_SESSION['csrf_token'] === '') {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (!is_string($sessionToken) || !is_string($submittedToken) || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
        http_response_code(403);
        die('Permintaan ditolak: token keamanan tidak valid.');
    }
}
