<!DOCTYPE html>
<html lang="id">

<head>
    <?php include '../app/views/layouts/head.php'; ?>
</head>

<body>

<div class="layout-container">

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <div class="main-wrapper">

        <?php include '../app/views/layouts/topbar.php'; ?>

        <main class="content-area">

            <?php
            $ebookFile     = trim((string)($ebook['file_pdf'] ?? ''));
            $ebookDiskPath = __DIR__ . '/../../../../public/uploads/ebooks/' . $ebookFile;
            $hasPdf        = ($ebookFile !== '' && is_file($ebookDiskPath));
            $coverImg      = trim((string)($ebook['cover_image'] ?? ''));
            ?>

            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <h2>Detail Ebook</h2>
                    <p>Informasi lengkap dan pratinjau pembaca ebook digital.</p>
                </div>

                <a href="<?= base_url('ebook') ?>" class="dash-btn-outline">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Kembali ke Koleksi
                </a>
            </div>

            <!-- 2-COLUMN READER LAYOUT -->
            <div class="ebdet-grid">

                <!-- LEFT: INFO CARD -->
                <aside class="ebdet-side-card">

                    <div class="ebdet-cover">
                        <?php if ($coverImg !== ''): ?>
                            <img
                                src="<?= base_url('uploads/ebook_cover/' . rawurlencode($coverImg)) ?>"
                                alt="<?= htmlspecialchars($ebook['title']) ?>"
                                onerror="this.src='<?= base_url('assets/img/no-cover.png') ?>'"
                            >
                        <?php else: ?>
                            <div class="ebdet-cover-empty">
                                <i class="fas fa-book-open" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ebdet-head">
                        <span class="ebdet-cat"><?= htmlspecialchars($ebook['category_name'] ?? 'Ebook') ?></span>
                        <h3><?= htmlspecialchars($ebook['title']) ?></h3>
                        <p class="ebdet-author">
                            <i class="fas fa-user-pen" aria-hidden="true"></i>
                            <?= htmlspecialchars($ebook['author'] ?: 'PMI Jawa Tengah') ?>
                        </p>
                    </div>

                    <div class="ebdet-stats">
                        <div class="ebdet-stat-box">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                            <div>
                                <strong><?= number_format((int)$ebook['total_views']) ?></strong>
                                <span>Dilihat</span>
                            </div>
                        </div>
                        <div class="ebdet-stat-box">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            <div>
                                <strong><?= number_format((int)$ebook['total_downloads']) ?></strong>
                                <span>Unduhan</span>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty(trim((string)($ebook['description'] ?? '')))): ?>
                        <div class="ebdet-desc">
                            <?= nl2br(htmlspecialchars($ebook['description'])) ?>
                        </div>
                    <?php endif; ?>

                    <div class="ebdet-actions">
                        <a href="<?= base_url('uploads/ebooks/' . rawurlencode($ebookFile)) ?>" target="_blank" rel="noopener noreferrer" class="ebdet-btn-read">
                            <i class="fas fa-book-reader" aria-hidden="true"></i>
                            Buka PDF
                        </a>
                        <a href="<?= base_url('ebook/download/' . $ebook['id']) ?>" class="ebdet-btn-download">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            Unduh
                        </a>
                    </div>

                </aside>

                <!-- RIGHT: PDF VIEWER CARD -->
                <section class="ebdet-viewer-card">

                    <div class="ebdet-viewer-head">
                        <h3>
                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                            Pratinjau Ebook
                        </h3>
                        <?php if ($hasPdf): ?>
                            <a href="<?= base_url('uploads/ebooks/' . rawurlencode($ebookFile)) ?>" target="_blank" rel="noopener noreferrer" class="dash-btn-outline" style="padding:0.38rem 0.75rem; font-size:0.76rem;">
                                <i class="fas fa-up-right-from-square" aria-hidden="true"></i>
                                Layar Penuh
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="ebdet-viewer-body">
                        <?php if ($hasPdf): ?>
                            <iframe
                                title="Preview Ebook PDF"
                                src="<?= base_url('uploads/ebooks/' . rawurlencode($ebookFile)) ?>"
                            ></iframe>
                        <?php else: ?>
                            <div style="padding:4rem 2rem; text-align:center; color:#475569;">
                                <i class="fas fa-book-open" style="font-size:2.5rem; color:#c81e1e; margin-bottom:0.75rem;"></i>
                                <h4 style="margin:0 0 0.4rem; color:#0f172a;">File PDF Ebook Belum Tersedia di Server</h4>
                                <p style="margin:0; font-size:0.86rem;">Upload file <code><?= htmlspecialchars($ebookFile ?: '-') ?></code> ke folder <code>public/uploads/ebooks/</code>.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                </section>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>
</body>
</html>
