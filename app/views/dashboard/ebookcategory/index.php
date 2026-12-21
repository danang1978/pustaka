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
                        Kategori Ebook
                    </h2>

                    <p>
                        Data kategori ebook digital
                    </p>

                </div>

                <a href="<?= base_url(
                'ebookcategory/create'
                ) ?>"
                class="btn-add">

                    <i class="fas fa-plus"></i>

                    Tambah Kategori

                </a>

            </div>

            <!-- TABLE -->

            <div class="table-card">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama Kategori</th>

                            <th>Dibuat</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($categories)): ?>

                        <?php $no = 1; ?>

                        <?php foreach($categories as $category): ?>

                        <tr>

                            <td>

                                <?= $no++ ?>

                            </td>

                            <td>

                                <?= $category['category_name'] ?>

                            </td>

                            <td>

                                <?= date(
                                'd M Y',
                                strtotime(
                                $category['created_at']
                                )
                                ) ?>

                            </td>

                            <td>

                                <!-- EDIT -->

                                <a href="<?= base_url(
                                'ebookcategory/edit/' .
                                $category['id']
                                ) ?>"
                                class="btn-edit">

                                    Edit

                                </a>

                                <!-- DELETE -->

                                <a href="<?= base_url(
                                'ebookcategory/delete/' .
                                $category['id']
                                ) ?>"

                                onclick="return confirm(
                                'Yakin hapus kategori?'
                                )"

                                class="btn-delete">

                                    Hapus

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="4"
                            style="text-align:center">

                                Belum ada kategori

                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>