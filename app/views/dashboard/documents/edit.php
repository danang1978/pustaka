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
                        Edit Produk Hukum
                    </h2>

                    <p>
                        Perbarui data dokumen hukum
                    </p>

                </div>

            </div>

            <!-- =====================================
                 FORM CARD
            ====================================== -->

            <div class="form-card">

                <form method="POST"

                action="<?= base_url(
                'documents/update/' .
                $document['id']
                ) ?>"

                enctype="multipart/form-data">

                    <!-- CSRF -->

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- =====================================
                         CATEGORY
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Kategori
                        </label>

                        <select
                        name="category_id"
                        class="form-control">

                            <?php foreach($categories as $cat): ?>

                            <option value="<?= $cat['id'] ?>"

                            <?= $cat['id']
                            ==
                            $document['category_id']

                            ? 'selected'
                            : '' ?>>

                                <?= $cat['category_name'] ?>

                            </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- =====================================
                         TITLE
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Judul Dokumen
                        </label>

                        <input type="text"

                        name="title"

                        class="form-control"

                        value="<?= $document['title'] ?>"

                        required>

                    </div>

                    <!-- =====================================
                         NUMBER
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Nomor Dokumen
                        </label>

                        <input type="text"

                        name="document_number"

                        class="form-control"

                        value="<?= $document['document_number'] ?>">

                    </div>

                    <!-- =====================================
                         YEAR
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Tahun Publish
                        </label>

                        <input type="text"

                        name="publish_year"

                        class="form-control"

                        value="<?= $document['publish_year'] ?>">

                    </div>

                    <!-- =====================================
                         TYPE
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Jenis Dokumen
                        </label>

                        <input type="text"

                        name="document_type"

                        class="form-control"

                        value="<?= $document['document_type'] ?>">

                    </div>

                    <!-- =====================================
                         PUBLISHER
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Penerbit
                        </label>

                        <input type="text"

                        name="publisher"

                        class="form-control"

                        value="<?= $document['publisher'] ?>">

                    </div>

                    <!-- =====================================
                         STATUS
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Status
                        </label>

                        <select
                        name="status"
                        class="form-control">

                            <option value="publish"

                            <?= $document['status']
                            == 'publish'

                            ? 'selected'
                            : '' ?>>

                                Publish

                            </option>

                            <option value="draft"

                            <?= $document['status']
                            == 'draft'

                            ? 'selected'
                            : '' ?>>

                                Draft

                            </option>

                        </select>

                    </div>

                    <!-- =====================================
                         ACCESS TYPE
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Akses Dokumen
                        </label>

                        <select
                        name="access_type"
                        class="form-control">

                            <option value="public"

                            <?= $document['access_type']
                            == 'public'

                            ? 'selected'
                            : '' ?>>

                                Public

                            </option>

                            <option value="internal"

                            <?= $document['access_type']
                            == 'internal'

                            ? 'selected'
                            : '' ?>>

                                Internal

                            </option>

                        </select>

                    </div>

                    <!-- =====================================
                         DESCRIPTION
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Deskripsi
                        </label>

                        <textarea
                        name="description"

                        class="form-control"

                        rows="6"><?= $document['description'] ?></textarea>

                    </div>

                    <!-- =====================================
                         FILE LAMA
                    ====================================== -->

                    <?php if(
                    !empty(
                    $document['file_document']
                    )
                    ): ?>

                    <div class="form-group">

                        <label>
                            File Saat Ini
                        </label>

                        <div class="file-preview">

                            <a href="<?= base_url(
                            'uploads/documents/' .
                            $document['file_document']
                            ) ?>"

                            target="_blank"

                            class="btn-preview-file">

                                <i class="fas fa-file-pdf"></i>

                                Lihat PDF

                            </a>

                        </div>

                    </div>

                    <?php endif; ?>

                    <!-- =====================================
                         FILE BARU
                    ====================================== -->

                    <div class="form-group">

                        <label>
                            Upload PDF Baru
                        </label>

                        <input type="file"

                        name="file_document"

                        class="form-control">

                    </div>

                    <!-- =====================================
                         BUTTON
                    ====================================== -->

                    <div class="form-action">

                        <button type="submit"
                        class="btn-save">

                            <i class="fas fa-save"></i>

                            Update Dokumen

                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>