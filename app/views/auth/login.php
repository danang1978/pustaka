<?php
$title = 'Login Sistem — Pustaka PMI JATENG';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>

    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo/favicon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/frontend.modern.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <?php if (function_exists('isTurnstileEnabled') && isTurnstileEnabled()): ?>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
</head>

<body>

<div class="auth-page">

    <div class="auth-left">
        <div class="auth-overlay">
            <a href="<?= base_url() ?>" class="auth-brand-pill">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                Kembali ke Beranda
            </a>
            <div class="auth-logo-hero">
                <div class="auth-logo-emblem">
                    <img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="Logo PMI Jawa Tengah">
                </div>
                <div class="auth-logo-meta">
                    <strong>Palang Merah Indonesia</strong>
                    <span>Provinsi Jawa Tengah</span>
                </div>
            </div>
            <h1>PUSTAKA PMI JATENG</h1>
            <p>
                Platform Dokumentasi Hukum &amp; Ebook Digital Modern Palang Merah Indonesia Provinsi Jawa Tengah.
            </p>
        </div>
    </div>

    <div class="auth-right">
        <form method="POST" action="<?= base_url('auth/processLogin') ?>" class="auth-form">

            <div class="auth-form-brand">
                <img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="Logo PMI Jawa Tengah">
                <div>
                    <strong>PUSTAKA <span>PMI JATENG</span></strong>
                    <small>Palang Merah Indonesia Provinsi Jawa Tengah</small>
                </div>
            </div>

            <h2>Masuk ke Sistem</h2>
            <p class="auth-subtitle">Silakan masukkan kredensial akun Anda untuk mengakses dashboard.</p>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert-success" role="status"><?= $_SESSION['success'] ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert-error" role="alert"><?= $_SESSION['error'] ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['warning'])): ?>
                <div class="alert-warning" role="alert"><?= $_SESSION['warning'] ?></div>
                <?php unset($_SESSION['warning']); ?>
            <?php endif; ?>

            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

            <div class="form-group">
                <label for="login-username">Username / Email</label>
                <div class="input-group">
                    <i class="fas fa-user" aria-hidden="true"></i>
                    <input
                        type="text"
                        id="login-username"
                        name="username"
                        autocomplete="username"
                        placeholder="Masukkan username atau email"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="login-password">Password</label>
                <div class="input-group">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                        required
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-toggle-password="login-password"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="remember-group">
                <label>
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
                <div class="forgot-link">
                    <a href="<?= base_url('auth/forgot') ?>">Lupa Password?</a>
                </div>
            </div>

            <?php if (function_exists('isTurnstileEnabled') && isTurnstileEnabled()): ?>
                <div class="turnstile-wrap">
                    <div class="cf-turnstile" data-sitekey="<?= htmlspecialchars(TURNSTILE_SITE_KEY) ?>" data-theme="light"></div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-auth-full">
                Login Sekarang
            </button>

            <div class="auth-footer">
                Belum punya akun?
                <a href="<?= base_url('auth/register') ?>">Daftar di sini</a>
            </div>

        </form>
    </div>

</div>

<script src="<?= base_url('assets/js/modern.js') ?>" defer></script>
</body>
</html>
