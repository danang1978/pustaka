<?php

function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf()
{
    if (
        !isset($_POST['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']
    ) {
        die('CSRF TOKEN INVALID');
    }
}

function isTurnstileEnabled()
{
    return defined('TURNSTILE_SITE_KEY')
        && defined('TURNSTILE_SECRET_KEY')
        && TURNSTILE_SITE_KEY !== ''
        && TURNSTILE_SECRET_KEY !== '';
}

function verifyTurnstile($token = null)
{
    if (!isTurnstileEnabled()) {
        return true;
    }

    $token = $token ?? ($_POST['cf-turnstile-response'] ?? '');
    if (empty($token)) {
        return false;
    }

    $remoteIp = $_SERVER['HTTP_CF_CONNECTING_IP']
        ?? $_SERVER['REMOTE_ADDR']
        ?? '';

    $payload = http_build_query([
        'secret'   => TURNSTILE_SECRET_KEY,
        'response' => $token,
        'remoteip' => $remoteIp,
    ]);

    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $result = false;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
        ]);
        $result = curl_exec($ch);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 10,
            ],
        ]);
        $result = @file_get_contents($url, false, $context);
    }

    if (!$result) {
        return false;
    }

    $decoded = json_decode($result, true);
    return !empty($decoded['success']);
}
