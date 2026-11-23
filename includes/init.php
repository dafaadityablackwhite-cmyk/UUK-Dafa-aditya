<?php
require_once __DIR__ . '/config.php';
date_default_timezone_set(TIMEZONE);
session_start();

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/BaseModel.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Kelas.php';
require_once __DIR__ . '/../classes/Siswa.php';
require_once __DIR__ . '/../classes/Presensi.php';

try {
    $pdo = (new Database())->getConnection();
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa includes/config.php dan pastikan schema.sql sudah diimpor.');
}

/** Escape semua output. */
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['id_user'], $_SESSION['username']);
}

/** Proteksi halaman: panggil di setiap halaman selain login. */
function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function flash(string $type, string $msg): void
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function pull_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
