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

            <!-- =====================================
                 PAGE HEADER
            ====================================== -->

            <div class="page-header">

                <div>

                    <h2>
                        Management Dokumen
                    </h2>

                    <p>
                        Data dokumen hukum internal dan publik
                    </p>

                </div>

                <a href="<?= base_url('sync/office') ?>" class="btn-add" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Menyinkronkan...'">
                    <i class="fas fa-rotate" aria-hidden="true"></i>
                    Sync Office Literasi
                </a>

            </div>

            <!-- =====================================
                 SEARCH
            ====================================== -->

           <form method="GET"

action="<?= base_url(
'managementdokument'
) ?>"

class="management-search-form">

    <div class="management-search-box">

        <i class="fas fa-search"></i>

        <input type="text"

        name="search"

        placeholder="Cari dokumen..."

        value="<?= htmlspecialchars(
        $_GET['search'] ?? ''
        ) ?>">

        <button type="submit"

        class="search-btn">

            Cari

        </button>

    </div>

</form>

<!-- =====================================
SEARCH RESULT
===================================== -->

<?php if(!empty($search)): ?>

<div class="search-result-wrapper">

    <div class="search-result-header">

        <h3>

            Hasil pencarian:
            "<?= htmlspecialchars($search) ?>"

        </h3>

        <p>

            <?= count($searchResults) ?>

            dokumen ditemukan

        </p>

    </div>

    <?php if(!empty($searchResults)): ?>

    <div class="table-card">

        <table class="management-document-table">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Judul</th>

                    <th>Kategori</th>

                    <th>Tahun</th>

                    <th>View</th>

                    <th>Download</th>

                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach($searchResults as $doc): ?>

                <tr>

                    <td>

                        <?= $no++ ?>

                    </td>

                    <td>

                        <strong>

                            <?= $doc['title'] ?>

                        </strong>

                    </td>

                    <td>

                        <?= $doc['category_name'] ?>

                    </td>

                    <td>

                        <?= $doc['publish_year'] ?>

                    </td>

                    <td>

                        <?= number_format(
                        $doc['total_views']
                        ) ?>

                    </td>

                    <td>

                        <?= number_format(
                        $doc['total_downloads']
                        ) ?>

                    </td>

                    <td>

                        <a href="<?= base_url(
                        'managementdokument/detail/' .
                        $doc['id']
                        ) ?>"

                        class="btn-table-action
                        btn-view">

                            <i class="fas fa-eye"></i>

                        </a>

                    </td>

                </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

    <?php else: ?>

    <div class="empty-data">

        Dokumen tidak ditemukan

    </div>

    <?php endif; ?>

</div>

<?php endif; ?>

            <!-- =====================================
                 LOOP CATEGORY
            ====================================== -->

           <?php if(
empty($search)
&&
!empty($groupedDocuments)
): ?>

            <?php foreach($groupedDocuments as $group): ?>

            <?php

            $category =
            $group['category'];

            $documents =
            $group['documents'];

            $page =
            $group['page'];

            $totalPages =
            $group['totalPages'];

            ?>

            <!-- CATEGORY -->

            <div class="management-category-table">

                <!-- HEADER -->

                <div class="management-category-header">

                    <div>

                        <h3>

                            <?= $category['category_name'] ?>

                        </h3>

                        <p>

                            <?= $group['totalData'] ?>

                            dokumen

                        </p>

                    </div>

                </div>

                <!-- TABLE -->

                <div class="table-card">

                    <table class="management-document-table">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Judul</th>

                                <th>Tahun</th>

                                <th>View</th>

                                <th>Download</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php if(!empty($documents)): ?>

                            <?php

                            $no =
                            (($page - 1) * 5) + 1;

                            ?>

                            <?php foreach($documents as $doc): ?>

                            <tr>

                                <!-- NO -->

                                <td>

                                    <?= $no++ ?>

                                </td>

                                <!-- TITLE -->

                                <td>

                                    <div class="document-title-cell">

                                        <strong>

                                            <?= $doc['title'] ?>

                                        </strong>

                                        <small>

                                            <?= $doc['document_number'] ?>

                                        </small>

                                    </div>

                                </td>

                                <!-- YEAR -->

                                <td>

                                    <?= $doc['publish_year'] ?>

                                </td>

                                <!-- VIEW -->

                                <td>

                                    <?= number_format(
                                    $doc['total_views']
                                    ) ?>

                                </td>

                                <!-- DOWNLOAD -->

                                <td>

                                    <?= number_format(
                                    $doc['total_downloads']
                                    ) ?>

                                </td>

                                <!-- ACTION -->

                                <td>

                                    <div class="table-action">

                                        <!-- DETAIL -->

                                        <a href="<?= base_url(
                                        'managementdokument/detail/' .
                                        $doc['id']
                                        ) ?>"

                                        class="btn-table-action
                                        btn-view">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        <!-- DOWNLOAD -->

                                        <a href="<?= base_url(
                                        'managementdokument/download/' .
                                        $doc['id']
                                        ) ?>"

                                        class="btn-table-action
                                        btn-download">

                                            <i class="fas fa-download"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                            <?php else: ?>

                            <tr>

                                <td colspan="6">

                                    Tidak ada dokumen

                                </td>

                            </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->

                <div class="pagination-wrapper">

                    <?php if($page > 1): ?>

                    <a href="?page_<?= $category['id'] ?>=<?= $page - 1 ?>
                    &search=<?= urlencode(
                    $_GET['search'] ?? ''
                    ) ?>">

                        Prev

                    </a>

                    <?php endif; ?>

                    <?php for($i=1; $i <= $totalPages; $i++): ?>

                    <a href="?page_<?= $category['id'] ?>=<?= $i ?>
                    &search=<?= urlencode(
                    $_GET['search'] ?? ''
                    ) ?>"

                    class="
                    <?= $i == $page
                    ? 'active-page'
                    : ''
                    ?>">

                        <?= $i ?>

                    </a>

                    <?php endfor; ?>

                    <?php if($page < $totalPages): ?>

                    <a href="?page_<?= $category['id'] ?>=<?= $page + 1 ?>
                    &search=<?= urlencode(
                    $_GET['search'] ?? ''
                    ) ?>">

                        Next

                    </a>

                    <?php endif; ?>

                </div>

            </div>

            <?php endforeach; ?>

       

<?php endif; ?>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>