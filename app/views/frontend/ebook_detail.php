<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="detail-document-page">

<div class="detail-container">

    <!-- =====================================
         LEFT
    ====================================== -->

    <div class="detail-left">

        <div class="detail-card">

            <!-- COVER -->

            <div class="ebook-detail-cover-small">

                <?php if(
                !empty(
                $ebook['cover_image']
                )
                ): ?>

                <img

                src="<?= base_url(
                'uploads/ebook_cover/' .
                $ebook['cover_image']
                ) ?>"

                alt="<?= $ebook['title'] ?>"

                onerror="
                this.src='<?= base_url(
                'assets/img/no-cover.png'
                ) ?>'
                ">

                <?php else: ?>

                <div class="ebook-cover-empty">

                    <i class="fas fa-book-open"></i>

                </div>

                <?php endif; ?>

            </div>

            <!-- TITLE -->

            <h2>

                <?= $ebook['title'] ?>

            </h2>

            <!-- TABLE -->

            <table class="detail-table">

                <tr>

                    <td>Kategori</td>

                    <td>

                        <?= $ebook['category_name'] ?>

                    </td>

                </tr>

                <tr>

                    <td>Penulis</td>

                    <td>

                        <?= $ebook['author'] ?>

                    </td>

                </tr>

                <tr>

                    <td>Status</td>

                    <td>

                        <?= $ebook['status'] ?>

                    </td>

                </tr>

                <tr>

                    <td>Akses</td>

                    <td>

                        <?= $ebook['access_type'] ?>

                    </td>

                </tr>

                <tr>

                    <td>Deskripsi</td>

                    <td>

                        <?= $ebook['description'] ?>

                    </td>

                </tr>

            </table>

            <!-- STATS -->

            <div class="document-stats">

                <!-- VIEW -->

                <div class="stats-box">

                    <i class="fas fa-eye"></i>

                    <div>

                        <h3>

                            <?= number_format(
                            $ebook['total_views']
                            ) ?>

                        </h3>

                        <p>
                            Dilihat
                        </p>

                    </div>

                </div>

                <!-- DOWNLOAD -->

                <div class="stats-box">

                    <i class="fas fa-download"></i>

                    <div>

                        <h3>

                            <?= number_format(
                            $ebook['total_downloads']
                            ) ?>

                        </h3>

                        <p>
                            Download
                        </p>

                    </div>

                </div>

            </div>

            <!-- ACTION -->

            <div class="ebook-detail-action">

                <!-- READ -->

                <a href="<?= base_url(
                'uploads/ebooks/' .
                $ebook['file_pdf']
                ) ?>"

                target="_blank"

                class="btn-read-ebook">

                    <i class="fas fa-book-reader"></i>

                    Baca Ebook

                </a>

                <!-- DOWNLOAD -->

                <a href="<?= base_url(
                'frontendebook/download/' .
                $ebook['id']
                ) ?>"

                class="btn-download-ebook">

                    <i class="fas fa-download"></i>

                    Download

                </a>

            </div>

        </div>

    </div>

    <!-- =====================================
         RIGHT
    ====================================== -->

    <div class="detail-right">

        <!-- PDF -->

            <?php
            $ebookFile = $ebook['file_pdf'] ?? '';
            $ebookDiskPath = __DIR__ . '/../../../public/uploads/ebooks/' . $ebookFile;
            ?>
            <?php if (!empty($ebookFile) && is_file($ebookDiskPath)): ?>
                <?php
                $flipbookPdfUrl = base_url('uploads/ebooks/' . rawurlencode($ebookFile));
                $flipbookTitle  = 'Pratinjau Ebook';
                include __DIR__ . '/../layouts/flipbook_viewer.php';
                ?>
            <?php else: ?>
                <div class="pdf-preview">
                    <div class="empty-data" style="border:0; border-radius:0; padding:4rem 2rem;">
                        <i class="fas fa-book-open" style="font-size:2.5rem; color:var(--crimson-600); margin-bottom:0.75rem;"></i>
                        <h3 style="margin-bottom:0.4rem;">Pratinjau Ebook Belum Tersedia</h3>
                        <p>File PDF untuk ebook ini belum ditemukan di server (<code><?= htmlspecialchars($ebookFile ?: '-') ?></code>).</p>
                    </div>
                </div>
            <?php endif; ?>

    </div>

</div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>