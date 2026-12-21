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

        <div class="pdf-preview">

            <iframe
            title="Pratinjau Dokumen PDF"
            src="<?= base_url(
            'uploads/documents/' .
            $document['file_document']
            ) ?>"

            width="100%"
            height="720px">

            </iframe>

        </div>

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