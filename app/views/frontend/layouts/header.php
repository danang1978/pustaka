<?php
$title = $title ?? 'DJIH PMI JATENG — Jaringan Dokumentasi & Informasi Hukum';
$currentPath = trim($_GET['url'] ?? '', '/');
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
</head>

<body>

<div class="utility-bar">
    <div class="utility-inner">
        <div class="utility-left">
            <span class="utility-dot" aria-hidden="true"></span>
            <span>Palang Merah Indonesia &bull; Provinsi Jawa Tengah</span>
        </div>
        <div class="utility-right">
            <a href="mailto:infokompmijateng@gmail.com">
                <i class="fas fa-envelope" aria-hidden="true"></i>
                infokompmijateng@gmail.com
            </a>
            <a href="https://wa.me/62818296667" target="_blank" rel="noopener noreferrer">
                <i class="fab fa-whatsapp" aria-hidden="true"></i>
                081 829 6667
            </a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="header-inner">

        <a href="<?= base_url() ?>" class="logo-area">
            <div class="logo-image">
                <img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="Logo PMI Jawa Tengah">
            </div>
            <div class="logo-brand-text">
                <h1>DJIH <span>PMI JATENG</span></h1>
                <p>Jaringan Dokumentasi &amp; Informasi Hukum</p>
            </div>
        </a>

        <nav class="site-nav" aria-label="Navigasi Utama">
            <button
                class="menu-button"
                type="button"
                popovertarget="site-menu"
                popovertargetaction="toggle"
                aria-controls="site-menu"
            >
                <i class="fas fa-bars" aria-hidden="true"></i>
                <span>Menu</span>
            </button>

            <ul id="site-menu" class="site-menu" popover="auto">
                <li>
                    <a href="<?= base_url() ?>" <?= $currentPath === '' ? 'aria-current="page"' : '' ?>>
                        Beranda
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('produk') ?>" <?= strpos($currentPath, 'produk') === 0 ? 'aria-current="page"' : '' ?>>
                        Produk Hukum
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('page/tentang') ?>" <?= $currentPath === 'page/tentang' ? 'aria-current="page"' : '' ?>>
                        Tentang
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('page/fitur') ?>" <?= $currentPath === 'page/fitur' ? 'aria-current="page"' : '' ?>>
                        Fitur
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('page/kontak') ?>" <?= $currentPath === 'page/kontak' ? 'aria-current="page"' : '' ?>>
                        Kontak
                    </a>
                </li>
                <li class="mobile-auth-item">
                    <a href="<?= base_url('auth/login') ?>" class="btn-outline-nav">Masuk</a>
                    <a href="<?= base_url('auth/register') ?>" class="btn-solid-nav">Daftar</a>
                </li>
            </ul>
        </nav>

        <div class="header-button">
            <a href="<?= base_url('auth/login') ?>" class="btn-outline-nav">Masuk</a>
            <a href="<?= base_url('auth/register') ?>" class="btn-solid-nav">Daftar</a>
        </div>

    </div>
</header>
