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
            require_once __DIR__ . '/../../../helpers/office_sync_helper.php';
            $docFile     = trim((string)($document['file_document'] ?? ''));
            $docDiskPath = __DIR__ . '/../../../../public/uploads/documents/' . $docFile;
            if ($docFile !== '' && !is_file($docDiskPath)) {
                ensureDocumentFileAvailable($docFile);
            }
            $hasPdf     = ($docFile !== '' && is_file($docDiskPath));
            $statusSlug = strtolower(trim((string)($document['status'] ?? 'publish')));
            $accessSlug = strtolower(trim((string)($document['access_type'] ?? 'public')));
            ?>

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <h2>Detail Dokumen</h2>
                    <p>Informasi metadata dan pratinjau dokumen hukum.</p>
                </div>

                <a href="<?= base_url('managementdokument') ?>" class="dash-btn-outline">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Kembali ke Daftar
                </a>
            </div>

            <!-- 2-COLUMN READER LAYOUT -->
            <div class="ebdet-grid">

                <!-- LEFT: METADATA CARD -->
                <aside class="ebdet-side-card">

                    <div class="docdet-badges">
                        <span class="docdet-badge <?= htmlspecialchars($statusSlug) ?>">
                            <i class="fas fa-circle" style="font-size:0.42rem;" aria-hidden="true"></i>
                            <?= htmlspecialchars(ucfirst($statusSlug)) ?>
                        </span>
                        <span class="docdet-badge <?= htmlspecialchars($accessSlug) ?>">
                            <i class="fas fa-lock-open" style="font-size:0.65rem;" aria-hidden="true"></i>
                            <?= htmlspecialchars(ucfirst($accessSlug)) ?>
                        </span>
                    </div>

                    <h3 style="font-size:1.06rem; font-weight:800; line-height:1.38; margin:0 0 1rem; color:#0f172a;">
                        <?= htmlspecialchars($document['title'] ?? 'Tanpa Judul') ?>
                    </h3>

                    <table class="docdet-meta-table">
                        <tr>
                            <td>Kategori</td>
                            <td><?= htmlspecialchars($document['category_name'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td>Nomor</td>
                            <td><?= htmlspecialchars($document['document_number'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td>Tahun</td>
                            <td><?= htmlspecialchars($document['publish_year'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td>Jenis</td>
                            <td><?= htmlspecialchars($document['document_type'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td>Penerbit</td>
                            <td><?= htmlspecialchars($document['publisher'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td>Dibuat</td>
                            <td><?= !empty($document['created_at']) ? date('d M Y', strtotime($document['created_at'])) : '-' ?></td>
                        </tr>
                    </table>

                    <?php if (!empty(trim((string)($document['description'] ?? '')))): ?>
                        <div class="ebdet-desc">
                            <?= nl2br(htmlspecialchars($document['description'])) ?>
                        </div>
                    <?php endif; ?>

                    <div class="ebdet-stats">
                        <div class="ebdet-stat-box">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                            <div>
                                <strong><?= number_format((int)($document['total_views'] ?? 0)) ?></strong>
                                <span>Dilihat</span>
                            </div>
                        </div>
                        <div class="ebdet-stat-box">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            <div>
                                <strong><?= number_format((int)($document['total_downloads'] ?? 0)) ?></strong>
                                <span>Unduhan</span>
                            </div>
                        </div>
                    </div>

                    <div class="ebdet-actions">
                        <a href="<?= base_url('uploads/documents/' . rawurlencode($docFile)) ?>" target="_blank" rel="noopener noreferrer" class="ebdet-btn-read">
                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                            Buka PDF
                        </a>
                        <a href="<?= base_url('managementdokument/download/' . $document['id']) ?>" class="ebdet-btn-download">
                            <i class="fas fa-download" aria-hidden="true"></i>
                            Unduh
                        </a>
                    </div>

                </aside>

                <!-- RIGHT: PDF PREVIEW CARD -->
                <section class="ebdet-viewer-card">

                    <div class="ebdet-viewer-head">
                        <h3>
                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                            Pratinjau Dokumen PDF
                        </h3>
                        <?php if ($hasPdf): ?>
                            <a href="<?= base_url('uploads/documents/' . rawurlencode($docFile)) ?>" target="_blank" rel="noopener noreferrer" class="dash-btn-outline" style="padding:0.38rem 0.75rem; font-size:0.76rem;">
                                <i class="fas fa-up-right-from-square" aria-hidden="true"></i>
                                Layar Penuh
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="ebdet-viewer-body">
                        <?php if ($hasPdf): ?>
                            <iframe
                                title="Preview Dokumen PDF"
                                src="<?= base_url('uploads/documents/' . rawurlencode($docFile)) ?>"
                            ></iframe>
                        <?php else: ?>
                            <div style="padding:4rem 2rem; text-align:center; color:#475569;">
                                <i class="fas fa-file-circle-exclamation" style="font-size:2.5rem; color:#c81e1e; margin-bottom:0.75rem;"></i>
                                <h4 style="margin:0 0 0.4rem; color:#0f172a;">File PDF Dokumen Belum Tersedia di Server</h4>
                                <p style="margin:0; font-size:0.86rem;">File <code><?= htmlspecialchars($docFile ?: '-') ?></code> belum ditemukan di folder <code>public/uploads/documents/</code>.</p>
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
