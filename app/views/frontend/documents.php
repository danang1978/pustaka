<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-content">
        <div class="page-breadcrumb">
            <a href="<?= base_url() ?>">Beranda</a>
            <i class="fas fa-chevron-right" style="font-size:0.65rem;" aria-hidden="true"></i>
            <span>Produk Hukum</span>
        </div>
        <h1>Produk Hukum Pustaka</h1>
        <p>Dokumentasi, peraturan organisasi, surat keputusan, SOP, dan arsip informasi hukum PMI Provinsi Jawa Tengah.</p>
    </div>
</section>

<section class="document-section">

    <div class="container">

        <!-- SEARCH -->
        <form method="GET" action="<?= base_url('produk') ?>" class="search-form">
            <input
                type="text"
                name="keyword"
                value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                placeholder="Cari peraturan, surat keputusan, atau nomor dokumen..."
            >
            <button type="submit">
                <i class="fas fa-search" aria-hidden="true"></i>
                Cari
            </button>
        </form>

        <!-- GRID -->
        <div class="document-grid">

            <?php if (!empty($documents)): ?>
                <?php foreach ($documents as $doc): ?>
                    <div class="document-card">
                        <div class="doc-icon">
                            <i class="fas fa-file-pdf" aria-hidden="true"></i>
                        </div>

                        <div class="doc-category">
                            <?= htmlspecialchars($doc['category_name'] ?? 'Dokumen') ?>
                        </div>

                        <h3><?= htmlspecialchars($doc['title']) ?></h3>

                        <div class="doc-meta">
                            <?php if (!empty($doc['document_number'])): ?>
                                <span>Nomor: <?= htmlspecialchars($doc['document_number']) ?></span>
                            <?php endif; ?>
                            <span>Tahun: <?= htmlspecialchars($doc['publish_year'] ?? '-') ?></span>
                        </div>

                        <div class="doc-action">
                            <a href="<?= base_url('produk/detail/' . $doc['id']) ?>" class="btn-view">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                                Lihat
                            </a>
                            <a href="<?= base_url('produk/download/' . $doc['id']) ?>" class="btn-download">
                                <i class="fas fa-download" aria-hidden="true"></i>
                                Download
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-data">
                    Dokumen tidak ditemukan.
                </div>
            <?php endif; ?>

        </div>

    </div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>
