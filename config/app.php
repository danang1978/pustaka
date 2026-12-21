<?php

$host = $_SERVER['HTTP_HOST'] ?? '';
$isLocal = ($host !== '') && (
    strpos($host, 'localhost') !== false ||
    strpos($host, '127.0.0.1') !== false
);

if ($host !== '') {
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ||
        (($_SERVER['SERVER_PORT'] ?? '') == 443)
    );
    $scheme = $isHttps ? 'https' : ($isLocal ? 'http' : 'https');
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    define('BASE_URL', $scheme . '://' . $host . $scriptDir . '/');
} else {
    define('BASE_URL', 'https://pustaka.pmi-jateng.or.id/');
}

define('APP_NAME', 'Pustaka PMI Jawa Tengah');

/* =========================================
   CLOUDFLARE TURNSTILE (LOGIN SECURITY)
   Isi Site Key & Secret Key dari Dashboard Cloudflare → Turnstile.
   Kosongkan jika ingin menonaktifkan sementara (misal di localhost).
========================================= */
define('TURNSTILE_SITE_KEY', getenv('TURNSTILE_SITE_KEY') ?: '');
define('TURNSTILE_SECRET_KEY', getenv('TURNSTILE_SECRET_KEY') ?: '');

date_default_timezone_set('Asia/Jakarta');

function base_url($url = '')
{
    return BASE_URL . ltrim($url, '/');
}
