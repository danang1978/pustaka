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
                        Edit Kategori Ebook
                    </h2>

                    <p>
                        Update kategori ebook
                    </p>

                </div>

                <a href="<?= base_url(
                'ebookcategory'
                ) ?>"
                class="btn-add">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

            <!-- FORM -->

            <div class="form-card">

                <form method="POST"

                action="<?= base_url(
                'ebookcategory/update/' .
                $category['id']
                ) ?>">

                    <!-- CSRF -->

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- CATEGORY -->

                    <div class="form-group">

                        <label>
                            Nama Kategori
                        </label>

                        <input type="text"

                        name="category_name"

                        value="<?= $category['category_name'] ?>"

                        required>

                    </div>

                    <!-- BUTTON -->

                    <button type="submit"
                    class="btn-save">

                        <i class="fas fa-save"></i>

                        Update Kategori

                    </button>

                </form>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>