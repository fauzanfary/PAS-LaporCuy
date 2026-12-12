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

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
