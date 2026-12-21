<?php

$host = $_SERVER['HTTP_HOST'] ?? '';
if (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    define('BASE_URL', $scheme . '://' . $host . $scriptDir . '/');
} else {
    define('BASE_URL', 'https://djih.pmi-jateng.or.id/');
}

define('APP_NAME', 'APP ORGANIZATION');

date_default_timezone_set('Asia/Jakarta');

function base_url($url = '')
{
    return BASE_URL . ltrim($url, '/');
}
