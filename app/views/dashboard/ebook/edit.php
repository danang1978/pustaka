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
                        Edit Ebook
                    </h2>

                    <p>
                        Update data ebook digital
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

            <!-- FORM -->

            <div class="form-card">

                <form method="POST"

                enctype="multipart/form-data"

                action="<?= base_url(
                'ebook/update/' .
                $ebook['id']
                ) ?>"

                class="ebook-form">

                    <!-- CSRF -->

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- GRID -->

                    <div class="ebook-form-grid">

                        <!-- TITLE -->

                        <div class="form-group">

                            <label>
                                Judul Buku
                            </label>

                            <input type="text"

                            name="title"

                            value="<?= $ebook['title'] ?>"

                            required>

                        </div>

                        <!-- AUTHOR -->

                        <div class="form-group">

                            <label>
                                Penulis
                            </label>

                            <input type="text"

                            name="author"

                            value="<?= $ebook['author'] ?>">

                        </div>

                        <!-- CATEGORY -->

                        <div class="form-group">

                            <label>
                                Kategori
                            </label>

                            <select name="category_id">

                                <?php foreach(
                                $categories
                                as $cat
                                ): ?>

                                <option

                                value="<?= $cat['id'] ?>"

                                <?=

                                $ebook['category_id']
                                ==
                                $cat['id']

                                ?

                                'selected'

                                :

                                ''

                                ?>>

                                    <?= $cat['category_name'] ?>

                                </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- ACCESS -->

                        <div class="form-group">

                            <label>
                                Akses
                            </label>

                            <select name="access_type">

                                <option

                                value="public"

                                <?=

                                $ebook['access_type']
                                ==
                                'public'

                                ?

                                'selected'

                                :

                                ''

                                ?>>

                                    Public

                                </option>

                                <option

                                value="internal"

                                <?=

                                $ebook['access_type']
                                ==
                                'internal'

                                ?

                                'selected'

                                :

                                ''

                                ?>>

                                    Internal

                                </option>

                            </select>

                        </div>

                        <!-- STATUS -->

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select name="status">

                                <option

                                value="publish"

                                <?=

                                $ebook['status']
                                ==
                                'publish'

                                ?

                                'selected'

                                :

                                ''

                                ?>>

                                    Publish

                                </option>

                                <option

                                value="draft"

                                <?=

                                $ebook['status']
                                ==
                                'draft'

                                ?

                                'selected'

                                :

                                ''

                                ?>>

                                    Draft

                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="form-group">

                        <label>
                            Deskripsi
                        </label>

                        <textarea

                        name="description"

                        rows="6"><?= $ebook['description'] ?></textarea>

                    </div>

                    <!-- UPLOAD -->

                    <div class="ebook-upload-grid">

                        <!-- COVER -->

                        <div class="upload-box">

                            <label>
                                Cover Buku
                            </label>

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

                            class="preview-cover"

                            onerror="
                            this.src='<?= base_url(
                            'assets/img/no-cover.png'
                            ) ?>'
                            ">

                            <?php endif; ?>

                            <input type="file"

                            name="cover_image"

                            accept="image/*">

                        </div>

                        <!-- PDF -->

                        <div class="upload-box">

                            <label>
                                File PDF
                            </label>

                            <div class="current-file">

                                <?= $ebook['file_pdf'] ?>

                            </div>

                            <input type="file"

                            name="file_pdf"

                            accept=".pdf">

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <div class="form-action">

                        <button type="submit"
                        class="btn-save">

                            <i class="fas fa-save"></i>

                            Update Ebook

                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

</body>
<?php include '../app/views/layouts/admin_footer.php'; ?>
</html>