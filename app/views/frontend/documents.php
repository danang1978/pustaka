<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="document-section">

    <div class="container">

        <div class="document-header">

            <h2>
                Produk Hukum Pustaka
            </h2>

            <p>
                Dokumentasi dan Informasi Hukum
            </p>

        </div>

        <!-- SEARCH -->

        <form method="GET"
        class="search-form">

            <input type="text"
            name="keyword"
            value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
            placeholder="Cari peraturan, surat keputusan, atau nomor dokumen...">

            <button type="submit">

                <i class="fas fa-search"></i>

                Cari

            </button>

        </form>

        <!-- GRID -->

        <div class="document-grid">

            <?php foreach($documents as $doc): ?>

            <div class="document-card">

                <div class="doc-icon">

                    <i class="fas fa-file-pdf"></i>

                </div>

                <div class="doc-category">

                    <?= $doc['category_name'] ?>
                </div>

                <h3>

                    <?= $doc['title'] ?>

                </h3>

                <div class="doc-meta">

                    <span>

                        Nomor:
                        <?= $doc['document_number'] ?>

                    </span>

                    <span>

                        Tahun:
                        <?= $doc['publish_year'] ?>

                    </span>

                </div>

                <div class="doc-action">

                    <a href="<?= base_url(
                    'uploads/documents/' .
                    $doc['file_document']
                    ) ?>"
                    target="_blank"
                    class="btn-view">

                        Lihat

                    </a>

                    <a href="<?= base_url(
                    'uploads/documents/' .
                    $doc['file_document']
                    ) ?>"
                    download
                    class="btn-download">

                        Download

                    </a>

                </div>

            </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>