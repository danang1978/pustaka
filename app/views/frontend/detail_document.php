<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="detail-document-page">

<div class="detail-container">

    <!-- LEFT -->

    <div class="detail-left">

        <div class="detail-card">

            <h2>

                <?= $document['title'] ?>

            </h2>

            <table class="detail-table">

                <tr>
                    <td>Kategori</td>
                    <td>
                        <?= $document['category_name'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Nomor</td>
                    <td>
                        <?= $document['document_number'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Tahun</td>
                    <td>
                        <?= $document['publish_year'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Jenis</td>
                    <td>
                        <?= $document['document_type'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Penerbit</td>
                    <td>
                        <?= $document['publisher'] ?>
                    </td>
                </tr>

                <tr>
                    <td>Deskripsi</td>
                    <td>
                        <?= $document['description'] ?>
                    </td>
                </tr>

            </table>

            <div class="document-stats">

    <div class="stats-box">

        <i class="fas fa-eye"></i>

        <div>

            <h3>

                <?= number_format(
                $document['total_views']
                ) ?>

            </h3>

            <p>
                Dilihat
            </p>

        </div>

    </div>

    <div class="stats-box">

        <i class="fas fa-download"></i>

        <div>

            <h3>

                <?= number_format(
                $document['total_downloads']
                ) ?>

            </h3>

            <p>
                Download
            </p>

        </div>

    </div>

</div>
        </div>

    </div>

    <!-- RIGHT -->

    <div class="detail-right">

        <!-- PDF -->

            <?php
            require_once __DIR__ . '/../../helpers/office_sync_helper.php';
            $docFile = $document['file_document'] ?? '';
            $docDiskPath = __DIR__ . '/../../../public/uploads/documents/' . $docFile;
            if (!empty($docFile) && !is_file($docDiskPath)) {
                ensureDocumentFileAvailable($docFile);
            }
            ?>
            <?php if (!empty($docFile) && is_file($docDiskPath)): ?>
                <?php
                $flipbookPdfUrl = base_url('uploads/documents/' . rawurlencode($docFile));
                $flipbookTitle  = 'Pratinjau Dokumen PDF';
                include __DIR__ . '/../layouts/flipbook_viewer.php';
                ?>
            <?php else: ?>
                <div class="pdf-preview">
                    <div class="empty-data" style="border:0; border-radius:0; padding:4rem 2rem;">
                        <i class="fas fa-file-circle-exclamation" style="font-size:2.5rem; color:var(--crimson-600); margin-bottom:0.75rem;"></i>
                        <h3 style="margin-bottom:0.4rem;">Pratinjau PDF Belum Tersedia</h3>
                        <p>File PDF untuk dokumen ini belum ditemukan di server (<code><?= htmlspecialchars($docFile ?: '-') ?></code>).</p>
                    </div>
                </div>
            <?php endif; ?>

        <!-- DOWNLOAD -->

        <div class="download-box">

            <h3>
                Dokumen
            </h3>

            <a href="<?= base_url(
'produk/download/' .
$document['id']
) ?>"

            class="btn-download-file">

                <i class="fas fa-download"></i>

                Download PDF

            </a>

        </div>

    </div>

</div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>