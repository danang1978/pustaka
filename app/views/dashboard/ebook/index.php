<!DOCTYPE html>
<html lang="id">

<head>
<?php include '../app/views/layouts/head.php'; ?>
</head>

<body>

<div class="layout-container">

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <div class="main-wrapper">

        <?php include '../app/views/layouts/topbar.php'; ?>

        <main class="content-area">

            <!-- HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Management Ebook
                    </h2>

                    <p>
                        Kelola ebook digital modern
                    </p>

                </div>

               

            </div>

            <!-- SEARCH -->

            <div class="management-search-box">

                <i class="fas fa-search"></i>

                <input type="text"

                id="searchEbook"

                placeholder="Cari ebook...">

            </div>

            <!-- GRID -->

            <div class="ebook-grid">

                <?php if(!empty($ebooks)): ?>

                <?php foreach($ebooks as $ebook): ?>

                <div class="ebook-card ebook-item">

                    <!-- COVER -->

                    <div class="ebook-cover">

                        <?php

                        $coverPath =
                        'uploads/ebook_cover/' .
                        $ebook['cover_image'];

                        ?>

                        <?php if(
                        !empty(
                        $ebook['cover_image']
                        )
                        ): ?>

                        <img

                        src="<?= base_url(
                        $coverPath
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

                    <!-- BODY -->

                    <div class="ebook-body">

                        <!-- CATEGORY -->

                        <span class="ebook-category">

                            <?= $ebook['category_name'] ?>

                        </span>

                        <!-- TITLE -->

                        <h3>

                            <?= $ebook['title'] ?>

                        </h3>

                        <!-- AUTHOR -->

                        <p class="ebook-author">

                            <?= $ebook['author'] ?>

                        </p>

                        <!-- DESCRIPTION -->

                        <p class="ebook-description">

                            <?= substr(

                            strip_tags(
                            $ebook['description']
                            ),

                            0,

                            80

                            ) ?>...

                        </p>

                        <!-- STATS -->

                        <div class="ebook-stats">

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

                        <!-- ACTION -->

                        <div class="ebook-action">

                            <!-- DETAIL -->

                            <a href="<?= base_url(
                            'ebook/detail/' .
                            $ebook['id']
                            ) ?>"

                            class="btn-view">

                                <i class="fas fa-eye"></i>

                            </a>

                           
                           

                        </div>

                    </div>

                </div>

                <?php endforeach; ?>

                <?php else: ?>

                <div class="empty-data">

                    Belum ada ebook

                </div>

                <?php endif; ?>

            </div>

        </main>

    </div>

</div>
<?php include '../app/views/layouts/admin_footer.php'; ?>

<!-- SEARCH -->

<script>

const search =
document.getElementById(
'searchEbook'
);

if(search)
{

    search.addEventListener(

    'keyup',

    function(){

        const keyword =
        this.value.toLowerCase();

        const items =
        document.querySelectorAll(
        '.ebook-item'
        );

        items.forEach(item => {

            const text =
            item.innerText.toLowerCase();

            item.style.display =

            text.includes(keyword)
            ? ''
            : 'none';

        });

    });

}

</script>

</body>
</html>