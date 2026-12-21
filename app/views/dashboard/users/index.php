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
                        Management User
                    </h2>

                    <p>
                        Data pengguna sistem
                    </p>

                </div>

                <a href="<?= base_url(
                'user/create'
                ) ?>"
                class="btn-add">

                    <i class="fas fa-plus"></i>

                    Tambah User

                </a>

            </div>

            <!-- TABLE -->

            <div class="table-card">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Fullname</th>

                            <th>Username</th>

                            <th>Email</th>

                            <th>Status</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($users)): ?>

                        <?php $no = 1; ?>

                        <?php foreach($users as $user): ?>

                        <tr>

                            <td>

                                <?= $no++ ?>

                            </td>

                            <td>

                                <?= $user['fullname'] ?>

                            </td>

                            <td>

                                <?= $user['username'] ?>

                            </td>

                            <td>

                                <?= $user['email'] ?>

                            </td>

                            <td>

                             <?php if($user['status'] == 'inactive'): ?>

<a

href="<?= base_url(
'user/activate/' .
$user['id']
) ?>"

onclick="return confirm(
'Aktifkan user ini?'
)"

class="btn-success">

Aktifkan

</a>

<?php else: ?>

<span class="badge-danger">

    Active

</span>

<?php endif; ?>

                            </td>

                         <td>

    <div class="action-group">

        <a href="<?= base_url(
        'user/detail/' .
        $user['id']
        ) ?>"
        class="btn-detail">

            Detail

        </a>

        <a href="<?= base_url(
        'user/edit/' .
        $user['id']
        ) ?>"
        class="btn-edit">

            Edit

        </a>

        <a href="<?= base_url(
        'user/delete/' .
        $user['id']
        ) ?>"

        onclick="return confirm(
        'Yakin hapus user?'
        )"

        class="btn-delete">

            Hapus

        </a>

    </div>

</td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="6"
                            style="text-align:center">

                                Belum ada user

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