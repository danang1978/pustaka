<section class="detail-section">

    <div class="container">

        <div class="detail-card">

            <!-- =====================================
                 TITLE
            ====================================== -->

            <div class="detail-header">

                <h2>

                    <?= $document['title'] ?>

                </h2>

                <div class="detail-meta">

                    <span>

                        <i class="fas fa-hashtag"></i>

                        <?= $document['document_number'] ?>

                    </span>

                    <span>

                        <i class="fas fa-calendar"></i>

                        <?= $document['publish_year'] ?>

                    </span>

                </div>

            </div>

            <!-- =====================================
                 DESCRIPTION
            ====================================== -->

            <div class="detail-description">

                <?= nl2br(
                $document['description']
                ) ?>

            </div>

            <!-- =====================================
                 ACTION
            ====================================== -->

            <div class="detail-action">

                <!-- VIEW -->

                <a href="<?= base_url(
                'uploads/documents/' .
                $document['file_document']
                ) ?>"

                target="_blank"

                class="btn-view-doc">

                    <i class="fas fa-eye"></i>

                    Lihat Dokumen

                </a>

                <!-- DOWNLOAD -->

                <a href="<?= base_url(
                'produk/download/' .
                $document['id']
                ) ?>"

                class="btn-download-doc">

                    <i class="fas fa-download"></i>

                    Download Dokumen

                </a>

            </div>

        </div>

    </div>

</section>