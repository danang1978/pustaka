<?php
/**
 * Reusable 3D Flipbook PDF Viewer Partial
 * Expects:
 *   $flipbookPdfUrl (string) — public URL to PDF
 *   $flipbookTitle  (string) — header title (optional)
 */
$flipbookTitle = $flipbookTitle ?? 'Pembaca Buku Digital';
?>
<link rel="stylesheet" href="<?= base_url('assets/css/flipbook.css') ?>">

<div class="fb-shell" data-flipbook data-pdf-url="<?= htmlspecialchars($flipbookPdfUrl) ?>">

    <div class="fb-toolbar">
        <div class="fb-toolbar-title">
            <i class="fas fa-book-open" aria-hidden="true"></i>
            <span><?= htmlspecialchars($flipbookTitle) ?></span>
        </div>

        <div class="fb-controls">
            <button type="button" class="fb-btn" data-fb-prev title="Halaman Sebelumnya">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
                <span>Sebelumnya</span>
            </button>

            <span class="fb-page-info">Memuat...</span>

            <button type="button" class="fb-btn" data-fb-next title="Halaman Berikutnya">
                <span>Berikutnya</span>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>

            <button type="button" class="fb-btn" data-fb-mode title="Ganti Mode Baca">
                <i class="fas fa-file-lines" aria-hidden="true"></i>
                <span>Mode Scroll</span>
            </button>

            <button type="button" class="fb-btn" data-fb-fullscreen title="Layar Penuh">
                <i class="fas fa-expand" aria-hidden="true"></i>
                <span>Layar Penuh</span>
            </button>
        </div>
    </div>

    <div class="fb-stage">
        <div class="fb-status">
            <i class="fas fa-spinner fa-spin" aria-hidden="true"></i>
            <span>Menyiapkan tampilan buku...</span>
        </div>
        <div class="fb-book-host"></div>
        <p class="fb-hint">Klik atau geser sudut halaman, atau gunakan tombol panah &larr; / &rarr; untuk membalik halaman.</p>
    </div>

    <div class="fb-iframe-fallback" hidden>
        <iframe title="<?= htmlspecialchars($flipbookTitle) ?>" src="<?= htmlspecialchars($flipbookPdfUrl) ?>"></iframe>
    </div>

</div>

<script src="<?= base_url('assets/js/flipbook.js') ?>" defer></script>
