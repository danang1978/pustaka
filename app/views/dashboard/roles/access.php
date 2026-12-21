<!-- =========================================
views/dashboard/roles/access.php
========================================= -->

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

            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Hak Akses Role
                    </h2>

                    <p>

                        Role :

                        <strong>

                            <?= $role['role_name'] ?>

                        </strong>

                    </p>

                </div>

                <a href="<?= base_url(
                'index.php?url=role'
                ) ?>"
                class="btn-back">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

            <!-- FORM CARD -->

            <div class="form-card">

                <form method="POST"

                action="<?= base_url(
                'index.php?url=role/updateAccess/' .
                $role['id']
                ) ?>">

                    <!-- CSRF -->

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- GRID MENU -->

                    <div class="permission-grid">

                        <?php if(!empty($menus)): ?>

                        <?php foreach($menus as $menu): ?>

                        <label class="permission-item">

                            <div class="permission-left">

                                <input type="checkbox"

                                name="menus[]"

                                value="<?= $menu['id'] ?>"

                                <?= in_array(
                                $menu['id'],
                                $access
                                )

                                ? 'checked'
                                : '' ?>>

                                <span>

                                    <i class="<?= $menu['menu_icon'] ?>"></i>

                                    <?= $menu['menu_name'] ?>

                                </span>

                            </div>

                        </label>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <div class="empty-data">

                            Belum ada menu

                        </div>

                        <?php endif; ?>

                    </div>

                    <!-- BUTTON -->

                    <div class="form-action">

                        <button type="submit"
                        class="btn-save">

                            <i class="fas fa-save"></i>

                            Simpan Hak Akses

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