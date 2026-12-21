<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="kategori-page">

    <div class="kategori-container">

        <!-- =====================================
             HEADER
        ====================================== -->

        <div class="kategori-header">

            <div class="kategori-header-left">

                <h1>

                    <?= $category['category_name'] ?>

                </h1>

                <p>

                    <?= $category['description'] ?>

                </p>

            </div>

            <div class="kategori-total">

                <span>

                    <?= count($documents) ?>

                </span>

                <small>
                    Dokumen
                </small>

            </div>

        </div>

        <!-- =====================================
             DOCUMENT LIST
        ====================================== -->

        <div class="kategori-list">

            <?php if(!empty($documents)): ?>

            <?php foreach($documents as $doc): ?>

            <div class="kategori-item">

                <!-- LEFT -->

                <div class="kategori-left">

                    <h3>

                        <?= $doc['title'] ?>

                    </h3>

                    <!-- META -->

                    <div class="kategori-meta">

                        <span>

                            <i class="fas fa-hashtag"></i>

                            <?= $doc['document_number'] ?>

                        </span>

                        <span>

                            <i class="fas fa-calendar"></i>

                            <?= $doc['publish_year'] ?>

                        </span>

                        <span>

                            <i class="fas fa-folder"></i>

                            <?= $doc['document_type'] ?>

                        </span>

                    </div>

                    <!-- DESCRIPTION -->

                    <p>

                        <?= substr(
                        strip_tags(
                        $doc['description']
                        ),
                        0,
                        180
                        ) ?>...

                    </p>

                </div>

                <!-- RIGHT -->

                <div class="kategori-right">

                    <!-- STATS -->

                    <div class="kategori-stats">

                        <span>

                            <i class="fas fa-eye"></i>

                            <?= $doc['total_views'] ?>

                        </span>

                        <span>

                            <i class="fas fa-download"></i>

                            <?= $doc['total_downloads'] ?>

                        </span>

                    </div>

                    <!-- BUTTON -->

                    <a href="<?= base_url(
                    'produk/detail/' .
                    $doc['id']
                    ) ?>"

                    class="btn-detail-kategori">

                        <i class="fas fa-search"></i>

                        Detail

                    </a>

                </div>

            </div>

            <?php endforeach; ?>

            <?php else: ?>

            <div class="empty-kategori">

                Belum ada dokumen

            </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>