<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-content" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:1.25rem;">
        <div>
            <div class="page-breadcrumb">
                <a href="<?= base_url() ?>">Beranda</a>
                <i class="fas fa-chevron-right" style="font-size:0.65rem;" aria-hidden="true"></i>
                <a href="<?= base_url('produk') ?>">Produk Hukum</a>
                <i class="fas fa-chevron-right" style="font-size:0.65rem;" aria-hidden="true"></i>
                <span><?= htmlspecialchars($category['category_name'] ?? 'Kategori') ?></span>
            </div>
            <h1><?= htmlspecialchars($category['category_name'] ?? 'Kategori Dokumen') ?></h1>
            <p><?= htmlspecialchars($category['description'] ?? 'Daftar dokumen hukum pada kategori ini.') ?></p>
        </div>
        <div class="kategori-total">
            <span><?= count($documents) ?></span>
            <small>Dokumen</small>
        </div>
    </div>
</section>

<section class="kategori-page">

    <div class="kategori-container">

        <div class="kategori-list">

            <?php if (!empty($documents)): ?>
                <?php foreach ($documents as $doc): ?>
                    <div class="kategori-item">

                        <div class="kategori-left">
                            <h3><?= htmlspecialchars($doc['title']) ?></h3>

                            <div class="kategori-meta">
                                <?php if (!empty($doc['document_number'])): ?>
                                    <span>
                                        <i class="fas fa-hashtag" aria-hidden="true"></i>
                                        <?= htmlspecialchars($doc['document_number']) ?>
                                    </span>
                                <?php endif; ?>
                                <span>
                                    <i class="fas fa-calendar" aria-hidden="true"></i>
                                    <?= htmlspecialchars($doc['publish_year'] ?? '-') ?>
                                </span>
                                <?php if (!empty($doc['document_type'])): ?>
                                    <span>
                                        <i class="fas fa-folder" aria-hidden="true"></i>
                                        <?= htmlspecialchars($doc['document_type']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($doc['description'])): ?>
                                <p><?= htmlspecialchars(mb_substr(strip_tags($doc['description']), 0, 180)) ?>...</p>
                            <?php endif; ?>
                        </div>

                        <div class="kategori-right">
                            <div class="kategori-stats">
                                <span>
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                    <?= number_format((int)$doc['total_views']) ?>
                                </span>
                                <span>
                                    <i class="fas fa-download" aria-hidden="true"></i>
                                    <?= number_format((int)$doc['total_downloads']) ?>
                                </span>
                            </div>

                            <a href="<?= base_url('produk/detail/' . $doc['id']) ?>" class="btn-detail-kategori">
                                <i class="fas fa-eye" aria-hidden="true"></i>
                                Detail
                            </a>
                        </div>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-kategori">
                    Belum ada dokumen pada kategori ini.
                </div>
            <?php endif; ?>

        </div>

    </div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>
