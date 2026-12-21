<!DOCTYPE html>
<html lang="id">

<head>
<?php include '../app/views/layouts/head.php'; ?>

</head>

<body>

<div class="layout-container">

    <!-- SIDEBAR -->

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <!-- MAIN -->

    <div class="main-wrapper">

        <!-- TOPBAR -->

        <?php include '../app/views/layouts/topbar.php'; ?>

        <!-- CONTENT -->

        <main class="content-area">

            <!-- HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Detail Ebook
                    </h2>

                    <p>
                        Informasi dan pembaca ebook
                    </p>

                </div>

                <a href="<?= base_url(
                'ebook'
                ) ?>"

                class="btn-add">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

            <!-- DETAIL -->

         <div class="ebook-detail-layout">

    <!-- =====================================
         SIDEBAR
    ====================================== -->

    <div class="ebook-sidebar">

        <!-- COVER -->

        <div class="ebook-cover-box">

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

        <!-- INFO -->

        <div class="ebook-info-box">

            <span class="ebook-category">

                <?= $ebook['category_name'] ?>

            </span>

            <h2>

                <?= $ebook['title'] ?>

            </h2>

            <p class="ebook-author">

                <?= $ebook['author'] ?>

            </p>

            <!-- STATS -->

            <div class="ebook-mini-stats">

                <span>

                    <i class="fas fa-eye"></i>

                    <?= number_format(
                    $ebook['total_views']
                    ) ?>

                </span>

                <span>

                    <i class="fas fa-download"></i>

                    <?= number_format(
                    $ebook['total_downloads']
                    ) ?>

                </span>

            </div>

            <!-- DESC -->

            <div class="ebook-description">

                <?= nl2br(
                $ebook['description']
                ) ?>

            </div>

            <!-- ACTION -->

           <div class="ebook-detail-action">

    <a href="<?= base_url(
    'uploads/ebooks/' .
    $ebook['file_pdf']
    ) ?>"

    target="_blank"

    class="ebook-btn-read">

        <i class="fas fa-book-reader"></i>

        Baca

    </a>

    <a href="<?= base_url(
    'ebook/download/' .
    $ebook['id']
    ) ?>"

    class="ebook-btn-download">

        <i class="fas fa-download"></i>

        Download

    </a>

</div>

        </div>

    </div>

    <!-- =====================================
         PDF VIEWER
    ====================================== -->

    <div class="ebook-viewer">

        <div class="viewer-header">

            <h3>
                Preview Ebook
            </h3>

        </div>

        <iframe

        src="<?= base_url(
        'uploads/ebooks/' .
        $ebook['file_pdf']
        ) ?>"

        width="100%"
        height="900px">

        </iframe>

    </div>

</div>

</body>
<?php include '../app/views/layouts/admin_footer.php'; ?>
</html>