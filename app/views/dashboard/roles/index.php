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

            <div class="page-header">

                <div>

                    <h2>
                        Management Role
                    </h2>

                    <p>
                        Hak akses role sistem
                    </p>

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-card">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Role</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($roles)): ?>

                        <?php $no = 1; ?>

                        <?php foreach($roles as $role): ?>

                        <tr>

                            <td>

                                <?= $no++ ?>

                            </td>

                            <td>

                                <?= $role['role_name'] ?>

                            </td>

                            <td>

                                <a href="<?= base_url(
                                'role/access/' .
                                $role['id']
                                ) ?>"
                                class="btn-edit">

                                    Hak Akses

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="3"
                            style="text-align:center">

                                Belum ada role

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