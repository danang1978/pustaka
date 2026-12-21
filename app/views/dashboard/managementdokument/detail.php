<!DOCTYPE html>
<html lang="id">

<head>
<?php include '../app/views/layouts/head.php'; ?>

</head>

<body>

<div class="layout-container">

    <!-- =====================================
         SIDEBAR
    ====================================== -->

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <!-- =====================================
         MAIN
    ====================================== -->

    <div class="main-wrapper">

        <!-- =====================================
             TOPBAR
        ====================================== -->

        <?php include '../app/views/layouts/topbar.php'; ?>

        <!-- =====================================
             CONTENT
        ====================================== -->

        <main class="content-area">

            <!-- =====================================
                 PAGE HEADER
            ====================================== -->

            <div class="page-header">

                <div>

                    <h2>
                        Detail Dokumen
                    </h2>

                    <p>
                        Informasi lengkap dokumen hukum
                    </p>

                </div>

                <a href="<?= base_url(
                'managementdokument'
                ) ?>"

                class="btn-add">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

            <!-- =====================================
                 WRAPPER
            ====================================== -->

            <div class="management-detail-wrapper">

                <!-- =====================================
                     LEFT
                ====================================== -->

                <div class="management-detail-left">

                    <div class="management-detail-card">

                        <!-- TITLE -->

                        <h2>

                            <?= $document['title'] ?>

                        </h2>

                        <!-- =====================================
                             BADGE
                        ====================================== -->

                        <div class="management-detail-badge">

                            <span class="
                            document-badge
                            <?= $document['status'] ?>">

                                <?= ucfirst(
                                $document['status']
                                ) ?>

                            </span>

                            <span class="
                            document-badge
                            <?= $document['access_type'] ?>">

                                <?= ucfirst(
                                $document['access_type']
                                ) ?>

                            </span>

                        </div>

                        <!-- =====================================
                             TABLE
                        ====================================== -->

                        <table class="management-detail-table">

                            <tr>

                                <td>
                                    Kategori
                                </td>

                                <td>

                                    <?= $document['category_name'] ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Nomor
                                </td>

                                <td>

                                    <?= $document['document_number'] ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Tahun
                                </td>

                                <td>

                                    <?= $document['publish_year'] ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Jenis
                                </td>

                                <td>

                                    <?= $document['document_type'] ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Penerbit
                                </td>

                                <td>

                                    <?= $document['publisher'] ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Dibuat
                                </td>

                                <td>

                                    <?= date(
                                    'd M Y',
                                    strtotime(
                                    $document['created_at']
                                    )
                                    ) ?>

                                </td>

                            </tr>

                            <tr>

                                <td>
                                    Deskripsi
                                </td>

                                <td>

                                    <?= nl2br(
                                    $document['description']
                                    ) ?>

                                </td>

                            </tr>

                        </table>

                        <!-- =====================================
                             STATS
                        ====================================== -->

                        <div class="management-detail-stats">

                            <!-- VIEW -->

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

                            <!-- DOWNLOAD -->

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

                        <!-- =====================================
                             ACTION
                        ====================================== -->

                        <div class="management-detail-action">

                            <!-- DOWNLOAD -->

                            <a href="<?= base_url(
                            'managementdokument/download/' .
                            $document['id']
                            ) ?>"

                            class="btn-save">

                                <i class="fas fa-download"></i>

                                Download

                            </a>

                           

                        </div>

                    </div>

                </div>

                <!-- =====================================
                     RIGHT
                ====================================== -->

                <div class="management-detail-right">

                    <div class="management-preview-card">

                        <iframe

                        src="<?= base_url(
                        'uploads/documents/' .
                        $document['file_document']
                        ) ?>"

                        width="100%"
                        height="850px">

                        </iframe>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>